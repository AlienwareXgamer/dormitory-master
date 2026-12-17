@extends('layouts.app')

@section('title', 'Edit Tenant')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8 space-y-6">
    <h1 class="text-2xl font-bold text-gray-800">Edit Tenant (Room {{ $room->room_number ?? 'N/A' }})</h1>

    @if ($errors->any())
        <div class="rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('tenants.update', $tenant) }}" class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                <input id="first_name" type="text" name="first_name" value="{{ old('first_name', $tenant->first_name) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>
            <div>
                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                <input id="last_name" type="text" name="last_name" value="{{ old('last_name', $tenant->last_name) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $tenant->email) }}" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
        </div>

        <div>
            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
            <input id="address" type="text" name="address" value="{{ old('address', $tenant->address) }}" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
        </div>

        <div>
            <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
            <input id="phone_number" type="text" name="phone_number" value="{{ old('phone_number', $tenant->phone_number) }}" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Account Status</label>
                <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <option value="active" {{ old('status', $tenant->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $tenant->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div>
                <label for="tenant_status" class="block text-sm font-medium text-gray-700 mb-1">Dormitory Presence</label>
                <select id="tenant_status" name="tenant_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <option value="in_dormitory" {{ old('tenant_status', $tenant->tenant_status) === 'in_dormitory' ? 'selected' : '' }}>In Dormitory</option>
                    <option value="out_dormitory" {{ old('tenant_status', $tenant->tenant_status) === 'out_dormitory' ? 'selected' : '' }}>Out of Dormitory</option>
                </select>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('rooms.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
            <button type="submit" class="px-5 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-lg">
                Update Tenant
            </button>
        </div>
    </form>

    <form method="POST" action="{{ route('tenants.destroy', $tenant) }}"
        onsubmit="return confirm('Remove and archive this tenant?')"
        class="bg-white border border-red-200 rounded-xl shadow-sm p-6 flex items-center justify-between">
        @csrf
        @method('DELETE')
        <div>
            <h2 class="text-sm font-bold text-red-700">Archive & Remove Tenant</h2>
            <p class="text-xs text-gray-500">Moves tenant record to Archives and frees Room {{ $room->room_number ?? 'N/A' }}.</p>
        </div>
        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg">
            Remove Tenant
        </button>
    </form>
</div>
@endsection
