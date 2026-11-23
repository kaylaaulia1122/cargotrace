<?php

namespace App\Services;

use App\Models\Shipment;
use Carbon\Carbon;

class EtaService
{
    /**
     * Delay severity default thresholds (in hours)
     */
    public const THRESHOLD_LOW = 6.0;
    public const THRESHOLD_MEDIUM = 24.0;

    /**
     * Configurable thresholds based on examination scenario (e.g. Group A: 12h, Group B: 18h, Group C: 24h)
     */
    public function getThresholds(): array
    {
        $low = (float) session('scenario_delay_threshold_low', config('cargotrace.delay_threshold_low', self::THRESHOLD_LOW));
        $medium = (float) session('scenario_delay_threshold_medium', config('cargotrace.delay_threshold_medium', self::THRESHOLD_MEDIUM));

        return ['low' => $low, 'medium' => $medium];
    }

    /**
     * Set active scenario thresholds
     */
    public function setThresholds(float $low, float $medium): void
    {
        session([
            'scenario_delay_threshold_low' => $low,
            'scenario_delay_threshold_medium' => $medium,
        ]);
    }

    /**
     * Deterministically calculate delay based on expected arrival vs estimated arrival.
     *
     * Rules:
     * - If estimated <= expected: delay_hours = 0, is_delayed = false, severity = NONE
     * - If estimated > expected: is_delayed = true
     *   - 0 < delay_hours <= threshold_low  : LOW
     *   - threshold_low < delay_hours <= threshold_medium : MEDIUM
     *   - delay_hours > threshold_medium    : HIGH
     *
     * @param Carbon|string $expectedArrival
     * @param Carbon|string $estimatedArrival
     * @return array{is_delayed: bool, delay_hours: float, delay_severity: string}
     */
    public function calculateDelay(mixed $expectedArrival, mixed $estimatedArrival): array
    {
        $expected = $expectedArrival instanceof Carbon ? $expectedArrival : Carbon::parse($expectedArrival);
        $estimated = $estimatedArrival instanceof Carbon ? $estimatedArrival : Carbon::parse($estimatedArrival);

        if ($estimated->lessThanOrEqualTo($expected)) {
            return [
                'is_delayed' => false,
                'delay_hours' => 0.0,
                'delay_severity' => 'NONE',
            ];
        }

        $minutesDiff = $expected->diffInMinutes($estimated, false);
        $hoursDiff = round(max(0, $minutesDiff / 60), 2);

        $thresholds = $this->getThresholds();

        $severity = 'LOW';
        if ($hoursDiff > $thresholds['medium']) {
            $severity = 'HIGH';
        } elseif ($hoursDiff > $thresholds['low']) {
            $severity = 'MEDIUM';
        }

        return [
            'is_delayed' => true,
            'delay_hours' => $hoursDiff,
            'delay_severity' => $severity,
        ];
    }

    /**
     * Recalculate ETA and delay metrics for a given shipment and persist.
     */
    public function recalculateShipmentEta(Shipment $shipment, mixed $newEstimatedArrival = null): Shipment
    {
        $estimated = $newEstimatedArrival ? Carbon::parse($newEstimatedArrival) : ($shipment->estimated_arrival ?? $shipment->expected_arrival);
        $shipment->estimated_arrival = $estimated;

        $calc = $this->calculateDelay($shipment->expected_arrival, $estimated);

        $shipment->is_delayed = $calc['is_delayed'];
        $shipment->delay_hours = $calc['delay_hours'];
        $shipment->delay_severity = $calc['delay_severity'];
        $shipment->save();

        return $shipment;
    }

    /**
     * Add estimated delay hours caused by exceptions.
     */
    public function applyExceptionDelay(Shipment $shipment, float $addedHours): Shipment
    {
        $currentEta = $shipment->estimated_arrival ? Carbon::parse($shipment->estimated_arrival) : Carbon::parse($shipment->expected_arrival);
        $newEta = $currentEta->copy()->addMinutes((int) round($addedHours * 60));

        return $this->recalculateShipmentEta($shipment, $newEta);
    }
}
