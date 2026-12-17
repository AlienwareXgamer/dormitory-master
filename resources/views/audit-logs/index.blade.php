@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 space-y-8">
    <div>
        <h1 class="font-display text-2xl font-bold text-slate-900">RA 10173 Split Audit Logs</h1>
        <p class="text-sm text-slate-500">Security Audit Logs (12-month retention) &amp; Operational Activity Logs (90-day retention)</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-x-auto">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="font-display text-lg font-bold text-slate-800">Security Audit Logs</h2>
        </div>
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Event</th>
                    <th class="px-4 py-3 text-left">Actor</th>
                    <th class="px-4 py-3 text-left">IP Address</th>
                    <th class="px-4 py-3 text-left">Timestamp</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($securityLogs as $log)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $log->event }}</td>
                        <td class="px-4 py-3">{{ $log->actor_type ?? 'system' }} #{{ $log->actor_id ?? '0' }}</td>
                        <td class="px-4 py-3">{{ $log->ip_address }}</td>
                        <td class="px-4 py-3">{{ $log->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
