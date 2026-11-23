<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\ShipmentService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ShipmentLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected User $staff;
    protected User $customer;
    protected Carrier $carrier;
    protected Location $origin;
    protected Location $destination;
    protected ShipmentService $shipmentService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->shipmentService = app(ShipmentService::class);

        $this->staff = User::factory()->create(['role' => 'staff']);
        $this->customer = User::factory()->create(['role' => 'customer']);

        $this->carrier = Carrier::create([
            'code' => 'GA',
            'name' => 'Garuda Indonesia Cargo',
            'type' => 'AIR',
            'is_active' => true,
        ]);

        $this->origin = Location::create([
            'code' => 'CGK',
            'name' => 'Soekarno Hatta',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'type' => 'AIR',
            'latitude' => -6.1275,
            'longitude' => 106.6537,
        ]);

        $this->destination = Location::create([
            'code' => 'SIN',
            'name' => 'Changi',
            'city' => 'Singapore',
            'country' => 'Singapore',
            'type' => 'AIR',
            'latitude' => 1.3644,
            'longitude' => 103.9915,
        ]);
    }

    public function test_shipment_is_created_with_initial_created_status(): void
    {
        $shipment = $this->shipmentService->createShipment([
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_location_id' => $this->origin->id,
            'destination_location_id' => $this->destination->id,
            'cargo_type' => 'Test Cargo',
            'total_weight_kg' => 100.5,
            'expected_departure' => Carbon::now()->addHour(),
            'expected_arrival' => Carbon::now()->addDays(2),
        ], $this->staff);

        $this->assertEquals(Shipment::STATUS_CREATED, $shipment->status);
        $this->assertFalse($shipment->is_delayed);
        $this->assertCount(1, $shipment->trackingEvents);
        $this->assertEquals('ORDER_CREATED', $shipment->trackingEvents->first()->event_type);
    }

    public function test_valid_sequential_lifecycle_transitions(): void
    {
        $shipment = $this->shipmentService->createShipment([
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_location_id' => $this->origin->id,
            'destination_location_id' => $this->destination->id,
            'cargo_type' => 'Test Cargo',
            'total_weight_kg' => 100.5,
            'expected_departure' => Carbon::now()->addHour(),
            'expected_arrival' => Carbon::now()->addDays(2),
        ], $this->staff);

        // 1. CREATED -> BOOKED
        $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_BOOKED);
        $this->assertEquals(Shipment::STATUS_BOOKED, $shipment->fresh()->status);

        // 2. BOOKED -> PICKED_UP
        $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_PICKED_UP);
        $this->assertEquals(Shipment::STATUS_PICKED_UP, $shipment->fresh()->status);

        // 3. PICKED_UP -> IN_TRANSIT
        $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_IN_TRANSIT);
        $this->assertEquals(Shipment::STATUS_IN_TRANSIT, $shipment->fresh()->status);
        $this->assertNotNull($shipment->fresh()->actual_departure);

        // 4. IN_TRANSIT -> DELIVERED
        $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_DELIVERED);
        $this->assertEquals(Shipment::STATUS_DELIVERED, $shipment->fresh()->status);
        $this->assertNotNull($shipment->fresh()->actual_arrival);
    }

    public function test_invalid_status_transition_is_blocked_by_state_machine(): void
    {
        $shipment = $this->shipmentService->createShipment([
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_location_id' => $this->origin->id,
            'destination_location_id' => $this->destination->id,
            'cargo_type' => 'Test Cargo',
            'total_weight_kg' => 100.5,
            'expected_departure' => Carbon::now()->addHour(),
            'expected_arrival' => Carbon::now()->addDays(2),
        ], $this->staff);

        // Direct jump from CREATED -> DELIVERED is not allowed
        $this->expectException(ValidationException::class);
        $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_DELIVERED);
    }

    public function test_terminal_delivered_status_cannot_be_reverted(): void
    {
        $shipment = $this->shipmentService->createShipment([
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_location_id' => $this->origin->id,
            'destination_location_id' => $this->destination->id,
            'cargo_type' => 'Test Cargo',
            'total_weight_kg' => 100.5,
            'expected_departure' => Carbon::now()->addHour(),
            'expected_arrival' => Carbon::now()->addDays(2),
        ], $this->staff);

        // Progress all the way to DELIVERED
        $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_BOOKED);
        $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_PICKED_UP);
        $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_IN_TRANSIT);
        $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_DELIVERED);

        $this->assertTrue($shipment->fresh()->isTerminal());

        // Attempting to revert DELIVERED -> IN_TRANSIT must throw ValidationException
        $this->expectException(ValidationException::class);
        $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_IN_TRANSIT);
    }
}
