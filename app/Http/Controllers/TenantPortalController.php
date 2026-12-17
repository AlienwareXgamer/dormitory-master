<?php

namespace App\Http\Controllers;

use App\Models\AmenityBooking;
use App\Models\Announcement;
use App\Models\Invoice;
use App\Models\PaymentProof;
use App\Models\ServiceRequest;
use App\Models\VisitorLog;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TenantPortalController extends Controller
{
    public function index()
    {
        $tenant = Auth::guard('tenant')->user();
        $tenant->load('room');

        $invoices = Invoice::where('tenant_id', $tenant->id)->latest()->get();
        $announcements = Announcement::where('audience', 'ALL')
            ->orWhere(function ($q) use ($tenant) {
                $q->where('audience', 'ROOM')->where('target_value', (string) ($tenant->room->room_number ?? ''));
            })
            ->latest()
            ->limit(5)
            ->get();

        $serviceRequests = ServiceRequest::where('tenant_id', $tenant->id)->latest()->get();
        $bookings = AmenityBooking::where('tenant_id', $tenant->id)->latest()->get();
        $visitors = VisitorLog::where('tenant_id', $tenant->id)->latest('time_in')->get();

        return view('tenant-portal.index', compact('tenant', 'invoices', 'announcements', 'serviceRequests', 'bookings', 'visitors'));
    }

    public function uploadProof(Request $request, Invoice $invoice)
    {
        $tenant = Auth::guard('tenant')->user();
        abort_if($invoice->tenant_id !== $tenant->id, 403, 'Forbidden: you cannot access another resident\'s invoice.');

        $validated = $request->validate([
            'amount_php' => 'required|numeric|min:1',
            'payment_method' => 'required|in:GCASH,QR_PH,BANK_TRANSFER',
            'reference_number' => 'required|string|max:100',
            'proof_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $file = $request->file('proof_file');
        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('payment_proofs', $fileName, 'public');

        PaymentProof::create([
            'invoice_id' => $invoice->id,
            'tenant_id' => $tenant->id,
            'amount_centavos' => (int) round($validated['amount_php'] * 100),
            'payment_method' => $validated['payment_method'],
            'reference_number' => $validated['reference_number'],
            'proof_path' => $path,
            'status' => 'PENDING',
        ]);

        AuditService::logOperational('payment_proof_uploaded', 'tenant', $tenant->id, 'Invoice', $invoice->id);

        return redirect()->route('tenant.portal')->with('success', 'Payment proof uploaded and awaiting admin verification.');
    }

    public function receipt(Invoice $invoice)
    {
        $tenant = Auth::guard('tenant')->user();
        abort_if($invoice->tenant_id !== $tenant->id, 403, 'Forbidden: you cannot view another resident\'s receipt.');

        $invoice->load(['tenant', 'room', 'paymentProofs']);
        return view('tenant-portal.receipt', compact('invoice'));
    }

    public function storeMaintenance(Request $request)
    {
        $tenant = Auth::guard('tenant')->user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $req = ServiceRequest::create([
            'name' => $validated['name'],
            'tenant_id' => $tenant->id,
            'room_id' => $tenant->room_id,
            'date_issued' => now()->toDateString(),
            'status' => 'in_progress',
        ]);

        AuditService::logOperational('maintenance_submitted', 'tenant', $tenant->id, 'ServiceRequest', $req->id);

        return redirect()->route('tenant.portal')->with('success', 'Maintenance request submitted.');
    }

    public function bookAmenity(Request $request)
    {
        $tenant = Auth::guard('tenant')->user();
        $validated = $request->validate([
            'amenity' => 'required|in:LAUNDRY,STUDY_ROOM,GYM',
            'booking_date' => 'required|date|after_or_equal:today',
            'time_slot' => 'required|string|max:50',
        ]);

        $booking = AmenityBooking::create([
            'tenant_id' => $tenant->id,
            'amenity' => $validated['amenity'],
            'booking_date' => $validated['booking_date'],
            'time_slot' => $validated['time_slot'],
            'status' => 'CONFIRMED',
        ]);

        AuditService::logOperational('amenity_booked', 'tenant', $tenant->id, 'AmenityBooking', $booking->id);

        return redirect()->route('tenant.portal')->with('success', 'Amenity slot booked.');
    }

    public function storeVisitor(Request $request)
    {
        $tenant = Auth::guard('tenant')->user();
        $validated = $request->validate([
            'visitor_name' => 'required|string|max:255',
            'purpose' => 'required|string|max:255',
            'id_presented' => 'nullable|string|max:100',
        ]);

        $log = VisitorLog::create([
            'tenant_id' => $tenant->id,
            'visitor_name' => $validated['visitor_name'],
            'purpose' => $validated['purpose'],
            'id_presented' => $validated['id_presented'] ?? null,
            'time_in' => now(),
        ]);

        AuditService::logOperational('tenant_visitor_checked_in', 'tenant', $tenant->id, 'VisitorLog', $log->id);

        return redirect()->route('tenant.portal')->with('success', 'Visitor checked in.');
    }

    public function checkoutVisitor(VisitorLog $visitor)
    {
        $tenant = Auth::guard('tenant')->user();
        abort_if($visitor->tenant_id !== $tenant->id, 403, 'Forbidden: you cannot check out another resident\'s visitor.');

        $visitor->update(['time_out' => now()]);

        return redirect()->route('tenant.portal')->with('success', 'Visitor checked out.');
    }

    public function markNotificationsRead()
    {
        $tenant = Auth::guard('tenant')->user();
        $tenant->update(['announcements_read_at' => now()]);

        return redirect()->back()->with('success', 'Notifications marked as read.');
    }
}
