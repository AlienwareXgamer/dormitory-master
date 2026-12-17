<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\Aroom;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\TenantStatus;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function create(Room $room)
    {
        return view('tenants.create', compact('room'));
    }

    public function store(Request $request, Room $room)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:tenants,email',
            'address' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'status' => 'required|in:active,inactive',
            'tenant_status' => 'required|in:in_dormitory,out_dormitory',
        ]);

        $validated['room_id'] = $room->id;

        Tenant::create($validated);
        $room->update(['is_occupied' => true]);

        return redirect()->route('rooms.index')->with('success', 'Tenant assigned to Room ' . $room->room_number . '.');
    }

    public function edit(Tenant $tenant)
    {
        $room = $tenant->room;
        return view('tenants.edit', compact('tenant', 'room'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:tenants,email,' . $tenant->id,
            'address' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'status' => 'required|in:active,inactive',
            'tenant_status' => 'required|in:in_dormitory,out_dormitory',
        ]);

        $tenant->update($validated);

        return redirect()->route('rooms.index')->with('success', 'Tenant updated successfully.');
    }

    public function updateStatus(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'tenant_status' => 'required|in:in_dormitory,out_dormitory',
        ]);

        $tenant->update(['tenant_status' => $validated['tenant_status']]);

        TenantStatus::create([
            'tenant_id' => $tenant->id,
            'status' => $validated['tenant_status'],
        ]);

        return redirect()->route('statuses.index')->with('success', 'Tenant status updated.');
    }

    public function destroy(Tenant $tenant)
    {
        $room = $tenant->room;

        if ($room) {
            $aroom = Aroom::firstOrCreate(
                ['room_number' => $room->room_number],
                ['is_archived' => false]
            );

            Archive::create([
                'first_name' => $tenant->first_name,
                'last_name' => $tenant->last_name,
                'email' => $tenant->email,
                'address' => $tenant->address,
                'phone_number' => $tenant->phone_number,
                'status' => 'archived',
                'aroom_id' => $aroom->id,
            ]);

            $aroom->update(['is_archived' => true]);
            $room->update(['is_occupied' => false]);
        }

        $tenant->delete();

        return redirect()->route('rooms.index')->with('success', 'Tenant archived and removed from room.');
    }

    public function view(Tenant $tenant)
    {
        $room = $tenant->room;
        return view('tenants.view', compact('tenant', 'room'));
    }
}
