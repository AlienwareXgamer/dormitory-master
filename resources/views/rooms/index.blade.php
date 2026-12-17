@extends('layouts.app')

@section('title', 'Rooms')

@section('content')
<div class="max-w-screen-xl mx-auto px-4 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Rooms</h1>
            <p class="text-sm text-gray-500">Click an occupied room to manage its tenant, or an available room to assign a tenant.</p>
        </div>

        <form method="POST" action="{{ route('rooms.store') }}" class="flex items-center gap-2">
            @csrf
            <input type="number" name="room_number" min="1" required placeholder="Room #"
                class="w-32 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 outline-none">
            <button type="submit"
                class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-lg transition-colors">
                Add Room
            </button>
        </form>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @forelse ($rooms as $room)
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-lg font-bold text-gray-800">Room {{ $room->room_number }}</span>
                        @if ($room->is_occupied)
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-red-100 text-red-700">Occupied</span>
                        @else
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-700">Available</span>
                        @endif
                    </div>

                    @if ($room->is_occupied && $room->tenant)
                        <p class="text-sm text-gray-600 mb-4">
                            Tenant: <span class="font-medium text-gray-800">{{ $room->tenant->first_name }} {{ $room->tenant->last_name }}</span>
                        </p>
                    @else
                        <p class="text-sm text-gray-400 mb-4">No tenant assigned</p>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    @if ($room->is_occupied && $room->tenant)
                        <a href="{{ route('tenants.edit', $room->tenant) }}"
                            class="flex-1 text-center py-2 px-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">
                            Edit Tenant
                        </a>
                        <a href="{{ route('tenants.view', $room->tenant) }}"
                            class="py-2 px-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg transition-colors">
                            View
                        </a>
                    @else
                        <a href="{{ route('tenants.create', $room) }}"
                            class="flex-1 text-center py-2 px-3 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-lg transition-colors">
                            Assign Tenant
                        </a>
                        <form method="POST" action="{{ route('rooms.destroy', $room) }}" onsubmit="return confirm('Delete Room {{ $room->room_number }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="py-2 px-3 bg-red-50 hover:bg-red-100 text-red-600 text-sm font-semibold rounded-lg transition-colors">
                                Delete
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p class="col-span-full text-center text-gray-500 py-8">No rooms found. Add a room above.</p>
        @endforelse
    </div>
</div>
@endsection
