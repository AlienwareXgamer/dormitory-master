@extends('layouts.app')

@section('title', 'Room Reservations')

@section('content')
<div class="max-w-screen-xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Room Reservations</h1>
        <p class="text-sm text-gray-500">Select an available room to apply for a reservation</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @forelse ($roomeds as $roomed)
            @php $isOccupied = in_array($roomed->room_number, $occupiedRoomNumbers ?? []); @endphp
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-lg font-bold text-gray-800">Room {{ $roomed->room_number }}</span>
                        @if ($isOccupied)
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-rose-100 text-rose-700">Occupied</span>
                        @elseif ($roomed->is_reserved)
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">Reserved</span>
                        @else
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-700">Available</span>
                        @endif
                    </div>

                    @if ($isOccupied)
                        <p class="text-sm text-gray-400 mb-4">Currently occupied</p>
                    @elseif ($roomed->is_reserved && $roomed->reservation)
                        @auth('admin')
                            <p class="text-sm text-gray-600 mb-4">
                                Reserved by: <span class="font-medium text-gray-800">{{ $roomed->reservation->first_name }} {{ $roomed->reservation->last_name }}</span>
                            </p>
                        @else
                            <p class="text-sm text-gray-400 mb-4">Currently reserved</p>
                        @endauth
                    @else
                        <p class="text-sm text-gray-400 mb-4">Open for reservation</p>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    @if ($isOccupied)
                        <span class="w-full text-center py-2 px-3 bg-gray-100 text-gray-500 text-sm font-semibold rounded-lg">
                            Unavailable
                        </span>
                    @elseif ($roomed->is_reserved && $roomed->reservation)
                        @auth('admin')
                            <a href="{{ route('reservations.edit', $roomed->reservation) }}"
                                class="flex-1 text-center py-2 px-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('reservations.convert', $roomed->reservation) }}">
                                @csrf
                                <button type="submit" class="py-2 px-3 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-lg">
                                    To Tenant
                                </button>
                            </form>
                        @else
                            <span class="w-full text-center py-2 px-3 bg-gray-100 text-gray-500 text-sm font-semibold rounded-lg">
                                Unavailable
                            </span>
                        @endauth
                    @else
                        <a href="{{ route('reservations.create', $roomed) }}"
                            class="w-full text-center py-2 px-3 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-lg transition-colors">
                            Reserve Room
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <p class="col-span-full text-center text-gray-500 py-8">No rooms available for reservation.</p>
        @endforelse
    </div>
</div>
@endsection
