<?php

namespace Tests\Feature;

use App\Mail\BookingConfirmation;
use App\Models\Bike;
use App\Models\Booking;
use App\Models\BlockedDate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingApiTest extends TestCase
{
    use RefreshDatabase;

    private function createBike(): Bike
    {
        return Bike::create([
            'name' => 'Test Royal Enfield',
            'brand' => 'Royal Enfield',
            'category' => 'Cruiser',
            'registration_number' => 'TEST123',
            'description' => 'Bike created for automated testing.',
            'price_per_day' => 1000,
            'location' => 'Bengaluru',
            'is_available' => true,
        ]);
    }

    // Test 1: Get all available bikes
    public function test_bikes_api_returns_available_bikes(): void
    {
        $bike = $this->createBike();

        $response = $this->getJson('/api/bikes');

        $response->assertOk()
            ->assertJsonFragment([
                'id' => $bike->id,
                'name' => 'Test Royal Enfield',
            ]);
    }

    // Test 2: Check availability for free dates
    public function test_availability_api_returns_available_for_free_dates(): void
    {
        $bike = $this->createBike();

        $startDate = now()->addDays(5)->toDateString();
        $endDate = now()->addDays(7)->toDateString();

        $response = $this->getJson(
            "/api/bikes/{$bike->id}/availability?start_date={$startDate}&end_date={$endDate}"
        );

        $response->assertOk()
            ->assertJson([
                'available' => true,
                'bike' => [
                    'id' => $bike->id,
                    'name' => 'Test Royal Enfield',
                ],
            ]);
    }

    // Test 3: Customer can create a booking
    public function test_customer_can_create_a_booking(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $bike = $this->createBike();

        $startDate = now()->addDays(5)->toDateString();
        $endDate = now()->addDays(7)->toDateString();

        $response = $this->actingAs($user)->post('/bookings', [
            'bike_id' => $bike->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'notes' => 'Automated test booking',
        ]);

        $response->assertRedirect(route('bookings.index'));

        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'bike_id' => $bike->id,
            'total_amount' => 3000,
            'status' => 'pending',
        ]);

        Mail::assertSent(BookingConfirmation::class, function ($mail) use ($user, $bike) {
            return $mail->hasTo($user->email)
                && $mail->booking->bike_id === $bike->id;
        });
    }

    // Test 4: Prevent overlapping bookings
    public function test_customer_cannot_book_already_reserved_dates(): void
    {
        $user = User::factory()->create();
        $bike = $this->createBike();

        $startDate = now()->addDays(5)->toDateString();
        $endDate = now()->addDays(7)->toDateString();

        Booking::create([
            'user_id' => $user->id,
            'bike_id' => $bike->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_amount' => 3000,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        $response = $this->actingAs($user)
            ->from("/bikes/{$bike->id}/book")
            ->post('/bookings', [
                'bike_id' => $bike->id,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]);

        $response->assertSessionHasErrors('start_date');

        $this->assertDatabaseCount('bookings', 1);
    }

    // Test 5: Admin-blocked dates are unavailable through API
    public function test_availability_api_rejects_admin_blocked_dates(): void
    {
        $bike = $this->createBike();
        $blockedDate = now()->addDays(5)->toDateString();

        BlockedDate::create([
            'bike_id' => $bike->id,
            'blocked_date' => $blockedDate,
            'reason' => 'Maintenance',
        ]);

        $response = $this->getJson(
            "/api/bikes/{$bike->id}/availability?start_date={$blockedDate}&end_date={$blockedDate}"
        );

        $response->assertOk()
            ->assertJson([
                'available' => false,
                'message' => 'This bike has blocked dates during your selected period.',
            ]);
    }

    // Test 6: Customer cannot book admin-blocked dates
    public function test_customer_cannot_book_admin_blocked_dates(): void
    {
        $user = User::factory()->create();
        $bike = $this->createBike();
        $blockedDate = now()->addDays(5)->toDateString();

        BlockedDate::create([
            'bike_id' => $bike->id,
            'blocked_date' => $blockedDate,
            'reason' => 'Maintenance',
        ]);

        $response = $this->actingAs($user)
            ->from("/bikes/{$bike->id}/book")
            ->post('/bookings', [
                'bike_id' => $bike->id,
                'start_date' => $blockedDate,
                'end_date' => $blockedDate,
            ]);

        $response->assertSessionHasErrors('start_date');

        $this->assertDatabaseCount('bookings', 0);
    }
}
