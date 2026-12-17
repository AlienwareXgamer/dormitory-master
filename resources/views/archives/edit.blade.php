@extends('layouts.app')

@section('title', 'Edit Archive Record')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8 space-y-6">
    <h1 class="text-2xl font-bold text-gray-800">Edit Archive Record (Room {{ $aroom->room_number ?? 'N/A' }})</h1>

    @if ($errors->any())
        <div class="rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('archives.update', $archive) }}" class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                <input id="first_name" type="text" name="first_name" value="{{ old('first_name', $archive->first_name) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>
            <div>
                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                <input id="last_name" type="text" name="last_name" value="{{ old('last_name', $archive->last_name) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $archive->email) }}" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
        </div>

        <div>
            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
            <input id="address" type="text" name="address" value="{{ old('address', $archive->address) }}" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
        </div>

        <div>
            <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
            <input id="phone_number" type="text" name="phone_number" value="{{ old('phone_number', $archive->phone_number) }}" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <input id="status" type="text" name="status" value="{{ old('status', $archive->status) }}" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('arooms.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
            <button type="submit" class="px-5 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-lg">
                Update Archive
            </button>
        </div>
    </form>

    <form method="POST" action="{{ route('archives.destroy', $archive) }}"
        onsubmit="return confirm('Permanently delete this archive record?')"
        class="bg-white border border-red-200 rounded-xl shadow-sm p-6 flex items-center justify-between">
        @csrf
        @method('DELETE')
        <div>
            <h2 class="text-sm font-bold text-red-700">Delete Archive Record</h2>
            <p class="text-xs text-gray-500">Permanently removes this record and marks Room {{ $aroom->room_number ?? 'N/A' }} as empty.</p>
        </div>
        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg">
            Delete
        </button>
    </form>
</div>
@endsection
