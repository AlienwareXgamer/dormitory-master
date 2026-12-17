<?php

namespace App\Http\Controllers;

use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('home.index');
        }
        if (Auth::guard('tenant')->check()) {
            return redirect()->route('tenant.portal')->with('error', 'You are currently logged in as a Resident. Please log out first.');
        }

        return view('login.login');
    }

    public function login(Request $request)
    {
        if (Auth::guard('tenant')->check()) {
            return redirect()->route('tenant.portal')->with('error', 'You are currently logged in as a Resident. Please log out first.');
        }
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            Auth::guard('tenant')->logout();
            $request->session()->regenerate();
            $admin = Auth::guard('admin')->user();
            AuditService::logSecurity('admin_login_success', $admin->role ?? 'admin', $admin->id, ['email' => $admin->email], $request);
            return redirect()->intended(route('home.index'));
        }

        AuditService::logSecurity('admin_login_failed', 'admin', null, ['email' => $request->input('email')], $request);

        return redirect()->back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Invalid email or password.']);
    }

    public function logout(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        if ($admin) {
            AuditService::logSecurity('admin_logout', $admin->role ?? 'admin', $admin->id, [], $request);
        }

        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing.index')->with('success', 'Logged out successfully.');
    }
}
