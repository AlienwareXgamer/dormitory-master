@extends('layouts.app')

@section('title', 'Archived Rooms & Tenants')

@section('content')
<div class="max-w-screen-xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Archived Rooms & Past Tenants</h1>
        <p class="text-sm text-gray-500">View or manage archived tenant records by room</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @forelse ($arooms as $aroom)
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-lg font-bold text-gray-800">Room {{ $aroom->room_number }}</span>
                        @if ($aroom->is_archived)
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-gray-200 text-gray-700">Archived</span>
                        @else
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-700">Empty</span>
                        @endif
                    </div>

                    @if ($aroom->is_archived && $aroom->archive)
                        <p class="text-sm text-gray-600 mb-4">
                            Past Tenant: <span class="font-medium text-gray-800">{{ $aroom->archive->first_name }} {{ $aroom->archive->last_name }}</span>
                        </p>
                    @else
                        <p class="text-sm text-gray-400 mb-4">No archived tenant</p>
                    @endif
                </div>

                <div>
                    @if ($aroom->is_archived && $aroom->archive)
                        <a href="{{ route('archives.edit', $aroom->archive) }}"
                            class="block w-full text-center py-2 px-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg">
                            Edit Archive
                        </a>
                    @else
                        <a href="{{ route('archives.create', $aroom) }}"
                            class="block w-full text-center py-2 px-3 bg-gray-700 hover:bg-gray-800 text-white text-sm font-semibold rounded-lg">
                            Add Archive
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <p class="col-span-full text-center text-gray-500 py-8">No archive rooms found.</p>
        @endforelse
    </div>
</div>
@endsection
