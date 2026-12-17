<?php

namespace App\Http\Controllers;

use App\Models\PendingBill;
use App\Models\Room;
use Illuminate\Http\Request;

class PendingBillsController extends Controller
{
    public function index()
    {
        $pendingBills = PendingBill::with('room')->latest()->get();
        return view('pending-bills.index', compact('pendingBills'));
    }

    public function create()
    {
        $rooms = Room::with('tenant')->orderBy('room_number')->get();
        return view('pending-bills.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'tenant_name' => 'nullable|string|max:255',
            'electricity' => 'required|numeric|min:0',
            'water' => 'required|numeric|min:0',
            'rent' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,paid',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['total_amount'] = $validated['electricity'] + $validated['water'] + $validated['rent'];

        $bill = PendingBill::create($validated);
        $this->syncRoomPendingFlag($bill->room_id);

        return redirect()->route('pending_bills.index')->with('success', 'Pending bill created successfully.');
    }

    public function edit(PendingBill $pendingBill)
    {
        $rooms = Room::with('tenant')->orderBy('room_number')->get();
        return view('pending-bills.edit', compact('pendingBill', 'rooms'));
    }

    public function update(Request $request, PendingBill $pendingBill)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'tenant_name' => 'nullable|string|max:255',
            'electricity' => 'required|numeric|min:0',
            'water' => 'required|numeric|min:0',
            'rent' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,paid',
            'notes' => 'nullable|string|max:1000',
        ]);

        $oldRoomId = $pendingBill->room_id;
        $validated['total_amount'] = $validated['electricity'] + $validated['water'] + $validated['rent'];

        $pendingBill->update($validated);
        $this->syncRoomPendingFlag($oldRoomId);
        $this->syncRoomPendingFlag($pendingBill->room_id);

        return redirect()->route('pending_bills.index')->with('success', 'Pending bill updated successfully.');
    }

    public function destroy(PendingBill $pendingBill)
    {
        $roomId = $pendingBill->room_id;
        $pendingBill->delete();
        $this->syncRoomPendingFlag($roomId);

        return redirect()->route('pending_bills.index')->with('success', 'Pending bill deleted successfully.');
    }

    private function syncRoomPendingFlag($roomId)
    {
        $room = Room::find($roomId);
        if ($room) {
            $hasPending = PendingBill::where('room_id', $roomId)->where('status', 'pending')->exists();
            $room->update(['has_pending_bills' => $hasPending]);
        }
    }
}
