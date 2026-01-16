<?php

namespace App\Actions;

use App\Models\Booking;
use Carbon\Carbon;
use LogicException;

class CreateBooking
{
    /**
     * Handles the creation of a booking for a specific room and time period.
     *
     * Validates whether the given time period conflicts with any existing bookings
     * for the specified room. If a conflict is detected, an exception is thrown.
     * Otherwise, a new booking record is created.
     *
     * @param  int  $roomId  The ID of the room to be booked.
     * @param  int  $userId  The ID of the user making the booking.
     * @param  string  $startTime  The start time of the booking in a parsable datetime format.
     * @param  string  $endTime  The end time of the booking in a parsable datetime format.
     * @return Booking The successfully created booking record.
     *
     * @throws LogicException If the room is already booked during the specified time period.
     */
    public function handle(int $roomId, int $userId, string $startTime, string $endTime): Booking
    {
        $startAt = Carbon::parse($startTime);
        $endAt = Carbon::parse($endTime);

        $hasConflict = Booking::query()
            ->where('room_id', $roomId)
            ->where('start_time', '<', $endAt)
            ->where('end_time', '>', $startAt)
            ->exists();

        if ($hasConflict) {
            throw new LogicException('Room is already booked for the specified time slot', 409);
        }

        return Booking::query()->create([
            'room_id' => $roomId,
            'user_id' => $userId,
            'start_time' => $startAt,
            'end_time' => $endAt,
        ]);
    }
}
