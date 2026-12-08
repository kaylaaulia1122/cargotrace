<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\CurrencyService;
use App\Services\EtaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdvancedFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected User $staff;
    protected User $customer;
    protected Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->staff = User::factory()->create(['role' => 'staff']);
        $this->customer = User::factory()->create(['role' => 'customer']);

        $carrier = Carrier::create([
            'code' => 'AIR-TEST',
            'name' => 'Air Test Express',
            'type' => 'AIR',
        ]);

        $origin = Location::create([
            'code' => 'CGK-TEST',
            'name' => 'Jakarta Airport',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'type' => 'AIR',
            'latitude' => -6.1275,
            'longitude' => 106.6537,
        ]);

        $destination = Location::create([
            'code' => 'SIN-TEST',
            'name' => 'Singapore Changi',
            'city' => 'Singapore',
            'country' => 'Singapore',
            'type' => 'AIR',
            'latitude' => 1.3644,
            'longitude' => 103.9915,
        ]);

        $this->shipment = Shipment::create([
            'tracking_number' => 'CT-TEST-ADV01',
            'customer_id' => $this->customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'High Value Electronics',
            'total_weight_kg' => 500.0,
            'status' => Shipment::STATUS_IN_TRANSIT,
            'expected_departure' => now()->subHours(2),
            'expected_arrival' => now()->addHours(6),
            'estimated_arrival' => now()->addHours(6),
            'created_by' => $this->staff->id,
        ]);

        $this->shipment->items()->create([
            'description' => 'Precision Microchips',
            'quantity' => 10,
            'weight_kg' => 500.0,
            'value_amount' => 10000.00, // 10,000 USD
        ]);
    }

    public function test_currency_service_converts_rates_accurately(): void
    {
        $currencyService = app(CurrencyService::class);

        // USD base
        $this->assertEquals(100.0, $currencyService->convert(100.0, 'USD', 'USD'));

        // USD to IDR (validating that rate is positive and reasonable)
        $idr = $currencyService->convert(100.0, 'USD', 'IDR');
        $this->assertGreaterThan(1000000.0, $idr);

        // Format method
        $formatted = $currencyService->format(1000.0, 'USD');
        $this->assertStringContainsString('1,000.00', $formatted);
    }

    public function test_user_can_switch_active_currency_in_session(): void
    {
        $response = $this->actingAs($this->customer)->post(route('currency.switch'), [
            'currency' => 'IDR',
        ]);

        $response->assertSessionHas('active_currency', 'IDR');
    }

    public function test_api_returns_supported_currencies_and_active_rate(): void
    {
        $response = $this->getJson('/api/currencies');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'active_currency',
            'currencies' => [
                'USD', 'IDR', 'SGD', 'EUR', 'MYR'
            ],
        ]);
    }

    public function test_authorized_user_can_view_printable_waybill_document(): void
    {
        $response = $this->actingAs($this->customer)->get(route('shipments.waybill', $this->shipment->id));
        $response->assertStatus(200);
        $response->assertSee('Air Cargo Waybill (e-AWB)');
        $response->assertSee($this->shipment->tracking_number);
        $response->assertSee('Precision Microchips');
    }

    public function test_staff_can_simulate_realtime_radar_telemetry_ping(): void
    {
        $response = $this->actingAs($this->staff)->post(route('shipments.simulatePing', $this->shipment->id));
        $response->assertRedirect(route('shipments.show', $this->shipment->id));

        $this->assertDatabaseHas('tracking_events', [
            'shipment_id' => $this->shipment->id,
            'event_type' => 'TELEMETRY_RADAR_PING',
        ]);
    }

    public function test_configurable_delay_thresholds_in_eta_service(): void
    {
        $etaService = app(EtaService::class);

        // Standard test (diff = 10 hours)
        $expected = now();
        $estimated = now()->addHours(10);

        // Under standard threshold (low: 6, med: 24), 10h is MEDIUM
        $standardCalc = $etaService->calculateDelay($expected, $estimated);
        $this->assertEquals('MEDIUM', $standardCalc['delay_severity']);

        // Custom scenario threshold (Group A: threshold low = 12h)
        $etaService->setThresholds(12.0, 36.0);
        $customCalc = $etaService->calculateDelay($expected, $estimated);
        $this->assertEquals('LOW', $customCalc['delay_severity']);
    }

    public function test_shipment_creation_auto_calculates_item_value_from_weight_and_carrier_rate(): void
    {
        $response = $this->actingAs($this->staff)->post(route('shipments.store'), [
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->shipment->carrier_id, // AIR carrier ($8.50/kg)
            'origin_location_id' => $this->shipment->origin_location_id,
            'destination_location_id' => $this->shipment->destination_location_id,
            'cargo_type' => 'Medical Instruments',
            'total_weight_kg' => 150.0,
            'expected_departure' => now()->format('Y-m-d H:i:s'),
            'expected_arrival' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'items' => [
                [
                    'description' => 'Diagnostic Scanner',
                    'quantity' => 2,
                    'weight_kg' => 100.0,
                    'package_type' => 'CRATE',
                    // value_amount omitted -> should auto-calculate: 100 * 8.50 = 850.00
                ],
                [
                    'description' => 'Custom Sensor Array',
                    'quantity' => 1,
                    'weight_kg' => 50.0,
                    'package_type' => 'BOX',
                    'value_amount' => 5000.00, // explicit override preserved
                ],
            ],
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('shipment_items', [
            'description' => 'Diagnostic Scanner',
            'value_amount' => 850.00,
        ]);

        $this->assertDatabaseHas('shipment_items', [
            'description' => 'Custom Sensor Array',
            'value_amount' => 5000.00,
        ]);
    }

    public function test_shipments_directory_supports_delay_route_date_range_and_sorting_filters(): void
    {
        $response = $this->actingAs($this->staff)->get(route('shipments.index', [
            'is_delayed' => '0',
            'origin_id' => $this->shipment->origin_location_id,
            'destination_id' => $this->shipment->destination_location_id,
            'date_from' => now()->subDays(2)->format('Y-m-d'),
            'date_to' => now()->addDays(2)->format('Y-m-d'),
            'sort_by' => 'expected_departure',
            'sort_order' => 'asc',
        ]));

        $response->assertStatus(200);
        $response->assertSee($this->shipment->tracking_number);

        $delayedOnly = $this->actingAs($this->staff)->get(route('shipments.index', [
            'is_delayed' => '1',
        ]));
        $delayedOnly->assertStatus(200);
        $delayedOnly->assertDontSee($this->shipment->tracking_number);
    }
}
