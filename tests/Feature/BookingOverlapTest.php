<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingOverlapTest extends TestCase
{
    use RefreshDatabase;

    protected Room $room;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a test room and user for all tests
        $this->room = Room::create(['name' => 'Test Room']);
        $this->user = User::factory()->create();
    }

    /**
     * Test that a booking can be created when there are no conflicts.
     */
    public function test_booking_can_be_created_when_room_is_free(): void
    {
        $startTime = now()->addHours(1)->format('Y-m-d H:i:s');
        $endTime = now()->addHours(2)->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/book', [
            'room_id' => $this->room->id,
            'user_id' => $this->user->id,
            'start_time' => $startTime,
            'end_time' => $endTime,
        ]);

        $response->assertStatus(201)
                 ->assertJson([
                     'message' => 'Booking created successfully',
                 ])
                 ->assertJsonStructure([
                     'booking' => [
                         'id',
                         'room_id',
                         'user_id',
                         'start_time',
                         'end_time',
                     ],
                 ]);

        $this->assertDatabaseHas('bookings', [
            'room_id' => $this->room->id,
            'user_id' => $this->user->id,
        ]);
    }

    /**
     * Test that overlapping bookings are rejected.
     */
    public function test_booking_is_rejected_when_times_overlap(): void
    {
        // Create an existing booking from 14:00 to 15:00
        $baseDate = Carbon::tomorrow()->setTime(14, 0);
        $existingStart = $baseDate->copy()->format('Y-m-d H:i:s');
        $existingEnd = $baseDate->copy()->addHour()->format('Y-m-d H:i:s');

        Booking::create([
            'room_id' => $this->room->id,
            'user_id' => $this->user->id,
            'start_time' => $existingStart,
            'end_time' => $existingEnd,
        ]);

        // Try to book from 14:30 to 15:30 (overlaps with existing)
        $newStart = $baseDate->copy()->addMinutes(30)->format('Y-m-d H:i:s');
        $newEnd = $baseDate->copy()->addHours(1)->addMinutes(30)->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/book', [
            'room_id' => $this->room->id,
            'user_id' => $this->user->id,
            'start_time' => $newStart,
            'end_time' => $newEnd,
        ]);

        $response->assertStatus(409)
                 ->assertJson([
                     'message' => 'Room is already booked for the specified time slot',
                 ]);
    }

    /**
     * Test that a booking that starts before and ends during an existing booking is rejected.
     */
    public function test_booking_is_rejected_when_it_starts_before_and_ends_during_existing(): void
    {
        // Create an existing booking from 14:00 to 15:00
        $baseDate = Carbon::tomorrow()->setTime(14, 0);
        $existingStart = $baseDate->copy()->format('Y-m-d H:i:s');
        $existingEnd = $baseDate->copy()->addHour()->format('Y-m-d H:i:s');

        Booking::create([
            'room_id' => $this->room->id,
            'user_id' => $this->user->id,
            'start_time' => $existingStart,
            'end_time' => $existingEnd,
        ]);

        // Try to book from 13:30 to 14:30 (overlaps with existing)
        $newStart = $baseDate->copy()->subMinutes(30)->format('Y-m-d H:i:s');
        $newEnd = $baseDate->copy()->addMinutes(30)->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/book', [
            'room_id' => $this->room->id,
            'user_id' => $this->user->id,
            'start_time' => $newStart,
            'end_time' => $newEnd,
        ]);

        $response->assertStatus(409);
    }

    /**
     * Test that a booking that completely contains an existing booking is rejected.
     */
    public function test_booking_is_rejected_when_it_completely_contains_existing(): void
    {
        // Create an existing booking from 14:00 to 15:00
        $baseDate = Carbon::tomorrow()->setTime(14, 0);
        $existingStart = $baseDate->copy()->format('Y-m-d H:i:s');
        $existingEnd = $baseDate->copy()->addHour()->format('Y-m-d H:i:s');

        Booking::create([
            'room_id' => $this->room->id,
            'user_id' => $this->user->id,
            'start_time' => $existingStart,
            'end_time' => $existingEnd,
        ]);

        // Try to book from 13:00 to 16:00 (completely contains existing)
        $newStart = $baseDate->copy()->subHour()->format('Y-m-d H:i:s');
        $newEnd = $baseDate->copy()->addHours(2)->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/book', [
            'room_id' => $this->room->id,
            'user_id' => $this->user->id,
            'start_time' => $newStart,
            'end_time' => $newEnd,
        ]);

        $response->assertStatus(409);
    }

    /**
     * Test that a booking that is completely contained within an existing booking is rejected.
     */
    public function test_booking_is_rejected_when_it_is_completely_contained_in_existing(): void
    {
        // Create an existing booking from 14:00 to 16:00
        $baseDate = Carbon::tomorrow()->setTime(14, 0);
        $existingStart = $baseDate->copy()->format('Y-m-d H:i:s');
        $existingEnd = $baseDate->copy()->addHours(2)->format('Y-m-d H:i:s');

        Booking::create([
            'room_id' => $this->room->id,
            'user_id' => $this->user->id,
            'start_time' => $existingStart,
            'end_time' => $existingEnd,
        ]);

        // Try to book from 14:30 to 15:30 (completely contained in existing)
        $newStart = $baseDate->copy()->addMinutes(30)->format('Y-m-d H:i:s');
        $newEnd = $baseDate->copy()->addHours(1)->addMinutes(30)->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/book', [
            'room_id' => $this->room->id,
            'user_id' => $this->user->id,
            'start_time' => $newStart,
            'end_time' => $newEnd,
        ]);

        $response->assertStatus(409);
    }

    /**
     * Test that bookings can be adjacent (one ends exactly when another starts).
     */
    public function test_booking_can_be_created_when_adjacent_to_existing(): void
    {
        // Create an existing booking from 14:00 to 15:00
        $baseDate = Carbon::tomorrow()->setTime(14, 0);
        $existingStart = $baseDate->copy()->format('Y-m-d H:i:s');
        $existingEnd = $baseDate->copy()->addHour()->format('Y-m-d H:i:s');

        Booking::create([
            'room_id' => $this->room->id,
            'user_id' => $this->user->id,
            'start_time' => $existingStart,
            'end_time' => $existingEnd,
        ]);

        // Try to book from 15:00 to 16:00 (adjacent, no overlap)
        $newStart = $baseDate->copy()->addHour()->format('Y-m-d H:i:s');
        $newEnd = $baseDate->copy()->addHours(2)->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/book', [
            'room_id' => $this->room->id,
            'user_id' => $this->user->id,
            'start_time' => $newStart,
            'end_time' => $newEnd,
        ]);

        $response->assertStatus(201);
    }

    /**
     * Test that bookings in different rooms don't conflict.
     */
    public function test_bookings_in_different_rooms_dont_conflict(): void
    {
        $room2 = Room::create(['name' => 'Test Room 2']);

        // Create a booking in room 1 from 14:00 to 15:00
        $baseDate = Carbon::tomorrow()->setTime(14, 0);
        $existingStart = $baseDate->copy()->format('Y-m-d H:i:s');
        $existingEnd = $baseDate->copy()->addHour()->format('Y-m-d H:i:s');

        Booking::create([
            'room_id' => $this->room->id,
            'user_id' => $this->user->id,
            'start_time' => $existingStart,
            'end_time' => $existingEnd,
        ]);

        // Try to book the same time in room 2 (should succeed)
        $newStart = $baseDate->copy()->format('Y-m-d H:i:s');
        $newEnd = $baseDate->copy()->addHour()->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/book', [
            'room_id' => $room2->id,
            'user_id' => $this->user->id,
            'start_time' => $newStart,
            'end_time' => $newEnd,
        ]);

        $response->assertStatus(201);
    }
}
