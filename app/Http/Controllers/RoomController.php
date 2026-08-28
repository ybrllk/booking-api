<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // GET /api/rooms
    public function index()
    {
        return Room::all();
    }

    // POST /api/rooms
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'capacity' => 'required|integer|min:1',
        ]);

        $room = Room::create($validated);

        return response()->json($room, 201);
    }

    // GET /api/rooms/{room}
    public function show(Room $room)
    {
        return $room;
    }

    // PUT /api/rooms/{room}
    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'location' => 'nullable|string|max:255',
            'capacity' => 'sometimes|integer|min:1',
        ]);

        $room->update($validated);

        return $room;
    }

    // DELETE /api/rooms/{room}
    public function destroy(Room $room)
    {
        $room->delete();

        return response()->json(null, 204);
    }
}