@extends('layouts.app')

@section('title', 'Visitor Log')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8 space-y-8">
    <h1 class="font-display text-2xl font-bold text-slate-900">Visitor Sign-In Log</h1>

    <form method="POST" action="{{ route('visitors.store') }}" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Visitor Name</label>
            <input type="text" name="visitor_name" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Visiting Tenant</label>
            <select name="tenant_id" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                <option value="">General</option>
                @foreach ($tenants as $tenant)
                    <option value="{{ $tenant->id }}">{{ $tenant->first_name }} {{ $tenant->last_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Purpose</label>
            <input type="text" name="purpose" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
        </div>
        <button type="submit" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-xl">Check In</button>
    </form>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Visitor</th>
                    <th class="px-4 py-3 text-left">Tenant</th>
                    <th class="px-4 py-3 text-left">Purpose</th>
                    <th class="px-4 py-3 text-left">Time In</th>
                    <th class="px-4 py-3 text-left">Time Out</th>
                    <th class="px-4 py-3 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($visitors as $v)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $v->visitor_name }}</td>
                        <td class="px-4 py-3">{{ $v->tenant ? $v->tenant->first_name . ' ' . $v->tenant->last_name : 'General' }}</td>
                        <td class="px-4 py-3">{{ $v->purpose }}</td>
                        <td class="px-4 py-3">{{ $v->time_in }}</td>
                        <td class="px-4 py-3">{{ $v->time_out ?? 'Active' }}</td>
                        <td class="px-4 py-3 text-center">
                            @if (!$v->time_out)
                                <form method="POST" action="{{ route('visitors.checkout', $v) }}">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 bg-slate-900 text-white text-xs font-semibold rounded-lg">Check Out</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-slate-500">No visitor logs yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
