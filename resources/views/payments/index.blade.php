@extends('layouts.app')

@section('title', 'Payment Activity')

@section('content')
<div class="max-w-screen-xl mx-auto px-4 py-8 space-y-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Payment Activity</h1>
        <p class="text-sm text-gray-500">Record tenant payments and review payment history</p>
    </div>

    @if ($errors->any())
        <div class="rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('payments.store') }}" class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
        @csrf
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Record New Payment</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="tenant_id" class="block text-sm font-medium text-gray-700 mb-1">Tenant</label>
                <select id="tenant_id" name="tenant_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    @foreach ($tenants as $tenant)
                        <option value="{{ $tenant->id }}" {{ old('tenant_id') == $tenant->id ? 'selected' : '' }}>
                            {{ $tenant->first_name }} {{ $tenant->last_name }} (Room {{ $tenant->room->room_number ?? 'N/A' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                <input id="date" type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            <div>
                <label for="mode_of_payment" class="block text-sm font-medium text-gray-700 mb-1">Mode of Payment</label>
                <select id="mode_of_payment" name="mode_of_payment" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <option value="Cash" {{ old('mode_of_payment') === 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="GCash" {{ old('mode_of_payment') === 'GCash' ? 'selected' : '' }}>GCash</option>
                    <option value="Bank Transfer" {{ old('mode_of_payment') === 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                </select>
            </div>

            <div>
                <label for="amount_paid" class="block text-sm font-medium text-gray-700 mb-1">Amount Paid</label>
                <input id="amount_paid" type="number" step="0.01" min="0" name="amount_paid" value="{{ old('amount_paid', 0) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            <div>
                <label for="electricity" class="block text-sm font-medium text-gray-700 mb-1">Electricity</label>
                <input id="electricity" type="number" step="0.01" min="0" name="electricity" value="{{ old('electricity', 0) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            <div>
                <label for="water" class="block text-sm font-medium text-gray-700 mb-1">Water</label>
                <input id="water" type="number" step="0.01" min="0" name="water" value="{{ old('water', 0) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            <div>
                <label for="rent" class="block text-sm font-medium text-gray-700 mb-1">Rent</label>
                <input id="rent" type="number" step="0.01" min="0" name="rent" value="{{ old('rent', 0) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full py-2 px-4 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-lg transition-colors">
                    Record Payment
                </button>
            </div>
        </div>
    </form>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Tenant</th>
                    <th class="px-4 py-3 text-left">Room</th>
                    <th class="px-4 py-3 text-left">Date</th>
                    <th class="px-4 py-3 text-right">Electricity</th>
                    <th class="px-4 py-3 text-right">Water</th>
                    <th class="px-4 py-3 text-right">Rent</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3 text-right">Amount Paid</th>
                    <th class="px-4 py-3 text-left">Mode</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($payments as $payment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $payment->tenant->first_name ?? 'Unknown' }} {{ $payment->tenant->last_name ?? '' }}</td>
                        <td class="px-4 py-3">Room {{ $payment->tenant->room->room_number ?? 'N/A' }}</td>
                        <td class="px-4 py-3">{{ $payment->date }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($payment->electricity, 2) }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($payment->water, 2) }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($payment->rent, 2) }}</td>
                        <td class="px-4 py-3 text-right font-semibold">{{ number_format($payment->total_amount, 2) }}</td>
                        <td class="px-4 py-3 text-right text-green-700 font-semibold">{{ number_format($payment->amount_paid, 2) }}</td>
                        <td class="px-4 py-3">{{ $payment->mode_of_payment }}</td>
                        <td class="px-4 py-3 text-center space-x-2">
                            <a href="{{ route('payments.edit', $payment) }}" class="text-blue-600 hover:underline font-medium">Edit</a>
                            <form method="POST" action="{{ route('payments.destroy', $payment) }}" class="inline" onsubmit="return confirm('Delete this payment?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="px-4 py-8 text-center text-gray-500">No payments recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
