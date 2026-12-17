@extends('layouts.app')

@section('title', 'Room Inventory')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8 space-y-8">
    <h1 class="font-display text-2xl font-bold text-slate-900">Room Inventory &amp; Assets</h1>

    <form method="POST" action="{{ route('inventory.store') }}" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm grid grid-cols-1 sm:grid-cols-5 gap-4 items-end">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Room</label>
            <select name="room_id" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}">Room {{ $room->room_number }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Item Name</label>
            <input type="text" name="item_name" required placeholder="e.g., AC Remote" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Condition</label>
            <select name="condition" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                <option value="GOOD">Good</option>
                <option value="FAIR">Fair</option>
                <option value="DAMAGED">Damaged</option>
                <option value="MISSING">Missing</option>
            </select>
        </div>
        <input type="hidden" name="quantity" value="1">
        <button type="submit" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-xl">Add Asset</button>
    </form>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Room</th>
                    <th class="px-4 py-3 text-left">Item</th>
                    <th class="px-4 py-3 text-center">Qty</th>
                    <th class="px-4 py-3 text-center">Condition</th>
                    <th class="px-4 py-3 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($assets as $asset)
                    <tr>
                        <td class="px-4 py-3 font-semibold">Room {{ $asset->room->room_number ?? 'N/A' }}</td>
                        <td class="px-4 py-3">{{ $asset->item_name }}</td>
                        <td class="px-4 py-3 text-center">{{ $asset->quantity }}</td>
                        <td class="px-4 py-3 text-center">{{ $asset->condition }}</td>
                        <td class="px-4 py-3 text-center">
                            <form method="POST" action="{{ route('inventory.destroy', $asset) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline text-xs font-semibold">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
