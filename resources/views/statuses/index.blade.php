@extends('layouts.app')

@section('title', 'Tenant Log Status')

@section('content')
<div class="max-w-screen-xl mx-auto px-4 py-8 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tenant Log Status</h1>
            <p class="text-sm text-gray-500">Track whether occupied tenants are currently in or out of the dormitory</p>
        </div>
        <a href="{{ route('log-statuses.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg">
            Manage Log Categories
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($rooms->where('is_occupied', true) as $room)
            @if ($room->tenant)
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-gray-800">Room {{ $room->room_number }}</h2>
                            <p class="text-sm text-gray-600">{{ $room->tenant->first_name }} {{ $room->tenant->last_name }}</p>
                        </div>
                        @if ($room->tenant->tenant_status === 'in_dormitory')
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">In Dormitory</span>
                        @else
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">Out of Dormitory</span>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('tenants.updateStatus', $room->tenant) }}" class="flex items-center gap-2">
                        @csrf
                        @method('PUT')
                        <select name="tenant_status" class="flex-1 px-3 py-1.5 border border-gray-300 rounded-lg text-sm">
                            <option value="in_dormitory" {{ $room->tenant->tenant_status === 'in_dormitory' ? 'selected' : '' }}>In Dormitory</option>
                            <option value="out_dormitory" {{ $room->tenant->tenant_status === 'out_dormitory' ? 'selected' : '' }}>Out of Dormitory</option>
                        </select>
                        <button type="submit" class="px-3 py-1.5 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-lg">
                            Update
                        </button>
                    </form>

                    <div class="text-right">
                        <a href="{{ route('tenants.view', $room->tenant) }}" class="text-xs text-blue-600 hover:underline">View Details</a>
                    </div>
                </div>
            @endif
        @empty
            <p class="col-span-full text-center text-gray-500 py-8">No occupied rooms found.</p>
        @endforelse
    </div>
</div>
@endsection
