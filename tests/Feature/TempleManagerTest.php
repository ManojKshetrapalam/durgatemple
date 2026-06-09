<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Temple;
use App\Models\Festival;
use App\Models\DarshanBooking;
use App\Models\Donation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TempleManagerTest extends TestCase
{
    use RefreshDatabase;

    private $admin;
    private $managerDurga;
    private $managerShiva;
    private $templeDurga;
    private $templeShiva;

    protected function setUp(): void
    {
        parent::setUp();

        // Create Durga Temple
        $this->templeDurga = Temple::create([
            'name' => 'Durga Devi Temple',
            'description' => 'Durga temple description',
            'location' => 'Vindhya hills',
            'opening_time' => '06:00:00',
            'closing_time' => '21:00:00',
            'theme_tint' => 'durga',
            'image_path' => 'temple_durga.jpg',
        ]);

        // Create Shiva Temple
        $this->templeShiva = Temple::create([
            'name' => 'Someshwara Shiva Temple',
            'description' => 'Shiva temple description',
            'location' => 'Ganges riverbank',
            'opening_time' => '05:00:00',
            'closing_time' => '22:00:00',
            'theme_tint' => 'shiva',
            'image_path' => 'temple_shiva.jpg',
        ]);

        // Admin User
        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        // Durga Manager User
        $this->managerDurga = User::create([
            'name' => 'Durga Manager',
            'email' => 'durga@test.com',
            'password' => bcrypt('password123'),
            'role' => 'manager',
            'temple_id' => $this->templeDurga->id,
        ]);

        // Shiva Manager User
        $this->managerShiva = User::create([
            'name' => 'Shiva Manager',
            'email' => 'shiva@test.com',
            'password' => bcrypt('password123'),
            'role' => 'manager',
            'temple_id' => $this->templeShiva->id,
        ]);
    }

    public function test_manager_login_redirects_to_admin_dashboard()
    {
        $response = $this->post('/login', [
            'email' => 'durga@test.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_manager_can_only_see_their_own_temple_in_index()
    {
        $response = $this->actingAs($this->managerDurga)
            ->get('/admin/temples');

        $response->assertStatus(200);
        $response->assertSee('Durga Devi Temple');
        $response->assertDontSee('Someshwara Shiva Temple');
    }

    public function test_manager_cannot_edit_another_temple()
    {
        $response = $this->actingAs($this->managerDurga)
            ->get("/admin/temples/{$this->templeShiva->id}/edit");

        $response->assertStatus(403);
    }

    public function test_manager_cannot_update_another_temple()
    {
        $response = $this->actingAs($this->managerDurga)
            ->put("/admin/temples/{$this->templeShiva->id}", [
                'name' => 'Attempted Hack',
                'description' => 'Will fail',
                'location' => 'Nowhere',
                'opening_time' => '06:00:00',
                'closing_time' => '12:00:00',
                'theme_tint' => 'shiva',
            ]);

        $response->assertStatus(403);
    }

    public function test_manager_can_only_view_their_temples_festivals()
    {
        $festivalDurga = Festival::create([
            'name' => 'Durga Puja',
            'description' => 'Description',
            'date' => '2026-10-12',
            'temple_id' => $this->templeDurga->id,
        ]);

        $festivalShiva = Festival::create([
            'name' => 'Shiva Puja',
            'description' => 'Description',
            'date' => '2026-11-12',
            'temple_id' => $this->templeShiva->id,
        ]);

        $response = $this->actingAs($this->managerDurga)
            ->get('/admin/festivals');

        $response->assertStatus(200);
        $response->assertSee('Durga Puja');
        $response->assertDontSee('Shiva Puja');
    }

    public function test_manager_cannot_edit_another_temples_festival()
    {
        $festivalShiva = Festival::create([
            'name' => 'Shiva Puja',
            'description' => 'Description',
            'date' => '2026-11-12',
            'temple_id' => $this->templeShiva->id,
        ]);

        $response = $this->actingAs($this->managerDurga)
            ->get("/admin/festivals/{$festivalShiva->id}/edit");

        $response->assertStatus(403);
    }

    public function test_manager_cannot_delete_another_temples_festival()
    {
        $festivalShiva = Festival::create([
            'name' => 'Shiva Puja',
            'description' => 'Description',
            'date' => '2026-11-12',
            'temple_id' => $this->templeShiva->id,
        ]);

        $response = $this->actingAs($this->managerDurga)
            ->delete("/admin/festivals/{$festivalShiva->id}");

        $response->assertStatus(403);
    }

    public function test_manager_can_only_view_their_temples_bookings()
    {
        $devotee = User::create([
            'name' => 'Devotee User',
            'email' => 'devotee@test.com',
            'password' => bcrypt('password123'),
            'role' => 'devotee',
        ]);

        $bookingDurga = DarshanBooking::create([
            'booking_number' => 'BK-1111',
            'devotee_id' => $devotee->id,
            'temple_id' => $this->templeDurga->id,
            'booking_date' => '2026-06-15',
            'time_slot' => 'Morning',
            'number_of_devotees' => 2,
            'status' => 'pending',
        ]);

        $bookingShiva = DarshanBooking::create([
            'booking_number' => 'BK-2222',
            'devotee_id' => $devotee->id,
            'temple_id' => $this->templeShiva->id,
            'booking_date' => '2026-06-16',
            'time_slot' => 'Evening',
            'number_of_devotees' => 4,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->managerDurga)
            ->get('/admin/bookings');

        $response->assertStatus(200);
        $response->assertSee('BK-1111');
        $response->assertDontSee('BK-2222');
    }

    public function test_manager_cannot_update_status_of_another_temples_booking()
    {
        $devotee = User::create([
            'name' => 'Devotee User',
            'email' => 'devotee@test.com',
            'password' => bcrypt('password123'),
            'role' => 'devotee',
        ]);

        $bookingShiva = DarshanBooking::create([
            'booking_number' => 'BK-2222',
            'devotee_id' => $devotee->id,
            'temple_id' => $this->templeShiva->id,
            'booking_date' => '2026-06-16',
            'time_slot' => 'Evening',
            'number_of_devotees' => 4,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->managerDurga)
            ->post("/admin/bookings/{$bookingShiva->id}/status", [
                'status' => 'accepted',
                'remarks' => 'Confirmed by wrong manager',
            ]);

        $response->assertStatus(403);
    }

    public function test_manager_cannot_access_static_pages_management()
    {
        $response = $this->actingAs($this->managerDurga)
            ->get('/admin/pages');

        $response->assertStatus(403);
    }
}
