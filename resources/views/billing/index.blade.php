@extends('layouts.app')

@section('title', 'Billing & Payment Proofs')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-slate-900">Billing &amp; Ledger</h1>
            <p class="text-sm text-slate-500">Generate monthly invoices, approve QR Ph / GCash proofs, and export reports</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('billing.export') }}" class="px-4 py-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-xl">
                Export CSV
            </a>
            <form method="POST" action="{{ route('billing.generate') }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-xl shadow-sm">
                    Generate Monthly Invoices
                </button>
            </form>
        </div>
    </div>

    {{-- Create Leticia Dormitory Statement of Account --}}
    <form method="POST" action="{{ route('billing.store') }}" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
        @csrf
        <h2 class="font-display text-lg font-bold text-slate-800">Create Statement of Account (Sub-Meter Billing)</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-4 text-sm">
            <div>
                <label class="block font-medium text-slate-700 mb-1">Tenant</label>
                <select name="tenant_id" required class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                    @foreach ($tenants as $t)
                        <option value="{{ $t->id }}">{{ $t->last_name }}, {{ $t->first_name }} (Room {{ $t->room->room_number ?? 'N/A' }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Billing Period</label>
                <input type="month" name="billing_period" value="{{ date('Y-m') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Due Date</label>
                <input type="date" name="due_date" value="{{ date('Y-m-t') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Monthly Rental (₱)</label>
                <input type="number" step="0.01" name="base_rent_php" value="7500" required class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Elec. Prev Rdg</label>
                <input type="number" name="elec_prev_reading" value="4524" required class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Elec. Curr Rdg</label>
                <input type="number" name="elec_curr_reading" value="4605" required class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Elec. Rate (₱)</label>
                <input type="number" step="0.01" name="elec_rate_php" value="16.00" required class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Drinking Water (₱)</label>
                <input type="number" step="0.01" name="drinking_water_php" value="100.00" required class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Water Prev Rdg</label>
                <input type="number" name="water_prev_reading" value="84" required class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Water Curr Rdg</label>
                <input type="number" name="water_curr_reading" value="85" required class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Water Rate (₱/cu.)</label>
                <input type="number" step="0.01" name="water_rate_php" value="95.00" required class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Maintenance Fee (₱)</label>
                <input type="number" step="0.01" name="maintenance_fee_php" value="50.00" required class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="internet_exempted" value="1" checked class="rounded border-slate-300 text-emerald-700">
                <span>Internet Exempted (own internet connection)</span>
            </label>
            <button type="submit" class="px-5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-xl shadow-sm">
                Create Statement of Account
            </button>
        </div>
    </form>

    {{-- Pending Payment Proofs Queue --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-x-auto">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="font-display text-lg font-bold text-slate-800">Pending Payment Proofs ({{ $pendingProofs->count() }})</h2>
        </div>
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Invoice #</th>
                    <th class="px-4 py-3 text-left">Tenant</th>
                    <th class="px-4 py-3 text-left">Method</th>
                    <th class="px-4 py-3 text-left">Reference #</th>
                    <th class="px-4 py-3 text-right">Amount</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pendingProofs as $proof)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $proof->invoice->invoice_number ?? 'N/A' }}</td>
                        <td class="px-4 py-3">{{ $proof->tenant->first_name ?? '' }} {{ $proof->tenant->last_name ?? '' }}</td>
                        <td class="px-4 py-3">{{ $proof->payment_method }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $proof->reference_number ?? '—' }}</td>
                        <td class="px-4 py-3 text-right font-semibold">₱{{ number_format($proof->amount_centavos / 100, 2) }}</td>
                        <td class="px-4 py-3 text-center space-x-2">
                            <form method="POST" action="{{ route('billing.proof.approve', $proof) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('billing.proof.reject', $proof) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-lg">Reject</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-slate-500">No pending payment proofs.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Invoices Table --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-x-auto">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="font-display text-lg font-bold text-slate-800">All Invoices</h2>
        </div>
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Invoice #</th>
                    <th class="px-4 py-3 text-left">Tenant</th>
                    <th class="px-4 py-3 text-left">Room</th>
                    <th class="px-4 py-3 text-left">Period</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3 text-right">Paid</th>
                    <th class="px-4 py-3 text-left">Due Date</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-center">SOA</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($invoices as $inv)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $inv->invoice_number }}</td>
                        <td class="px-4 py-3">{{ $inv->tenant->first_name ?? '' }} {{ $inv->tenant->last_name ?? '' }}</td>
                        <td class="px-4 py-3">Room {{ $inv->room->room_number ?? 'N/A' }}</td>
                        <td class="px-4 py-3">{{ $inv->billing_period }}</td>
                        <td class="px-4 py-3 text-right font-semibold">₱{{ number_format($inv->total_centavos / 100, 2) }}</td>
                        <td class="px-4 py-3 text-right text-emerald-700 font-semibold">₱{{ number_format($inv->paid_centavos / 100, 2) }}</td>
                        <td class="px-4 py-3">{{ $inv->due_date }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $inv->status === 'PAID' ? 'bg-emerald-100 text-emerald-700' : ($inv->status === 'OVERDUE' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $inv->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('billing.soa', $inv) }}" target="_blank" class="text-cyan-600 hover:underline font-semibold text-xs">View SOA</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-6 text-center text-slate-500">No invoices generated yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
