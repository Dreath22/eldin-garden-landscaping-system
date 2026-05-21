<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_their_own_booking_status()
    {
        $user = User::factory()->create();
        $service = Service::create(['name' => 'Test Service', 'slug' => 'test-service']);
        $booking = Booking::create([
            'user_id' => $user->id,
            'service_id' => $service->id,
            'tiedName' => 'Test Client',
            'tiedAddress' => '123 Test St',
            'status' => 'consulation',
            'currentBasePrice_per_sqm' => 10,
            'sqm' => 100,
            'total_price' => 1000,
        ]);

        $response = $this->actingAs($user)->patch(route('bookings.update-status', $booking), [
            'status' => 'pending',
            'notes' => 'Looking forward to it!',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'pending',
            'notes' => 'Looking forward to it!',
        ]);
    }

    public function test_user_cannot_update_others_booking_status()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $service = Service::create(['name' => 'Test Service', 'slug' => 'test-service']);
        $booking = Booking::create([
            'user_id' => $user1->id,
            'service_id' => $service->id,
            'tiedName' => 'Test Client',
            'tiedAddress' => '123 Test St',
            'status' => 'consulation',
            'currentBasePrice_per_sqm' => 10,
            'sqm' => 100,
            'total_price' => 1000,
        ]);

        $response = $this->actingAs($user2)->patch(route('bookings.update-status', $booking), [
            'status' => 'pending',
        ]);

        $response->assertStatus(403);
    }
}
