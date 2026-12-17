@extends('layouts.app')

@section('title', 'Edit Payment')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Payment</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('payments.update', $payment) }}" class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="tenant_id" class="block text-sm font-medium text-gray-700 mb-1">Tenant</label>
            <select id="tenant_id" name="tenant_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                @foreach ($tenants as $tenant)
                    <option value="{{ $tenant->id }}" {{ old('tenant_id', $payment->tenant_id) == $tenant->id ? 'selected' : '' }}>
                        {{ $tenant->first_name }} {{ $tenant->last_name }} (Room {{ $tenant->room->room_number ?? 'N/A' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                <input id="date" type="date" name="date" value="{{ old('date', $payment->date) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <div>
                <label for="mode_of_payment" class="block text-sm font-medium text-gray-700 mb-1">Mode of Payment</label>
                <select id="mode_of_payment" name="mode_of_payment" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    <option value="Cash" {{ old('mode_of_payment', $payment->mode_of_payment) === 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="GCash" {{ old('mode_of_payment', $payment->mode_of_payment) === 'GCash' ? 'selected' : '' }}>GCash</option>
                    <option value="Bank Transfer" {{ old('mode_of_payment', $payment->mode_of_payment) === 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="electricity" class="block text-sm font-medium text-gray-700 mb-1">Electricity</label>
                <input id="electricity" type="number" step="0.01" min="0" name="electricity" value="{{ old('electricity', $payment->electricity) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <div>
                <label for="water" class="block text-sm font-medium text-gray-700 mb-1">Water</label>
                <input id="water" type="number" step="0.01" min="0" name="water" value="{{ old('water', $payment->water) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <div>
                <label for="rent" class="block text-sm font-medium text-gray-700 mb-1">Rent</label>
                <input id="rent" type="number" step="0.01" min="0" name="rent" value="{{ old('rent', $payment->rent) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
        </div>

        <div>
            <label for="amount_paid" class="block text-sm font-medium text-gray-700 mb-1">Amount Paid</label>
            <input id="amount_paid" type="number" step="0.01" min="0" name="amount_paid" value="{{ old('amount_paid', $payment->amount_paid) }}" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('payments.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:underline">Cancel</a>
            <button type="submit" class="px-5 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-lg">
                Update Payment
            </button>
        </div>
    </form>
</div>
@endsection
