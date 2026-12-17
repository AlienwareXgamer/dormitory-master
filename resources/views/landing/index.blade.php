@extends('layouts.app')

@section('title', 'Dormitory Management System')

@section('content')
<div class="relative">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-cyan-50 text-cyan-700 border border-cyan-200/80 mb-4">
                Modern Dormitory Operations
            </span>
            <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mb-4">
                Leticia Dormitory
            </h1>
            <p class="text-base sm:text-lg text-slate-600">
                #107, Lot 239A S. Artiaga St., Brgy. 33-D, Davao City &mdash; Streamlined room management, billing, and maintenance.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7 max-w-5xl mx-auto">
            {{-- Admin Portal --}}
            <div class="group flex flex-col justify-between bg-white border border-slate-200/90 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-200 rounded-2xl p-7 text-center">
                <div>
                    <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 text-white flex items-center justify-center shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h2 class="font-display text-xl font-bold text-slate-900 mb-2">Admin Portal</h2>
                    <p class="text-sm text-slate-500 mb-6 leading-relaxed">
                        Manage rooms, tenants, payments, pending bills, contracts, and archives.
                    </p>
                </div>
                <a href="{{ auth('admin')->check() ? route('home.index') : route('admin.login') }}"
                    class="w-full py-2.5 px-4 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
                    {{ auth('admin')->check() ? 'Go to Dashboard' : 'Admin Login' }}
                </a>
            </div>

            {{-- Tenants Portal --}}
            <div class="group flex flex-col justify-between bg-white border border-slate-200/90 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-200 rounded-2xl p-7 text-center">
                <div>
                    <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-gradient-to-br from-cyan-500 to-blue-600 text-white flex items-center justify-center shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h2 class="font-display text-xl font-bold text-slate-900 mb-2">Tenants</h2>
                    <p class="text-sm text-slate-500 mb-6 leading-relaxed">
                        Upload signed contracts, submit leave notices, or report maintenance issues.
                    </p>
                </div>
                <a href="{{ route('tenant.login') }}"
                    class="w-full py-2.5 px-4 bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-700 hover:to-blue-700 text-white text-sm font-semibold rounded-xl transition-all shadow-sm">
                    Resident Portal Login
                </a>
            </div>

            {{-- Non-Tenants Portal --}}
            <div class="group flex flex-col justify-between bg-white border border-slate-200/90 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-200 rounded-2xl p-7 text-center">
                <div>
                    <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h2 class="font-display text-xl font-bold text-slate-900 mb-2">Non-Tenants</h2>
                    <p class="text-sm text-slate-500 mb-6 leading-relaxed">
                        Browse available dormitory rooms and submit a reservation application online.
                    </p>
                </div>
                <a href="{{ route('roomeds.index') }}"
                    class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
                    Apply for Reservation
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
