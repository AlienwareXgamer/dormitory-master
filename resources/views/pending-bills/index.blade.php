@extends('layouts.app')

@section('title', 'Pending Bills')

@section('content')
<div class="max-w-screen-xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Pending Bills</h1>
            <p class="text-sm text-gray-500">Track unpaid utility and rent balances per room</p>
        </div>
        <a href="{{ route('pending_bills.create') }}"
            class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-lg transition-colors">
            + Add Pending Bill
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Room</th>
                    <th class="px-4 py-3 text-left">Tenant</th>
                    <th class="px-4 py-3 text-right">Electricity</th>
                    <th class="px-4 py-3 text-right">Water</th>
                    <th class="px-4 py-3 text-right">Rent</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3 text-left">Due Date</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($pendingBills as $bill)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold">Room {{ $bill->room->room_number ?? 'N/A' }}</td>
                        <td class="px-4 py-3">{{ $bill->tenant_name ?? ($bill->room->tenant ? $bill->room->tenant->first_name . ' ' . $bill->room->tenant->last_name : '—') }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($bill->electricity, 2) }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($bill->water, 2) }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($bill->rent, 2) }}</td>
                        <td class="px-4 py-3 text-right font-bold">{{ number_format($bill->total_amount, 2) }}</td>
                        <td class="px-4 py-3">{{ $bill->due_date ?? '—' }}</td>
                        <td class="px-4 py-3 text-center">
                            @if ($bill->status === 'paid')
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-700">Paid</span>
                            @else
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">Pending</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center space-x-2">
                            <a href="{{ route('pending_bills.edit', $bill) }}" class="text-blue-600 hover:underline font-medium">Edit</a>
                            <form method="POST" action="{{ route('pending_bills.destroy', $bill) }}" class="inline" onsubmit="return confirm('Delete this bill?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-8 text-center text-gray-500">No pending bills recorded.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
