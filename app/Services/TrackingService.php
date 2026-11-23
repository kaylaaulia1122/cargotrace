<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TrackingService
{
    public function __construct(
        protected ShipmentService $shipmentService
    ) {}

    /**
     * Add append-only tracking event and synchronize shipment status & coordinates.
     */
    public function addEvent(Shipment $shipment, array $data, ?User $actor = null): TrackingEvent
    {
        return DB::transaction(function () use ($shipment, $data, $actor) {
            $recordedAt = isset($data['recorded_at']) ? Carbon::parse($data['recorded_at']) : now();

            // Validate that the recorded timestamp does not pre-date the very first event significantly
            $firstEvent = $shipment->trackingEvents()->orderBy('recorded_at', 'asc')->first();
            if ($firstEvent && $recordedAt->lt($firstEvent->recorded_at->subMinutes(5))) {
                throw ValidationException::withMessages([
                    'recorded_at' => "Tracking event timestamp ({$recordedAt}) cannot be before shipment creation time ({$firstEvent->recorded_at})."
                ]);
            }

            // If location_id is provided, pull default coords if missing
            $lat = $data['latitude'] ?? null;
            $lng = $data['longitude'] ?? null;
            $locName = $data['location_name'] ?? null;

            if (!empty($data['location_id'])) {
                $location = Location::find($data['location_id']);
                if ($location) {
                    $lat = $lat ?? $location->latitude;
                    $lng = $lng ?? $location->longitude;
                    $locName = $locName ?? "{$location->name} ({$location->city}, {$location->country})";
                }
            }

            $eventStatus = $data['status'] ?? $shipment->status;

            // If status is advancing, validate and execute transition
            if ($eventStatus !== $shipment->status) {
                $this->shipmentService->transitionStatus($shipment, $eventStatus, [
                    'current_latitude' => $lat,
                    'current_longitude' => $lng,
                    'current_location_name' => $locName,
                ]);
            } else {
                // Update current coordinates even if status unchanged
                if ($lat !== null && $lng !== null) {
                    $shipment->update([
                        'current_latitude' => $lat,
                        'current_longitude' => $lng,
                        'current_location_name' => $locName ?? $shipment->current_location_name,
                    ]);
                }
            }

            // Append event (never overwrite)
            $event = TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'location_id' => $data['location_id'] ?? null,
                'latitude' => $lat,
                'longitude' => $lng,
                'location_name' => $locName,
                'event_type' => $data['event_type'] ?? 'CHECKPOINT',
                'status' => $eventStatus,
                'description' => $data['description'],
                'recorded_at' => $recordedAt,
                'created_by' => $actor?->id ?? auth()->id(),
            ]);

            AuditLog::record('TRACKING_ADDED', $event, null, $event->toArray());

            Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => "Tracking Update: {$event->event_type}",
                'message' => $event->description,
                'type' => 'info',
                'link_url' => route('shipments.show', $shipment->id),
            ]);

            return $event;
        });
    }

    /**
     * Simulate real-time GPS telemetry radar ping along the designated corridor.
     */
    public function simulatePing(Shipment $shipment, ?User $actor = null): TrackingEvent
    {
        if ($shipment->isDelivered()) {
            throw ValidationException::withMessages([
                'status' => 'Cannot simulate radar ping for a consignment that has already reached terminal DELIVERED status.'
            ]);
        }

        // Calculate next waypoint towards destination
        $curLat = $shipment->current_latitude ?? (float) $shipment->origin->latitude;
        $curLng = $shipment->current_longitude ?? (float) $shipment->origin->longitude;
        $destLat = (float) $shipment->destination->latitude;
        $destLng = (float) $shipment->destination->longitude;

        // Move 25% closer towards destination + slight corridor jitter
        $ratio = 0.25;
        $nextLat = $curLat + ($destLat - $curLat) * $ratio + (mt_rand(-50, 50) / 10000.0);
        $nextLng = $curLng + ($destLng - $curLng) * $ratio + (mt_rand(-50, 50) / 10000.0);

        // Ensure status is at least IN_TRANSIT
        $targetStatus = $shipment->status;
        if (in_array($shipment->status, [Shipment::STATUS_CREATED, Shipment::STATUS_BOOKED, Shipment::STATUS_PICKED_UP], true)) {
            $targetStatus = Shipment::STATUS_IN_TRANSIT;
        }

        $modeLabel = match ($shipment->carrier->type) {
            'AIR' => 'ADS-B Radar transponder ping received (Air corridor FL340 cruising speed 490 kts)',
            'SEA' => 'Marine AIS VHF transponder position ping received (Vessel navigation en route)',
            default => 'Overland GPS OBD-II telematics ping received (Highway transport fleet)',
        };

        return $this->addEvent($shipment, [
            'event_type' => 'TELEMETRY_RADAR_PING',
            'status' => $targetStatus,
            'latitude' => round($nextLat, 7),
            'longitude' => round($nextLng, 7),
            'location_name' => 'Live Corridor Telemetry Waypoint (' . round($nextLat, 4) . ', ' . round($nextLng, 4) . ')',
            'description' => "Automated satellite telemetry beacon verified. {$modeLabel}.",
            'recorded_at' => now(),
        ], $actor);
    }

    /**
     * Get route polyline points (array of lat, lng, name, time, status, node_type)
     */
    public function getRouteCoordinates(Shipment $shipment): array
    {
        $points = [];

        // 1. Origin point
        if ($shipment->origin) {
            $points[] = [
                'type' => 'origin',
                'node_type' => $shipment->origin->type,
                'code' => $shipment->origin->code,
                'title' => 'Origin Hub: ' . $shipment->origin->name,
                'lat' => (float) $shipment->origin->latitude,
                'lng' => (float) $shipment->origin->longitude,
                'time' => $shipment->expected_departure?->toIso8601String(),
                'status' => 'ORIGIN',
            ];
        }

        // 2. Chronological tracking events that have lat/lng
        $events = $shipment->trackingEvents()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('recorded_at', 'asc')
            ->get();

        foreach ($events as $ev) {
            $points[] = [
                'type' => 'checkpoint',
                'node_type' => $ev->location?->type ?? 'CHECKPOINT',
                'code' => $ev->location?->code ?? 'WAYPOINT',
                'title' => $ev->location_name ?? $ev->event_type,
                'lat' => (float) $ev->latitude,
                'lng' => (float) $ev->longitude,
                'time' => $ev->recorded_at->toIso8601String(),
                'description' => $ev->description,
                'status' => $ev->status,
            ];
        }

        // 3. Destination point
        if ($shipment->destination) {
            $points[] = [
                'type' => 'destination',
                'node_type' => $shipment->destination->type,
                'code' => $shipment->destination->code,
                'title' => 'Destination Hub: ' . $shipment->destination->name,
                'lat' => (float) $shipment->destination->latitude,
                'lng' => (float) $shipment->destination->longitude,
                'time' => $shipment->expected_arrival?->toIso8601String(),
                'status' => 'DESTINATION',
            ];
        }

        return $points;
    }
}
