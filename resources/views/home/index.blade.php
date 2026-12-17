@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-display text-3xl font-bold text-slate-900">Admin Dashboard</h1>
            <p class="text-sm text-slate-500 mt-1">Overview of dormitory occupancy, billing, and pending actions</p>
        </div>
        <a href="{{ route('rooms.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm self-start">
            Manage Rooms
        </a>
    </div>

    {{-- KPI Summary Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Room Occupancy</p>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="font-display text-3xl font-bold text-slate-900">{{ $occupiedRooms }} / {{ $totalRooms }}</span>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700">{{ $availableRooms }} available</span>
            </div>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pending Bills</p>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="font-display text-3xl font-bold text-slate-900">{{ $pendingBillsCount }}</span>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-700">Unpaid</span>
            </div>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pending Approvals</p>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="font-display text-3xl font-bold text-slate-900">{{ $pendingContractsCount + $pendingLeavesCount }}</span>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-cyan-100 text-cyan-700">Contracts &amp; Leaves</span>
            </div>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Open Service Requests</p>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="font-display text-3xl font-bold text-slate-900">{{ $inProgressRequestsCount }}</span>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-700">In Progress</span>
            </div>
        </div>
    </div>

    {{-- Module Cards --}}
    <div>
        <h2 class="font-display text-lg font-bold text-slate-800 mb-4">Management Modules</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <a href="{{ route('pending_bills.index') }}"
                class="group bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-cyan-300 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <span class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                        </svg>
                    </span>
                    @if ($pendingBillsCount > 0)
                        <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-amber-100 text-amber-700">{{ $pendingBillsCount }}</span>
                    @endif
                </div>
                <h3 class="font-display font-bold text-slate-900 group-hover:text-cyan-700 transition-colors">Pending Bills</h3>
                <p class="text-xs text-slate-500 mt-1">Track unpaid utilities and rent balances</p>
            </a>

            <a href="{{ route('payments.index') }}"
                class="group bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-cyan-300 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <span class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </span>
                </div>
                <h3 class="font-display font-bold text-slate-900 group-hover:text-cyan-700 transition-colors">Payment Activity</h3>
                <p class="text-xs text-slate-500 mt-1">Record and review tenant payments</p>
            </a>

            <a href="{{ route('service_requests.index') }}"
                class="group bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-cyan-300 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <span class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>
                    @if ($inProgressRequestsCount > 0)
                        <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-blue-100 text-blue-700">{{ $inProgressRequestsCount }}</span>
                    @endif
                </div>
                <h3 class="font-display font-bold text-slate-900 group-hover:text-cyan-700 transition-colors">Service Requests</h3>
                <p class="text-xs text-slate-500 mt-1">Manage maintenance &amp; progress reports</p>
            </a>

            <a href="{{ route('pending-contracts.index') }}"
                class="group bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-cyan-300 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <span class="w-11 h-11 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </span>
                    @if ($pendingContractsCount > 0)
                        <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-cyan-100 text-cyan-700">{{ $pendingContractsCount }}</span>
                    @endif
                </div>
                <h3 class="font-display font-bold text-slate-900 group-hover:text-cyan-700 transition-colors">Pending Contracts</h3>
                <p class="text-xs text-slate-500 mt-1">Review &amp; approve tenant contracts</p>
            </a>

            <a href="{{ route('rooms.index') }}"
                class="group bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-cyan-300 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <span class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </span>
                </div>
                <h3 class="font-display font-bold text-slate-900 group-hover:text-cyan-700 transition-colors">Rooms &amp; Tenants</h3>
                <p class="text-xs text-slate-500 mt-1">Assign, edit, or remove room tenants</p>
            </a>

            <a href="{{ route('admin.leave_contracts.index') }}"
                class="group bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-cyan-300 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <span class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </span>
                    @if ($pendingLeavesCount > 0)
                        <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-rose-100 text-rose-700">{{ $pendingLeavesCount }}</span>
                    @endif
                </div>
                <h3 class="font-display font-bold text-slate-900 group-hover:text-cyan-700 transition-colors">Leave Requests</h3>
                <p class="text-xs text-slate-500 mt-1">Approve or decline move-out notices</p>
            </a>

            <a href="{{ route('statuses.index') }}"
                class="group bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-cyan-300 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <span class="w-11 h-11 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </span>
                </div>
                <h3 class="font-display font-bold text-slate-900 group-hover:text-cyan-700 transition-colors">Tenant Log Status</h3>
                <p class="text-xs text-slate-500 mt-1">Monitor in/out dormitory presence</p>
            </a>

            <a href="{{ route('arooms.index') }}"
                class="group bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-cyan-300 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <span class="w-11 h-11 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                        </svg>
                    </span>
                </div>
                <h3 class="font-display font-bold text-slate-900 group-hover:text-cyan-700 transition-colors">Archived</h3>
                <p class="text-xs text-slate-500 mt-1">Browse past tenant records by room</p>
            </a>

            <a href="{{ route('billing.index') }}"
                class="group bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-cyan-300 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <span class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </span>
                </div>
                <h3 class="font-display font-bold text-slate-900 group-hover:text-cyan-700 transition-colors">Billing &amp; Ledger</h3>
                <p class="text-xs text-slate-500 mt-1">Monthly invoices &amp; QR Ph / GCash proofs</p>
            </a>

            <a href="{{ route('announcements.index') }}"
                class="group bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-cyan-300 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <span class="w-11 h-11 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                    </span>
                </div>
                <h3 class="font-display font-bold text-slate-900 group-hover:text-cyan-700 transition-colors">Announcements</h3>
                <p class="text-xs text-slate-500 mt-1">Publish notices to residents</p>
            </a>

            <a href="{{ route('inventory.index') }}"
                class="group bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-cyan-300 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <span class="w-11 h-11 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </span>
                </div>
                <h3 class="font-display font-bold text-slate-900 group-hover:text-cyan-700 transition-colors">Room Inventory</h3>
                <p class="text-xs text-slate-500 mt-1">Track room assets &amp; conditions</p>
            </a>

            <a href="{{ route('visitors.index') }}"
                class="group bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-cyan-300 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <span class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </span>
                </div>
                <h3 class="font-display font-bold text-slate-900 group-hover:text-cyan-700 transition-colors">Visitor Log</h3>
                <p class="text-xs text-slate-500 mt-1">Check-in &amp; check-out visitors</p>
            </a>

            @if ((auth('admin')->user()->role ?? 'admin') === 'admin')
                <a href="{{ route('audit_logs.index') }}"
                    class="group bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-cyan-300 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </span>
                    </div>
                    <h3 class="font-display font-bold text-slate-900 group-hover:text-cyan-700 transition-colors">Audit Logs</h3>
                    <p class="text-xs text-slate-500 mt-1">RA 10173 security &amp; activity logs</p>
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
