<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\PaymentProof;
use App\Models\Tenant;
use App\Services\AuditService;
use App\Services\BillingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BillingController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(['tenant', 'room'])->latest()->get();
        $tenants = Tenant::with('room')->orderBy('last_name')->get();
        $pendingProofs = PaymentProof::with(['invoice', 'tenant'])
            ->where('status', 'PENDING')
            ->latest()
            ->get();

        return view('billing.index', compact('invoices', 'tenants', 'pendingProofs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'billing_period' => 'required|string|max:20',
            'due_date' => 'required|date',
            'base_rent_php' => 'required|numeric|min:0',
            'elec_prev_reading' => 'required|integer|min:0',
            'elec_curr_reading' => 'required|integer|gte:elec_prev_reading',
            'elec_rate_php' => 'required|numeric|min:0',
            'water_prev_reading' => 'required|integer|min:0',
            'water_curr_reading' => 'required|integer|gte:water_prev_reading',
            'water_rate_php' => 'required|numeric|min:0',
            'drinking_water_php' => 'required|numeric|min:0',
            'internet_fee_php' => 'nullable|numeric|min:0',
            'maintenance_fee_php' => 'required|numeric|min:0',
        ]);

        $tenant = Tenant::findOrFail($validated['tenant_id']);
        $internetExempted = $request->boolean('internet_exempted');

        $baseRentC = (int) round($validated['base_rent_php'] * 100);
        $elecRateC = (int) round($validated['elec_rate_php'] * 100);
        $waterRateC = (int) round($validated['water_rate_php'] * 100);
        $drinkingC = (int) round($validated['drinking_water_php'] * 100);
        $internetC = (int) round(($validated['internet_fee_php'] ?? 0) * 100);
        $maintC = (int) round($validated['maintenance_fee_php'] * 100);

        $calc = BillingService::calculateLeticiaStatement(
            $baseRentC,
            (int) $validated['elec_prev_reading'],
            (int) $validated['elec_curr_reading'],
            $elecRateC,
            (int) $validated['water_prev_reading'],
            (int) $validated['water_curr_reading'],
            $waterRateC,
            $drinkingC,
            $internetC,
            $internetExempted,
            $maintC
        );

        $invoiceNumber = 'SOA-' . str_replace('-', '', $validated['billing_period']) . '-' . $tenant->id . '-' . rand(100, 999);

        $invoice = Invoice::create([
            'invoice_number' => $invoiceNumber,
            'tenant_id' => $tenant->id,
            'room_id' => $tenant->room_id,
            'billing_period' => $validated['billing_period'],
            'base_rent_centavos' => $baseRentC,
            'elec_prev_reading' => $validated['elec_prev_reading'],
            'elec_curr_reading' => $validated['elec_curr_reading'],
            'elec_rate_centavos' => $elecRateC,
            'electricity_centavos' => $calc['electricity_centavos'],
            'water_prev_reading' => $validated['water_prev_reading'],
            'water_curr_reading' => $validated['water_curr_reading'],
            'water_rate_centavos' => $waterRateC,
            'water_centavos' => $calc['water_centavos'],
            'drinking_water_centavos' => $drinkingC,
            'internet_fee_centavos' => $calc['internet_fee_centavos'],
            'internet_exempted' => $internetExempted,
            'maintenance_fee_centavos' => $maintC,
            'late_fee_centavos' => 0,
            'total_centavos' => $calc['total_centavos'],
            'paid_centavos' => 0,
            'due_date' => $validated['due_date'],
            'status' => 'UNPAID',
            'finalized_at' => now(),
        ]);

        $admin = Auth::guard('admin')->user();
        AuditService::logSecurity('soa_created', $admin->role ?? 'admin', $admin->id ?? null, ['invoice_id' => $invoice->id], $request);

        return redirect()->route('billing.index')->with('success', "Statement of Account {$invoiceNumber} created.");
    }

    public function soa(Invoice $invoice)
    {
        $invoice->load(['tenant', 'room', 'paymentProofs']);
        return view('tenant-portal.receipt', compact('invoice'));
    }

    public function generate(Request $request)
    {
        $period = $request->input('billing_period', now()->format('Y-m'));
        $count = BillingService::generateMonthlyInvoices($period);

        $admin = Auth::guard('admin')->user();
        AuditService::logSecurity('invoices_generated', $admin->role ?? 'admin', $admin->id ?? null, ['period' => $period, 'count' => $count], $request);

        return redirect()->route('billing.index')->with('success', "Generated {$count} new invoice(s) for {$period}.");
    }

    public function approveProof(Request $request, PaymentProof $proof)
    {
        if ($proof->status !== 'PENDING') {
            return redirect()->route('billing.index')->with('error', 'Payment proof already reviewed.');
        }

        DB::transaction(function () use ($proof) {
            $admin = Auth::guard('admin')->user();
            $proof->update([
                'status' => 'APPROVED',
                'reviewed_by' => $admin->id ?? null,
                'reviewed_at' => now(),
            ]);

            $invoice = $proof->invoice;
            $invoice->paid_centavos += $proof->amount_centavos;
            if ($invoice->paid_centavos >= $invoice->total_centavos) {
                $invoice->status = 'PAID';
            } elseif ($invoice->paid_centavos > 0) {
                $invoice->status = 'PARTIAL';
            }
            $invoice->save();

            AuditService::logSecurity('payment_proof_approved', $admin->role ?? 'admin', $admin->id ?? null, [
                'proof_id' => $proof->id,
                'invoice_id' => $invoice->id,
                'amount_centavos' => $proof->amount_centavos,
            ]);
        });

        return redirect()->route('billing.index')->with('success', 'Payment proof approved and ledger updated.');
    }

    public function rejectProof(Request $request, PaymentProof $proof)
    {
        if ($proof->status !== 'PENDING') {
            return redirect()->route('billing.index')->with('error', 'Payment proof already reviewed.');
        }

        $admin = Auth::guard('admin')->user();
        $proof->update([
            'status' => 'REJECTED',
            'reviewed_by' => $admin->id ?? null,
            'reviewed_at' => now(),
        ]);

        AuditService::logSecurity('payment_proof_rejected', $admin->role ?? 'admin', $admin->id ?? null, ['proof_id' => $proof->id], $request);

        return redirect()->route('billing.index')->with('success', 'Payment proof rejected.');
    }

    public function exportCsv()
    {
        $invoices = Invoice::with(['tenant', 'room'])->latest()->get();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="invoices_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($invoices) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Invoice #', 'Tenant', 'Room', 'Period', 'Total (PHP)', 'Paid (PHP)', 'Due Date', 'Status']);
            foreach ($invoices as $inv) {
                fputcsv($handle, [
                    $inv->invoice_number,
                    ($inv->tenant->first_name ?? '') . ' ' . ($inv->tenant->last_name ?? ''),
                    $inv->room->room_number ?? 'N/A',
                    $inv->billing_period,
                    number_format($inv->total_centavos / 100, 2, '.', ''),
                    number_format($inv->paid_centavos / 100, 2, '.', ''),
                    $inv->due_date,
                    $inv->status,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function webhook(Request $request)
    {
        $secret = env('PAYMENT_WEBHOOK_SECRET', 'dormitory-webhook-secret');
        $signature = (string) $request->header('X-Webhook-Signature', '');
        $expected = hash_hmac('sha256', $request->getContent(), $secret);

        if (!hash_equals($expected, $signature)) {
            AuditService::logSecurity('webhook_signature_invalid', 'system', null, [], $request);
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $payload = $request->validate([
            'invoice_number' => 'required|string|exists:invoices,invoice_number',
            'amount_centavos' => 'required|integer|min:1',
            'reference_number' => 'required|string|max:100',
        ]);

        $invoice = Invoice::where('invoice_number', $payload['invoice_number'])->firstOrFail();

        DB::transaction(function () use ($invoice, $payload) {
            PaymentProof::create([
                'invoice_id' => $invoice->id,
                'tenant_id' => $invoice->tenant_id,
                'amount_centavos' => $payload['amount_centavos'],
                'payment_method' => 'PAYMONGO',
                'reference_number' => $payload['reference_number'],
                'status' => 'APPROVED',
                'reviewed_at' => now(),
            ]);

            $invoice->paid_centavos += $payload['amount_centavos'];
            $invoice->status = $invoice->paid_centavos >= $invoice->total_centavos ? 'PAID' : 'PARTIAL';
            $invoice->save();
        });

        return response()->json(['status' => 'ok']);
    }
}
