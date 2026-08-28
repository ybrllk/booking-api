<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // GET /api/bookings
    public function index()
    {
        return Booking::with(['user', 'room'])->get();
    }

    // POST /api/bookings
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'room_id' => 'required|exists:rooms,id',
            'title' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'attendees' => 'required|integer|min:1',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        // Check capacity
        if ($validated['attendees'] > $room->capacity) {
            return response()->json([
                'message' => "This room's capacity is {$room->capacity}, but {$validated['attendees']} attendees were requested."
            ], 422);
        }

        // Check for overlapping approved bookings on the same room
        $overlap = Booking::where('room_id', $validated['room_id'])
            ->where('status', 'approved')
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        if ($overlap) {
            return response()->json([
                'message' => 'This room is already booked during the requested time.'
            ], 409);
        }

        $booking = Booking::create($validated);

        return response()->json($booking, 201);
    }

    // GET /api/bookings/{booking}
    public function show(Booking $booking)
    {
        return $booking->load(['user', 'room']);
    }

    // PUT /api/bookings/{booking} — used for approve/reject
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $booking->update($validated);

        return $booking;
    }

    // DELETE /api/bookings/{booking}
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return response()->json(null, 204);
    }
}