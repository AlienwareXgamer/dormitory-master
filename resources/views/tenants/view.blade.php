@extends('layouts.app')

@section('title', 'View Tenant')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-gray-100 pb-4">
            <h1 class="text-2xl font-bold text-gray-800">{{ $tenant->first_name }} {{ $tenant->last_name }}</h1>
            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-cyan-100 text-cyan-800">
                Room {{ $room->room_number ?? 'N/A' }}
            </span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-gray-500">Email</dt>
                <dd class="font-medium text-gray-900">{{ $tenant->email }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Phone Number</dt>
                <dd class="font-medium text-gray-900">{{ $tenant->phone_number }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-gray-500">Address</dt>
                <dd class="font-medium text-gray-900">{{ $tenant->address }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Account Status</dt>
                <dd class="font-medium text-gray-900 capitalize">{{ $tenant->status }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Dormitory Presence</dt>
                <dd class="font-medium text-gray-900">{{ $tenant->tenant_status === 'in_dormitory' ? 'In Dormitory' : 'Out of Dormitory' }}</dd>
            </div>
        </dl>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
            <a href="{{ route('statuses.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:underline">Back to Statuses</a>
            <a href="{{ route('tenants.edit', $tenant) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg">
                Edit Tenant
            </a>
        </div>
    </div>
</div>
@endsection
