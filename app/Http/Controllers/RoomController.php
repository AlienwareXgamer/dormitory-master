<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('tenant')->orderBy('room_number')->get();
        return view('rooms.index', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number' => 'required|integer|min:1|unique:rooms,room_number',
        ]);

        Room::create([
            'room_number' => $validated['room_number'],
            'is_occupied' => false,
            'has_pending_bills' => false,
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room added successfully.');
    }

    public function destroy(Room $room)
    {
        if ($room->is_occupied) {
            return redirect()->route('rooms.index')->with('error', 'Cannot delete an occupied room.');
        }

        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully.');
    }
}
