<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ShipmentService
{
    public function __construct(
        protected EtaService $etaService
    ) {}

    /**
     * Generate unique tracking number with prefix CT-
     */
    public function generateTrackingNumber(): string
    {
        do {
            $number = 'CT-' . date('Ym') . '-' . strtoupper(Str::random(6));
        } while (Shipment::where('tracking_number', $number)->exists());

        return $number;
    }

    /**
     * Get paginated shipments filtered by role and search criteria
     */
    public function getShipmentsForUser(?User $user, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'openExceptions'])
            ->forUser($user);

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                  ->orWhere('reference_number', 'like', "%{$search}%")
                  ->orWhere('cargo_type', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('carrier', fn($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['carrier_id'])) {
            $query->where('carrier_id', $filters['carrier_id']);
        }

        if (isset($filters['is_delayed']) && $filters['is_delayed'] !== '') {
            $query->where('is_delayed', filter_var($filters['is_delayed'], FILTER_VALIDATE_BOOLEAN));
        }

        if (!empty($filters['origin_id'])) {
            $query->where('origin_location_id', $filters['origin_id']);
        }

        if (!empty($filters['destination_id'])) {
            $query->where('destination_location_id', $filters['destination_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('expected_departure', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('expected_departure', '<=', $filters['date_to']);
        }

        $sortField = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $allowedSorts = ['created_at', 'expected_departure', 'expected_arrival', 'status', 'total_weight_kg'];

        if (in_array($sortField, $allowedSorts, true)) {
            $query->orderBy($sortField, $sortOrder === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest('id');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Create a new shipment with initial items and tracking event
     */
    public function createShipment(array $data, ?User $creator = null): Shipment
    {
        return DB::transaction(function () use ($data, $creator) {
            $origin = Location::findOrFail($data['origin_location_id']);
            $carrier = Carrier::findOrFail($data['carrier_id']);

            $data['tracking_number'] = $this->generateTrackingNumber();
            $data['created_by'] = $creator?->id ?? auth()->id();
            $data['status'] = Shipment::STATUS_CREATED;

            // Initial coordinates from origin
            $data['current_latitude'] = $origin->latitude;
            $data['current_longitude'] = $origin->longitude;
            $data['current_location_name'] = $origin->name;

            // Compute initial delay status based on expected arrival vs estimated arrival
            $estimated = $data['estimated_arrival'] ?? $data['expected_arrival'];
            $data['estimated_arrival'] = $estimated;

            $delayInfo = $this->etaService->calculateDelay($data['expected_arrival'], $estimated);
            $data['is_delayed'] = $delayInfo['is_delayed'];
            $data['delay_hours'] = $delayInfo['delay_hours'];
            $data['delay_severity'] = $delayInfo['delay_severity'];

            $items = $data['items'] ?? [];
            unset($data['items']);

            $shipment = Shipment::create($data);

            // Create items (auto-calculate value_amount from weight_kg & carrier rate if omitted)
            if (!empty($items)) {
                $ratePerKg = $carrier->getRatePerKg();
                foreach ($items as $item) {
                    $weightKg = (float) ($item['weight_kg'] ?? 0);
                    $hasExplicitValue = isset($item['value_amount']) && $item['value_amount'] !== '' && $item['value_amount'] !== null;
                    $valueAmount = $hasExplicitValue
                        ? (float) $item['value_amount']
                        : round($weightKg * $ratePerKg, 2);

                    $shipment->items()->create([
                        'description' => $item['description'],
                        'quantity' => $item['quantity'] ?? 1,
                        'weight_kg' => $weightKg,
                        'package_type' => $item['package_type'] ?? 'BOX',
                        'hs_code' => $item['hs_code'] ?? null,
                        'value_amount' => $valueAmount,
                    ]);
                }
            }

            // Create initial tracking event (append-only)
            $shipment->trackingEvents()->create([
                'location_id' => $origin->id,
                'latitude' => $origin->latitude,
                'longitude' => $origin->longitude,
                'location_name' => $origin->name,
                'event_type' => 'ORDER_CREATED',
                'status' => Shipment::STATUS_CREATED,
                'description' => 'Shipment booking created. Awaiting carrier pickup schedule.',
                'recorded_at' => now(),
                'created_by' => $creator?->id ?? auth()->id(),
            ]);

            // Role-based notification dispatch (Customer, Staff, Admin)
            NotificationService::dispatchShipmentCreated($shipment);

            AuditLog::record('CREATED', $shipment, null, $shipment->toArray());

            return $shipment->load(['items', 'trackingEvents', 'carrier', 'origin', 'destination', 'customer']);
        });
    }

    /**
     * Transition shipment status using state machine rules
     */
    public function transitionStatus(Shipment $shipment, string $newStatus, array $extra = []): Shipment
    {
        if ($shipment->status === $newStatus) {
            return $shipment;
        }

        if (!$shipment->canTransitionTo($newStatus)) {
            $allowed = implode(', ', Shipment::VALID_TRANSITIONS[$shipment->status] ?? ['NONE (Terminal State)']);
            throw ValidationException::withMessages([
                'status' => "Invalid status transition from {$shipment->status} to {$newStatus}. Allowed next states: [{$allowed}]. Terminal states like DELIVERED cannot be reverted."
            ]);
        }

        $oldValues = $shipment->toArray();

        $shipment->status = $newStatus;

        if ($newStatus === Shipment::STATUS_IN_TRANSIT && !$shipment->actual_departure) {
            $shipment->actual_departure = now();
        }

        if ($newStatus === Shipment::STATUS_DELIVERED && !$shipment->actual_arrival) {
            $shipment->actual_arrival = now();
        }

        if (isset($extra['current_latitude'], $extra['current_longitude'])) {
            $shipment->current_latitude = $extra['current_latitude'];
            $shipment->current_longitude = $extra['current_longitude'];
        }

        if (isset($extra['current_location_name'])) {
            $shipment->current_location_name = $extra['current_location_name'];
        }

        $shipment->save();

        AuditLog::record('STATUS_CHANGE', $shipment, ['status' => $oldValues['status']], ['status' => $newStatus]);

        // Role-based status notification dispatch (Customer, Staff, Admin)
        NotificationService::dispatchStatusChanged($shipment, $oldValues['status'], $newStatus);

        return $shipment;
    }

    /**
     * Update shipment details
     */
    public function updateShipment(Shipment $shipment, array $data): Shipment
    {
        $old = $shipment->toArray();

        // If status is provided, validate transition
        if (isset($data['status']) && $data['status'] !== $shipment->status) {
            $this->transitionStatus($shipment, $data['status']);
            unset($data['status']);
        }

        if (isset($data['estimated_arrival'])) {
            $this->etaService->recalculateShipmentEta($shipment, $data['estimated_arrival']);
            unset($data['estimated_arrival']);
        }

        $shipment->update($data);

        AuditLog::record('UPDATED', $shipment, $old, $shipment->toArray());

        return $shipment;
    }

    /**
     * Delete shipment (soft delete)
     */
    public function deleteShipment(Shipment $shipment): bool
    {
        AuditLog::record('DELETED', $shipment, $shipment->toArray(), null);
        return (bool) $shipment->delete();
    }
}
