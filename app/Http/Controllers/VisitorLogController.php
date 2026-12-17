<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\VisitorLog;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VisitorLogController extends Controller
{
    public function index()
    {
        $visitors = VisitorLog::with('tenant')->latest('time_in')->get();
        $tenants = Tenant::orderBy('last_name')->get();
        return view('visitors.index', compact('visitors', 'tenants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'nullable|exists:tenants,id',
            'visitor_name' => 'required|string|max:255',
            'purpose' => 'required|string|max:255',
            'id_presented' => 'nullable|string|max:100',
        ]);

        $validated['time_in'] = now();
        $log = VisitorLog::create($validated);

        $admin = Auth::guard('admin')->user();
        AuditService::logOperational('visitor_checked_in', $admin->role ?? 'admin', $admin->id ?? null, 'VisitorLog', $log->id);

        return redirect()->route('visitors.index')->with('success', 'Visitor checked in.');
    }

    public function checkout(VisitorLog $visitor)
    {
        $visitor->update(['time_out' => now()]);
        return redirect()->route('visitors.index')->with('success', 'Visitor checked out.');
    }
}
