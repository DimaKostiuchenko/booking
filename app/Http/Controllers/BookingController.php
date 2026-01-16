<?php

namespace App\Http\Controllers;

use App\Actions\CreateBooking;
use App\Http\Requests\BookRoomRequest;
use App\Http\Resources\BookingResource;
use Illuminate\Http\JsonResponse;
use LogicException;

class BookingController extends Controller
{
    /**
     * Handles the creation and storage of a new booking.
     *
     * @param  BookRoomRequest  $request  The validated request data for booking a room.
     * @param  CreateBooking  $createBooking  The service responsible for creating the booking.
     * @return JsonResponse A JSON response containing the success message and booking details,
     *                      or an error message and status code in case of failure.
     *
     * @throws LogicException If there is a logical issue during the booking process.
     */
    public function store(BookRoomRequest $request, CreateBooking $createBooking): JsonResponse
    {
        $validated = $request->validated();

        try {
            $booking = $createBooking->handle(
                $validated['room_id'],
                $validated['user_id'],
                $validated['start_time'],
                $validated['end_time'],
            );
        } catch (LogicException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 409);
        }

        return response()->json([
            'message' => 'Booking created successfully',
            'booking' => new BookingResource($booking),
        ], 201);
    }
}
