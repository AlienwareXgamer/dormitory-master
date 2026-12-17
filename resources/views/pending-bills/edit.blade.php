@extends('layouts.app')

@section('title', 'Edit Pending Bill')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Pending Bill</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('pending_bills.update', $pendingBill) }}" class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="room_id" class="block text-sm font-medium text-gray-700 mb-1">Room</label>
            <select id="room_id" name="room_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" {{ old('room_id', $pendingBill->room_id) == $room->id ? 'selected' : '' }}>
                        Room {{ $room->room_number }} {{ $room->tenant ? '(' . $room->tenant->first_name . ' ' . $room->tenant->last_name . ')' : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="tenant_name" class="block text-sm font-medium text-gray-700 mb-1">Tenant Name (Optional)</label>
            <input id="tenant_name" type="text" name="tenant_name" value="{{ old('tenant_name', $pendingBill->tenant_name) }}"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="electricity" class="block text-sm font-medium text-gray-700 mb-1">Electricity</label>
                <input id="electricity" type="number" step="0.01" min="0" name="electricity" value="{{ old('electricity', $pendingBill->electricity) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <div>
                <label for="water" class="block text-sm font-medium text-gray-700 mb-1">Water</label>
                <input id="water" type="number" step="0.01" min="0" name="water" value="{{ old('water', $pendingBill->water) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <div>
                <label for="rent" class="block text-sm font-medium text-gray-700 mb-1">Rent</label>
                <input id="rent" type="number" step="0.01" min="0" name="rent" value="{{ old('rent', $pendingBill->rent) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                <input id="due_date" type="date" name="due_date" value="{{ old('due_date', $pendingBill->due_date) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    <option value="pending" {{ old('status', $pendingBill->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ old('status', $pendingBill->status) === 'paid' ? 'selected' : '' }}>Paid</option>
                </select>
            </div>
        </div>

        <div>
            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
            <textarea id="notes" name="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg">{{ old('notes', $pendingBill->notes) }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('pending_bills.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:underline">Cancel</a>
            <button type="submit" class="px-5 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-lg">
                Update Bill
            </button>
        </div>
    </form>
</div>
@endsection
