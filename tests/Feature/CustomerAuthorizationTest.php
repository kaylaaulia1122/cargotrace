<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CustomerAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer1;
    protected User $customer2;
    protected User $staff;
    protected User $admin;
    protected Shipment $shipmentCust1;
    protected Shipment $shipmentCust2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer1 = User::factory()->create(['role' => 'customer']);
        $this->customer2 = User::factory()->create(['role' => 'customer']);
        $this->staff = User::factory()->create(['role' => 'staff']);
        $this->admin = User::factory()->create(['role' => 'admin']);

        $carrier = Carrier::create(['code' => 'CR1', 'name' => 'Carrier 1', 'type' => 'SEA']);
        $loc1 = Location::create(['code' => 'LC1', 'name' => 'Loc 1', 'city' => 'Jakarta', 'country' => 'ID', 'type' => 'SEA', 'latitude' => -6.1, 'longitude' => 106.8]);
        $loc2 = Location::create(['code' => 'LC2', 'name' => 'Loc 2', 'city' => 'Singapore', 'country' => 'SG', 'type' => 'SEA', 'latitude' => 1.2, 'longitude' => 103.8]);

        $this->shipmentCust1 = Shipment::create([
            'tracking_number' => 'CT-CUST1-001',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $loc1->id,
            'destination_location_id' => $loc2->id,
            'cargo_type' => 'Goods Customer 1',
            'total_weight_kg' => 500,
            'status' => 'IN_TRANSIT',
            'expected_departure' => Carbon::now(),
            'expected_arrival' => Carbon::now()->addDays(3),
        ]);

        $this->shipmentCust2 = Shipment::create([
            'tracking_number' => 'CT-CUST2-002',
            'customer_id' => $this->customer2->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $loc1->id,
            'destination_location_id' => $loc2->id,
            'cargo_type' => 'Goods Customer 2',
            'total_weight_kg' => 800,
            'status' => 'IN_TRANSIT',
            'expected_departure' => Carbon::now(),
            'expected_arrival' => Carbon::now()->addDays(3),
        ]);
    }

    public function test_customer_can_view_their_own_shipment(): void
    {
        $response = $this->actingAs($this->customer1)
            ->get(route('shipments.show', $this->shipmentCust1->id));

        $response->assertStatus(200);
        $response->assertSee('CT-CUST1-001');
    }

    public function test_customer_is_forbidden_from_viewing_another_customers_shipment(): void
    {
        // Customer 1 tries to access Customer 2's shipment
        $response = $this->actingAs($this->customer1)
            ->get(route('shipments.show', $this->shipmentCust2->id));

        $response->assertStatus(403);
    }

    public function test_customer_is_forbidden_on_api_when_accessing_other_shipment(): void
    {
        Sanctum::actingAs($this->customer1, ['*']);

        $response = $this->getJson("/api/shipments/{$this->shipmentCust2->id}");

        $response->assertStatus(403);
    }

    public function test_customer_cannot_create_shipments(): void
    {
        $response = $this->actingAs($this->customer1)
            ->get(route('shipments.create'));

        $response->assertStatus(403);
    }

    public function test_staff_and_admin_can_view_any_shipment(): void
    {
        // Staff accessing Customer 1's shipment -> Allowed (200)
        $this->actingAs($this->staff)
            ->get(route('shipments.show', $this->shipmentCust1->id))
            ->assertStatus(200);

        // Admin accessing Customer 2's shipment -> Allowed (200)
        $this->actingAs($this->admin)
            ->get(route('shipments.show', $this->shipmentCust2->id))
            ->assertStatus(200);
    }
}
