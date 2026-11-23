<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\EtaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EtaDelayCalculationTest extends TestCase
{
    use RefreshDatabase;

    protected EtaService $etaService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->etaService = app(EtaService::class);
    }

    public function test_on_schedule_when_estimated_arrival_is_before_or_equal_to_expected(): void
    {
        $expected = Carbon::parse('2026-11-10 12:00:00');
        $estimated = Carbon::parse('2026-11-10 11:30:00'); // 30 minutes earlier

        $result = $this->etaService->calculateDelay($expected, $estimated);

        $this->assertFalse($result['is_delayed']);
        $this->assertEquals(0.0, $result['delay_hours']);
        $this->assertEquals('NONE', $result['delay_severity']);
    }

    public function test_low_delay_severity_when_delay_is_within_six_hours(): void
    {
        $expected = Carbon::parse('2026-11-10 12:00:00');
        $estimated = Carbon::parse('2026-11-10 16:00:00'); // 4 hours late

        $result = $this->etaService->calculateDelay($expected, $estimated);

        $this->assertTrue($result['is_delayed']);
        $this->assertEquals(4.0, $result['delay_hours']);
        $this->assertEquals('LOW', $result['delay_severity']);
    }

    public function test_medium_delay_severity_when_delay_is_between_six_and_twenty_four_hours(): void
    {
        $expected = Carbon::parse('2026-11-10 12:00:00');
        $estimated = Carbon::parse('2026-11-11 02:00:00'); // 14 hours late

        $result = $this->etaService->calculateDelay($expected, $estimated);

        $this->assertTrue($result['is_delayed']);
        $this->assertEquals(14.0, $result['delay_hours']);
        $this->assertEquals('MEDIUM', $result['delay_severity']);
    }

    public function test_high_delay_severity_when_delay_exceeds_twenty_four_hours(): void
    {
        $expected = Carbon::parse('2026-11-10 12:00:00');
        $estimated = Carbon::parse('2026-11-11 20:00:00'); // 32 hours late

        $result = $this->etaService->calculateDelay($expected, $estimated);

        $this->assertTrue($result['is_delayed']);
        $this->assertEquals(32.0, $result['delay_hours']);
        $this->assertEquals('HIGH', $result['delay_severity']);
    }

    public function test_recalculate_shipment_eta_persists_delay_attributes(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $carrier = Carrier::create(['code' => 'TEST', 'name' => 'Carrier Test', 'type' => 'AIR']);
        $origin = Location::create(['code' => 'OR1', 'name' => 'Origin 1', 'city' => 'City 1', 'country' => 'ID', 'type' => 'AIR', 'latitude' => 0, 'longitude' => 0]);
        $dest = Location::create(['code' => 'DS1', 'name' => 'Dest 1', 'city' => 'City 2', 'country' => 'SG', 'type' => 'AIR', 'latitude' => 1, 'longitude' => 1]);

        $shipment = Shipment::create([
            'tracking_number' => 'CT-TEST-001',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $dest->id,
            'cargo_type' => 'Test',
            'total_weight_kg' => 100,
            'status' => 'CREATED',
            'expected_departure' => Carbon::now(),
            'expected_arrival' => Carbon::parse('2026-11-10 12:00:00'),
            'estimated_arrival' => Carbon::parse('2026-11-10 12:00:00'),
            'is_delayed' => false,
            'delay_hours' => 0,
            'delay_severity' => 'NONE',
        ]);

        // Recalculate with a 26 hour delay -> should trigger HIGH delay severity
        $this->etaService->recalculateShipmentEta($shipment, Carbon::parse('2026-11-11 14:00:00'));

        $fresh = $shipment->fresh();
        $this->assertTrue($fresh->is_delayed);
        $this->assertEquals(26.0, $fresh->delay_hours);
        $this->assertEquals('HIGH', $fresh->delay_severity);
    }
}
