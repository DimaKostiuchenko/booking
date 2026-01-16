<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRoomRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class BookingController extends Controller
{
    /**
     * Store a new booking.
     */
    public function store(BookRoomRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $roomId = $validated['room_id'];
        $userId = $validated['user_id'];
        $startTime = $validated['start_time'];
        $endTime = $validated['end_time'];

        // Check if room exists (already validated by request, but double-check for safety)
        $room = Room::find($roomId);
        if (! $room) {
            return response()->json([
                'message' => 'Room not found',
            ], 404);
        }

        // Check if user exists (already validated by request, but double-check for safety)
        $user = User::find($userId);
        if (! $user) {
            return response()->json([
                'message' => 'User not found',
            ], 404);
        }

        // Check for overlapping bookings
        // A booking overlaps if: start_time < new_end_time AND end_time > new_start_time
        $hasConflict = Booking::where('room_id', $roomId)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where('start_time', '<', $endTime)
                      ->where('end_time', '>', $startTime);
            })
            ->exists();

        if ($hasConflict) {
            return response()->json([
                'message' => 'Room is already booked for the specified time slot',
            ], 409);
        }

        // Create the booking
        $booking = Booking::create([
            'room_id' => $roomId,
            'user_id' => $userId,
            'start_time' => $startTime,
            'end_time' => $endTime,
        ]);

        return response()->json([
            'message' => 'Booking created successfully',
            'booking' => new BookingResource($booking),
        ], 201);
    }
}
