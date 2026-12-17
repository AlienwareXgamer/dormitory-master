<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\Roomed;
use App\Models\Tenant;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function create(Roomed $roomed)
    {
        $isOccupied = Room::where('room_number', $roomed->room_number)->where('is_occupied', true)->exists();
        if ($roomed->is_reserved || $isOccupied) {
            return redirect()->route('roomeds.index')->with('error', 'Room ' . $roomed->room_number . ' is not available for reservation.');
        }

        return view('reservations.create', compact('roomed'));
    }

    public function store(Request $request, Roomed $roomed)
    {
        $isOccupied = Room::where('room_number', $roomed->room_number)->where('is_occupied', true)->exists();
        if ($roomed->is_reserved || $isOccupied) {
            return redirect()->route('roomeds.index')->with('error', 'Room ' . $roomed->room_number . ' is not available for reservation.');
        }
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:reservations,email',
            'address' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'status' => 'required|in:reserved,pending',
        ]);

        $validated['roomed_id'] = $roomed->id;

        Reservation::create($validated);
        $roomed->update(['is_reserved' => true]);

        return redirect()->route('roomeds.index')->with('success', 'Reservation submitted for Room ' . $roomed->room_number . '.');
    }

    public function edit(Reservation $reservation)
    {
        $roomed = $reservation->roomed;
        return view('reservations.edit', compact('reservation', 'roomed'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:reservations,email,' . $reservation->id,
            'address' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'status' => 'required|in:reserved,pending',
        ]);

        $reservation->update($validated);

        return redirect()->route('roomeds.index')->with('success', 'Reservation updated successfully.');
    }

    public function destroy(Reservation $reservation)
    {
        $roomed = $reservation->roomed;
        if ($roomed) {
            $roomed->update(['is_reserved' => false]);
        }

        $reservation->delete();

        return redirect()->route('roomeds.index')->with('success', 'Reservation cancelled.');
    }

    public function convertToTenant(Reservation $reservation)
    {
        $roomed = $reservation->roomed;
        if (!$roomed) {
            return redirect()->route('roomeds.index')->with('error', 'Associated room not found.');
        }

        $room = Room::firstOrCreate(
            ['room_number' => $roomed->room_number],
            ['is_occupied' => false, 'has_pending_bills' => false]
        );

        if ($room->is_occupied) {
            return redirect()->route('roomeds.index')->with('error', 'Room ' . $room->room_number . ' is already occupied.');
        }

        Tenant::create([
            'first_name' => $reservation->first_name,
            'last_name' => $reservation->last_name,
            'email' => $reservation->email,
            'address' => $reservation->address,
            'phone_number' => $reservation->phone_number,
            'status' => 'active',
            'tenant_status' => 'in_dormitory',
            'room_id' => $room->id,
        ]);

        $room->update(['is_occupied' => true]);
        $roomed->update(['is_reserved' => false]);
        $reservation->delete();

        return redirect()->route('rooms.index')->with('success', 'Reservation converted to Tenant in Room ' . $room->room_number . '.');
    }
}
