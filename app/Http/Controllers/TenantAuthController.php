<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Tenant;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TenantAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('tenant')->check()) {
            return redirect()->route('tenant.portal');
        }
        if (Auth::guard('admin')->check()) {
            return redirect()->route('home.index')->with('error', 'You are currently logged in as Admin/Staff. Please log out first.');
        }

        return view('tenant-auth.login');
    }

    public function login(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('home.index')->with('error', 'You are currently logged in as Admin/Staff. Please log out first.');
        }
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('tenant')->attempt($credentials, $request->boolean('remember'))) {
            Auth::guard('admin')->logout();
            $request->session()->regenerate();
            $tenant = Auth::guard('tenant')->user();
            AuditService::logSecurity('tenant_login_success', 'tenant', $tenant->id, ['email' => $tenant->email], $request);
            return redirect()->intended(route('tenant.portal'));
        }

        AuditService::logSecurity('tenant_login_failed', 'tenant', null, ['email' => $request->input('email')], $request);

        return redirect()->back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Invalid email or password.']);
    }

    public function showRegisterForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('home.index')->with('error', 'You are currently logged in as Admin/Staff. Please log out first.');
        }
        $availableRooms = Room::where('is_occupied', false)->orderBy('room_number')->get();
        return view('tenant-auth.register', compact('availableRooms'));
    }

    public function register(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('home.index')->with('error', 'You are currently logged in as Admin/Staff. Please log out first.');
        }
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:tenants,email',
            'password' => 'required|string|min:8|confirmed',
            'address' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'guardian_name' => 'required|string|max:255',
            'guardian_phone' => 'required|string|max:20',
            'room_id' => 'required|exists:rooms,id',
            'privacy_consent' => 'accepted',
        ]);

        $room = Room::findOrFail($validated['room_id']);
        if ($room->is_occupied) {
            return redirect()->back()->withInput()->withErrors(['room_id' => 'Selected room is already occupied.']);
        }

        $tenant = Tenant::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'address' => $validated['address'],
            'phone_number' => $validated['phone_number'],
            'guardian_name' => $validated['guardian_name'],
            'guardian_phone' => $validated['guardian_phone'],
            'status' => 'active',
            'tenant_status' => 'in_dormitory',
            'room_id' => $room->id,
            'privacy_consent_at' => now(),
        ]);

        $room->update(['is_occupied' => true]);

        AuditService::logSecurity('tenant_registered', 'tenant', $tenant->id, ['room_id' => $room->id], $request);
        Auth::guard('admin')->logout();
        Auth::guard('tenant')->login($tenant);

        return redirect()->route('tenant.portal')->with('success', 'Welcome! Your resident account has been created.');
    }

    public function logout(Request $request)
    {
        $tenant = Auth::guard('tenant')->user();
        if ($tenant) {
            AuditService::logSecurity('tenant_logout', 'tenant', $tenant->id, [], $request);
        }

        Auth::guard('tenant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing.index')->with('success', 'Logged out successfully.');
    }
}
