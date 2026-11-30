<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Annisa Liandes (Admin)',
            'email' => 'admin@agrilian.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);
    }

    public function test_user_can_login_via_web_form(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@agrilian.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_user_can_register_new_account_via_web_form(): void
    {
        $response = $this->post('/register', [
            'name' => 'Mitra Gayo Coffee',
            'email' => 'mitra@gayo.com',
            'password' => 'secret12345',
            'password_confirmation' => 'secret12345',
            'role' => 'customer',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('success');
        $response->assertSessionHas('registered_email', 'mitra@gayo.com');
        $this->assertDatabaseHas('users', [
            'email' => 'mitra@gayo.com',
            'role' => 'customer',
        ]);
    }

    public function test_api_login_returns_sanctum_bearer_token(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'admin@agrilian.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'access_token',
                'token_type',
                'user' => ['id', 'name', 'email', 'role'],
            ]);

        $token = $response->json('access_token');

        // Test accessing protected endpoint with Bearer token
        $meResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/me');

        $meResponse->assertStatus(200)
            ->assertJsonPath('user.email', 'admin@agrilian.com');
    }

    public function test_api_login_fails_with_invalid_credentials(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'admin@agrilian.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_public_tracking_api_returns_shipment_details(): void
    {
        $carrier = Carrier::create(['name' => 'AgriLian Fleet', 'code' => 'AGLN', 'transport_mode' => 'TRUCK']);
        $origin = Location::create(['name' => 'Takengon Hub', 'code' => 'IDTKN', 'type' => 'ORIGIN_WAREHOUSE', 'city' => 'Takengon', 'country' => 'Indonesia', 'latitude' => 4.6, 'longitude' => 96.8]);
        $dest = Location::create(['name' => 'Singapore Port', 'code' => 'SGSIN', 'type' => 'DESTINATION_PORT', 'city' => 'Singapore', 'country' => 'Singapore', 'latitude' => 1.2, 'longitude' => 103.8]);

        $shipment = Shipment::create([
            'tracking_number' => 'AGLN-2026-TEST01',
            'customer_id' => $this->admin->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $dest->id,
            'cargo_type' => 'Arabica Gayo Sample',
            'weight_kg' => 100,
            'expected_departure' => Carbon::now(),
            'expected_arrival' => Carbon::now()->addDays(5),
            'estimated_arrival' => Carbon::now()->addDays(5),
            'status' => 'IN_TRANSIT',
        ]);

        $response = $this->getJson("/api/track/{$shipment->tracking_number}");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.tracking_number', 'AGLN-2026-TEST01');
    }

    public function test_web_routes_render_html_successfully(): void
    {
        $carrier = Carrier::create(['name' => 'AgriLian Fleet', 'code' => 'AGLN', 'transport_mode' => 'TRUCK']);
        $origin = Location::create(['name' => 'Takengon Hub', 'code' => 'IDTKN', 'type' => 'ORIGIN_WAREHOUSE', 'city' => 'Takengon', 'country' => 'Indonesia', 'latitude' => 4.6, 'longitude' => 96.8]);
        $dest = Location::create(['name' => 'Singapore Port', 'code' => 'SGSIN', 'type' => 'DESTINATION_PORT', 'city' => 'Singapore', 'country' => 'Singapore', 'latitude' => 1.2, 'longitude' => 103.8]);

        $shipment = Shipment::create([
            'tracking_number' => 'AGLN-2026-TEST02',
            'customer_id' => $this->admin->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $dest->id,
            'cargo_type' => 'Arabica Gayo Sample',
            'weight_kg' => 100,
            'expected_departure' => Carbon::now(),
            'expected_arrival' => Carbon::now()->addDays(5),
            'estimated_arrival' => Carbon::now()->addDays(5),
            'status' => 'IN_TRANSIT',
        ]);

        // 1. Public tracker page
        $this->get('/track')->assertStatus(200);
        $this->get("/track/{$shipment->tracking_number}")->assertStatus(200);

        // 2. Login page
        $this->get('/login')->assertStatus(200);

        // 3. Authenticated dashboard & shipments
        $this->actingAs($this->admin)->get('/dashboard')->assertStatus(200);
        $this->actingAs($this->admin)->get('/commodities')->assertStatus(200);
        $this->actingAs($this->admin)->get('/shipments')->assertStatus(200);
        $this->actingAs($this->admin)->get("/shipments/{$shipment->id}")->assertStatus(200);
        $this->actingAs($this->admin)->get("/shipments/{$shipment->id}/print")->assertStatus(200);
        $this->actingAs($this->admin)->get('/shipments/create')->assertStatus(200);
    }

    public function test_public_registration_forces_customer_role_even_if_operator_submitted(): void
    {
        $response = $this->post('/register', [
            'name' => 'Attempted Hacker',
            'email' => 'hacker@agrilian.com',
            'password' => 'secret12345',
            'password_confirmation' => 'secret12345',
            'role' => 'operator', // Attacker trying to register as operator
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('success');
        // Must be forced to customer role!
        $this->assertDatabaseHas('users', [
            'email' => 'hacker@agrilian.com',
            'role' => 'customer',
        ]);
    }

    public function test_admin_can_access_staff_management_and_provision_operator(): void
    {
        // 1. Admin can access staff management view
        $this->actingAs($this->admin)->get('/users')->assertStatus(200);

        // 2. Admin can provision a new operator staff member
        $response = $this->actingAs($this->admin)->post('/users', [
            'name' => 'Budi Santoso (Staf Gudang)',
            'email' => 'budi.ops@agrilian.com',
            'role' => 'operator',
            'password' => 'staffpass123',
            'password_confirmation' => 'staffpass123',
        ]);

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', [
            'email' => 'budi.ops@agrilian.com',
            'role' => 'operator',
        ]);
    }

    public function test_non_admin_cannot_access_staff_management(): void
    {
        $customer = User::create([
            'name' => 'Regular Customer',
            'email' => 'cust@agrilian.com',
            'password' => bcrypt('password123'),
            'role' => 'customer',
        ]);

        $response = $this->actingAs($customer)->get('/users');
        $response->assertRedirect('/dashboard');
    }

    public function test_carriers_showcase_page_loads_with_four_carriers(): void
    {
        Carrier::create(['code' => 'AGLN', 'name' => 'AgriLian Logistics', 'transport_mode' => 'TRUCK', 'contact_email' => 'a@a.id', 'is_active' => true]);
        Carrier::create(['code' => 'MAERSK', 'name' => 'Maersk Line', 'transport_mode' => 'VESSEL', 'contact_email' => 'm@m.com', 'is_active' => true]);
        Carrier::create(['code' => 'GIA', 'name' => 'Garuda Indonesia', 'transport_mode' => 'AIR', 'contact_email' => 'g@g.com', 'is_active' => true]);
        Carrier::create(['code' => 'SMDR', 'name' => 'Samudera Indonesia', 'transport_mode' => 'VESSEL', 'contact_email' => 's@s.id', 'is_active' => true]);

        $response = $this->actingAs($this->admin)->get('/carriers');
        $response->assertStatus(200);
        $response->assertSee('AgriLian Logistics');
        $response->assertSee('Maersk Line');
        $response->assertSee('Garuda Indonesia');
        $response->assertSee('Samudera Indonesia');
    }

    public function test_reports_page_accessible_and_can_export_csv(): void
    {
        $response = $this->actingAs($this->admin)->get('/reports');
        $response->assertStatus(200);
        $response->assertSee('Laporan Rekapitulasi');

        $csvResponse = $this->actingAs($this->admin)->get('/reports?export=csv');
        $csvResponse->assertStatus(200);
        $this->assertEquals('text/csv; charset=utf-8', $csvResponse->headers->get('content-type'));
    }
}
