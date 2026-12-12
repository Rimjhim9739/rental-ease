<?php

namespace Tests\Feature;

use App\Models\Bike;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBikeManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }

    private function bikeData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Activa 6G',
            'brand' => 'Honda',
            'category' => 'Scooter',
            'registration_number' => 'KA01AB1234',
            'description' => 'Well-maintained scooter',
            'price_per_day' => 500,
            'location' => 'Bengaluru',
            'image_url' => null,
            'is_available' => 1,
        ], $overrides);
    }

    public function test_admin_can_view_bike_management_page(): void
    {
        $admin = $this->createAdmin();

        Bike::create($this->bikeData());

        $this->actingAs($admin)
            ->get(route('admin.bikes.index'))
            ->assertOk()
            ->assertSee('Activa 6G');
    }

    public function test_admin_can_add_a_bike(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.bikes.store'), $this->bikeData())
            ->assertRedirect(route('admin.bikes.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bikes', [
            'name' => 'Activa 6G',
            'registration_number' => 'KA01AB1234',
        ]);
    }

    public function test_admin_can_update_a_bike(): void
    {
        $admin = $this->createAdmin();

        $bike = Bike::create($this->bikeData());

        $this->actingAs($admin)
            ->put(route('admin.bikes.update', $bike), $this->bikeData([
                'name' => 'Updated Activa',
                'registration_number' => 'KA01AB1234',
            ]))
            ->assertRedirect(route('admin.bikes.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bikes', [
            'id' => $bike->id,
            'name' => 'Updated Activa',
        ]);
    }

    public function test_admin_can_delete_a_bike_without_bookings(): void
    {
        $admin = $this->createAdmin();

        $bike = Bike::create($this->bikeData());

        $this->actingAs($admin)
            ->delete(route('admin.bikes.destroy', $bike))
            ->assertRedirect(route('admin.bikes.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('bikes', [
            'id' => $bike->id,
        ]);
    }

    public function test_admin_cannot_delete_a_bike_with_bookings(): void
    {
        $admin = $this->createAdmin();
        $customer = User::factory()->create();

        $bike = Bike::create($this->bikeData());

        Booking::create([
            'user_id' => $customer->id,
            'bike_id' => $bike->id,
            'start_date' => '2026-12-15',
            'end_date' => '2026-12-17',
            'total_amount' => 1000,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.bikes.destroy', $bike))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('bikes', [
            'id' => $bike->id,
        ]);
    }

    public function test_customer_cannot_access_bike_management(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('admin.bikes.index'))
            ->assertForbidden();
    }
}
