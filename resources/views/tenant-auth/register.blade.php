@extends('layouts.app')

@section('title', 'Resident Registration')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200/80 p-8">
        <h1 class="font-display text-2xl font-bold text-slate-900 mb-1">Resident Registration</h1>
        <p class="text-sm text-slate-500 mb-6">Create your dormitory resident account</p>

        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('tenant.register.submit') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">First Name</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Last Name</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Phone Number</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Home Address</label>
                <input type="text" name="address" value="{{ old('address') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Guardian / Emergency Contact</label>
                    <input type="text" name="guardian_name" value="{{ old('guardian_name') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Guardian Phone</label>
                    <input type="text" name="guardian_phone" value="{{ old('guardian_phone') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Select Available Room</label>
                <select name="room_id" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    @foreach ($availableRooms as $room)
                        <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                            Room {{ $room->room_number }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password (min 8 chars)</label>
                    <input type="password" name="password" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                </div>
            </div>

            {{-- RA 10173 Layered Just-in-Time Privacy Notice --}}
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-600 space-y-2">
                <p class="font-semibold text-slate-800">Data Privacy Notice (RA 10173 / NPC Circular 2023-06)</p>
                <p>We collect your name, contact details, address, and emergency contact solely to administer your dormitory lease, billing, and safety. Your data is retained for the duration of your residency plus 12 months for security audit compliance. You have the right to access, correct, or request erasure of your personal data.</p>
                <label class="flex items-start gap-2 pt-1 cursor-pointer text-slate-800 font-medium">
                    <input type="checkbox" name="privacy_consent" value="1" required class="mt-0.5 rounded border-slate-300 text-cyan-600">
                    <span>I have read and agree to the Data Privacy Notice.</span>
                </label>
            </div>

            <div class="flex items-center justify-between pt-2">
                <a href="{{ route('tenant.login') }}" class="text-sm text-cyan-600 hover:underline">Already registered? Sign in</a>
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-cyan-600 to-blue-600 text-white text-sm font-semibold rounded-xl shadow-sm">
                    Create Account
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
