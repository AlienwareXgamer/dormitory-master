<?php

namespace App\Http\Controllers;

use App\Models\InventoryAsset;
use App\Models\Room;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    public function index()
    {
        $assets = InventoryAsset::with('room')->latest()->get();
        $rooms = Room::orderBy('room_number')->get();
        return view('inventory.index', compact('assets', 'rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'item_name' => 'required|string|max:255',
            'condition' => 'required|in:GOOD,FAIR,DAMAGED,MISSING',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        $asset = InventoryAsset::create($validated);
        $admin = Auth::guard('admin')->user();
        AuditService::logOperational('inventory_added', $admin->role ?? 'admin', $admin->id ?? null, 'InventoryAsset', $asset->id);

        return redirect()->route('inventory.index')->with('success', 'Inventory asset added.');
    }

    public function destroy(InventoryAsset $asset)
    {
        $asset->delete();
        return redirect()->route('inventory.index')->with('success', 'Inventory asset removed.');
    }
}
