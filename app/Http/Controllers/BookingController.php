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
        try {
            $booking = $createBooking->handle(
                $request->validated('room_id'),
                $request->validated('user_id'),
                $request->validated('start_time'),
                $request->validated('end_time'),
            );

            return response()->json([
                'message' => 'Booking created successfully',
                'booking' => new BookingResource($booking),
            ], 201);

        } catch (LogicException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 409);
        }

    }
}
