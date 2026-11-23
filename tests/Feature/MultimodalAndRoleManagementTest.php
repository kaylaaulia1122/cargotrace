<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultimodalAndRoleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $staff;
    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@test.com',
        ]);

        $this->staff = User::factory()->create([
            'role' => 'staff',
            'email' => 'staff@test.com',
        ]);

        $this->customer = User::factory()->create([
            'role' => 'customer',
            'email' => 'customer@test.com',
        ]);
    }

    public function test_admin_can_access_locations_and_create_bandara_pelabuhan_and_cargo_darat(): void
    {
        $response = $this->actingAs($this->admin)->get(route('locations.index'));
        $response->assertStatus(200);

        // Create Bandara (AIR)
        $airResponse = $this->actingAs($this->admin)->post(route('locations.store'), [
            'code' => 'TEST-AIR',
            'name' => 'Test International Airport',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'type' => 'AIR',
            'latitude' => -6.1275,
            'longitude' => 106.6537,
        ]);
        $airResponse->assertRedirect(route('locations.index'));
        $this->assertDatabaseHas('locations', ['code' => 'TEST-AIR', 'type' => 'AIR']);

        // Create Pelabuhan (SEA)
        $seaResponse = $this->actingAs($this->admin)->post(route('locations.store'), [
            'code' => 'TEST-SEA',
            'name' => 'Test Seaport Terminal',
            'city' => 'Surabaya',
            'country' => 'Indonesia',
            'type' => 'SEA',
            'latitude' => -7.2023,
            'longitude' => 112.7335,
        ]);
        $seaResponse->assertRedirect(route('locations.index'));
        $this->assertDatabaseHas('locations', ['code' => 'TEST-SEA', 'type' => 'SEA']);

        // Create Cargo Darat (LAND)
        $landResponse = $this->actingAs($this->admin)->post(route('locations.store'), [
            'code' => 'TEST-LAND',
            'name' => 'Test Dry Port Inland Hub',
            'city' => 'Bekasi',
            'country' => 'Indonesia',
            'type' => 'LAND',
            'latitude' => -6.2847,
            'longitude' => 107.1683,
        ]);
        $landResponse->assertRedirect(route('locations.index'));
        $this->assertDatabaseHas('locations', ['code' => 'TEST-LAND', 'type' => 'LAND']);
    }

    public function test_customer_cannot_create_or_modify_locations_or_carriers(): void
    {
        $response = $this->actingAs($this->customer)->post(route('locations.store'), [
            'code' => 'HACK-LOC',
            'name' => 'Unauthorized Location',
            'city' => 'City',
            'country' => 'Country',
            'type' => 'AIR',
            'latitude' => 0,
            'longitude' => 0,
        ]);
        $response->assertStatus(403);

        $carrierResponse = $this->actingAs($this->customer)->post(route('carriers.store'), [
            'code' => 'HACK-CARRIER',
            'name' => 'Unauthorized Carrier',
            'type' => 'LAND',
        ]);
        $carrierResponse->assertStatus(403);
    }

    public function test_admin_can_manage_users_and_update_role(): void
    {
        $response = $this->actingAs($this->admin)->get(route('users.index'));
        $response->assertStatus(200);

        // Change role from customer to staff
        $roleResponse = $this->actingAs($this->admin)->patch(route('users.updateRole', $this->customer->id), [
            'role' => 'staff',
        ]);
        $roleResponse->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $this->customer->id,
            'role' => 'staff',
        ]);
    }

    public function test_non_admin_cannot_access_user_management_or_audit_logs(): void
    {
        // Staff accessing users
        $staffUserResponse = $this->actingAs($this->staff)->get(route('users.index'));
        $staffUserResponse->assertStatus(403);

        // Staff accessing audit logs
        $staffAuditResponse = $this->actingAs($this->staff)->get(route('audit-logs.index'));
        $staffAuditResponse->assertStatus(403);

        // Customer accessing users
        $customerUserResponse = $this->actingAs($this->customer)->get(route('users.index'));
        $customerUserResponse->assertStatus(403);
    }
}
