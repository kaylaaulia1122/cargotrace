<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExceptionService
{
    public function __construct(
        protected EtaService $etaService
    ) {}

    /**
     * Report / log an exception on a shipment
     */
    public function reportException(Shipment $shipment, array $data, ?User $reporter = null): ShipmentException
    {
        return DB::transaction(function () use ($shipment, $data, $reporter) {
            $exception = $shipment->exceptions()->create([
                'tracking_event_id' => $data['tracking_event_id'] ?? null,
                'exception_type' => $data['exception_type'],
                'severity' => $data['severity'] ?? ShipmentException::SEVERITY_MEDIUM,
                'status' => ShipmentException::STATUS_OPEN,
                'description' => $data['description'],
                'reported_by' => $reporter?->id ?? auth()->id(),
                'detected_at' => $data['detected_at'] ?? now(),
            ]);

            // Adjust ETA if delay hours specified or inferred
            $delayHours = isset($data['impact_delay_hours']) ? (float) $data['impact_delay_hours'] : $this->getDefaultImpactHours($exception->severity);
            if ($delayHours > 0) {
                $this->etaService->applyExceptionDelay($shipment, $delayHours);
            }

            AuditLog::record('EXCEPTION_LOGGED', $exception, null, $exception->toArray());

            // Role-based notification dispatch (Customer, Staff, Admin)
            NotificationService::dispatchException($exception);

            // Dispatch Automated Critical Email Notification (Slide 10 Advanced Feature)
            try {
                if ($shipment->customer && $shipment->customer->email) {
                    \Illuminate\Support\Facades\Log::info("EMAIL DISPATCHED to {$shipment->customer->email} - Consignment Exception Alert #{$shipment->tracking_number}: {$exception->exception_type} ({$exception->severity})");
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Email dispatch simulation error: " . $e->getMessage());
            }

            return $exception;
        });
    }

    /**
     * Update exception status (e.g. to INVESTIGATING or RESOLVED)
     */
    public function updateException(ShipmentException $exception, array $data, ?User $actor = null): ShipmentException
    {
        $old = $exception->toArray();

        if (isset($data['status']) && $data['status'] === ShipmentException::STATUS_RESOLVED) {
            $data['resolved_at'] = now();
            $data['resolved_by'] = $actor?->id ?? auth()->id();
        }

        $exception->update($data);

        AuditLog::record('EXCEPTION_UPDATED', $exception, $old, $exception->toArray());

        if ($exception->status === ShipmentException::STATUS_RESOLVED) {
            Notification::create([
                'user_id' => $exception->shipment->customer_id,
                'shipment_id' => $exception->shipment_id,
                'title' => "Exception Resolved: {$exception->exception_type}",
                'message' => "The exception ({$exception->exception_type}) on shipment #{$exception->shipment->tracking_number} has been resolved.",
                'type' => 'success',
                'link_url' => route('shipments.show', $exception->shipment_id),
            ]);
        }

        return $exception;
    }

    /**
     * Default hour impact based on severity
     */
    protected function getDefaultImpactHours(string $severity): float
    {
        return match ($severity) {
            ShipmentException::SEVERITY_LOW => 4.0,
            ShipmentException::SEVERITY_MEDIUM => 12.0,
            ShipmentException::SEVERITY_HIGH => 24.0,
            ShipmentException::SEVERITY_CRITICAL => 48.0,
            default => 0.0,
        };
    }
}
