@extends('layouts.app')

@section('title', 'Resident Portal')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        <h1 class="font-display text-2xl font-bold text-slate-900">Welcome, {{ $tenant->first_name }} {{ $tenant->last_name }}</h1>
        <p class="text-sm text-slate-500">Room {{ $tenant->room->room_number ?? 'Unassigned' }} &bull; {{ $tenant->email }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Billing & Invoices --}}
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
            <h2 class="font-display text-lg font-bold text-slate-900">My Invoices</h2>
            @forelse ($invoices as $inv)
                <div class="border border-slate-200 rounded-xl p-4 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-bold text-slate-900">{{ $inv->invoice_number }}</span>
                            <span class="text-xs text-slate-500 ml-2">Period: {{ $inv->billing_period }} | Due: {{ $inv->due_date }}</span>
                        </div>
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $inv->status === 'PAID' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $inv->status }}
                        </span>
                    </div>
                    <div class="flex flex-wrap items-center justify-between text-sm">
                        <span>Total: <strong>₱{{ number_format($inv->total_centavos / 100, 2) }}</strong> | Paid: <strong>₱{{ number_format($inv->paid_centavos / 100, 2) }}</strong></span>
                        <a href="{{ route('tenant.receipt', $inv) }}" target="_blank" class="text-cyan-600 hover:underline font-semibold">View / Print Full SOA</a>
                    </div>

                    @php
                        $elecDiff = max(0, (int)$inv->elec_curr_reading - (int)$inv->elec_prev_reading);
                        $waterDiff = max(1, (int)$inv->water_curr_reading - (int)$inv->water_prev_reading);
                    @endphp
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-3 text-xs space-y-1">
                        <div class="flex justify-between"><span>Monthly Rental</span><span class="font-semibold">₱{{ number_format($inv->base_rent_centavos / 100, 2) }}</span></div>
                        <div class="flex justify-between text-amber-900">
                            <span>Electricity ({{ $inv->elec_prev_reading }} &rarr; {{ $inv->elec_curr_reading }} = {{ $elecDiff }} kWh &times; ₱{{ number_format($inv->elec_rate_centavos / 100, 2) }})</span>
                            <span class="font-semibold">₱{{ number_format($inv->electricity_centavos / 100, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sky-800"><span>Drinking Water</span><span class="font-semibold">₱{{ number_format($inv->drinking_water_centavos / 100, 2) }}</span></div>
                        <div class="flex justify-between text-sky-800">
                            <span>Water ({{ $inv->water_prev_reading }} &rarr; {{ $inv->water_curr_reading }} = {{ $waterDiff }} cu. min. 1 &times; ₱{{ number_format($inv->water_rate_centavos / 100, 2) }})</span>
                            <span class="font-semibold">₱{{ number_format($inv->water_centavos / 100, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Internet Fee{{ $inv->internet_exempted ? ' (*Exempted; own connection)' : '' }}</span>
                            <span class="font-semibold">{{ $inv->internet_exempted ? '—' : '₱' . number_format($inv->internet_fee_centavos / 100, 2) }}</span>
                        </div>
                        <div class="flex justify-between"><span>Maintenance Fee</span><span class="font-semibold">₱{{ number_format($inv->maintenance_fee_centavos / 100, 2) }}</span></div>
                        @if ($inv->late_fee_centavos > 0)
                            <div class="flex justify-between text-rose-700"><span>Late Fee</span><span class="font-semibold">₱{{ number_format($inv->late_fee_centavos / 100, 2) }}</span></div>
                        @endif
                        <div class="flex justify-between border-t border-slate-200 pt-1.5 font-bold text-emerald-900">
                            <span>TOTAL AMOUNT DUE (CHINABANK: Elena Juanich Lazaro / 628602092827)</span>
                            <span>₱{{ number_format($inv->total_centavos / 100, 2) }}</span>
                        </div>
                    </div>

                    @if ($inv->status !== 'PAID')
                        <form method="POST" action="{{ route('tenant.upload_proof', $inv) }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-4 gap-2 pt-2 border-t border-slate-100">
                            @csrf
                            <input type="number" step="0.01" name="amount_php" value="{{ number_format($inv->balance_centavos / 100, 2, '.', '') }}" required class="px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs">
                            <select name="payment_method" class="px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs">
                                <option value="GCASH">GCash</option>
                                <option value="QR_PH">QR Ph</option>
                                <option value="BANK_TRANSFER">Bank Transfer</option>
                            </select>
                            <input type="text" name="reference_number" placeholder="Ref #" required class="px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs">
                            <input type="file" name="proof_file" accept=".jpg,.jpeg,.png,.pdf" required class="text-xs">
                            <button type="submit" class="sm:col-span-4 py-1.5 bg-cyan-600 hover:bg-cyan-700 text-white text-xs font-semibold rounded-lg">
                                Submit Payment Proof
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">No invoices found.</p>
            @endforelse
        </div>

        {{-- Announcements & Quick Actions --}}
        <div class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
                <h2 class="font-display text-lg font-bold text-slate-900">Announcements</h2>
                @forelse ($announcements as $ann)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <h3 class="text-sm font-bold text-slate-800">{{ $ann->title }}</h3>
                        <p class="text-xs text-slate-600 mt-1">{{ $ann->body }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">No announcements.</p>
                @endforelse
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
                <h2 class="font-display text-lg font-bold text-slate-900">Submit Maintenance Request</h2>
                <form method="POST" action="{{ route('tenant.maintenance.store') }}" class="space-y-3">
                    @csrf
                    <input type="text" name="name" required placeholder="Describe issue (e.g. Wi-Fi down)" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    <button type="submit" class="w-full py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl">Submit Request</button>
                </form>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
                <h2 class="font-display text-lg font-bold text-slate-900">Book Amenity</h2>
                <form method="POST" action="{{ route('tenant.amenity.book') }}" class="space-y-3">
                    @csrf
                    <select name="amenity" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                        <option value="LAUNDRY">Laundry</option>
                        <option value="STUDY_ROOM">Study Room</option>
                        <option value="GYM">Gym</option>
                    </select>
                    <input type="date" name="booking_date" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    <input type="text" name="time_slot" value="09:00 AM - 10:00 AM" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    <button type="submit" class="w-full py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-xl">Book Slot</button>
                </form>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
                <h2 class="font-display text-lg font-bold text-slate-900">My Visitor Log</h2>
                <form method="POST" action="{{ route('tenant.visitors.store') }}" class="space-y-2.5">
                    @csrf
                    <input type="text" name="visitor_name" required placeholder="Visitor Full Name" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    <input type="text" name="purpose" required placeholder="Purpose of Visit" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    <input type="text" name="id_presented" placeholder="ID Presented (optional)" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    <button type="submit" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl">Log Visitor Check-In</button>
                </form>
                <div class="space-y-2 pt-2 border-t border-slate-100">
                    @forelse ($visitors as $v)
                        <div class="flex items-center justify-between text-xs bg-slate-50 p-2.5 rounded-lg">
                            <div>
                                <div class="font-bold text-slate-800">{{ $v->visitor_name }}</div>
                                <div class="text-slate-500">{{ $v->purpose }} &bull; {{ $v->time_out ? 'Out' : 'Active' }}</div>
                            </div>
                            @if (!$v->time_out)
                                <form method="POST" action="{{ route('tenant.visitors.checkout', $v) }}">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 bg-slate-900 text-white font-semibold rounded-lg">Check Out</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">No visitors logged yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
