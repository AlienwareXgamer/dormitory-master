<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('tenant.room')->latest('date')->get();
        $tenants = Tenant::with('room')->orderBy('last_name')->get();

        return view('payments.index', compact('payments', 'tenants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'date' => 'required|date',
            'electricity' => 'required|numeric|min:0',
            'water' => 'required|numeric|min:0',
            'rent' => 'required|numeric|min:0',
            'mode_of_payment' => 'required|string|max:100',
            'amount_paid' => 'required|numeric|min:0',
        ]);

        $validated['total_amount'] = $validated['electricity'] + $validated['water'] + $validated['rent'];

        Payment::create($validated);

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }

    public function edit(Payment $payment)
    {
        $tenants = Tenant::with('room')->orderBy('last_name')->get();
        return view('payments.edit', compact('payment', 'tenants'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'date' => 'required|date',
            'electricity' => 'required|numeric|min:0',
            'water' => 'required|numeric|min:0',
            'rent' => 'required|numeric|min:0',
            'mode_of_payment' => 'required|string|max:100',
            'amount_paid' => 'required|numeric|min:0',
        ]);

        $validated['total_amount'] = $validated['electricity'] + $validated['water'] + $validated['rent'];

        $payment->update($validated);

        return redirect()->route('payments.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Payment deleted successfully.');
    }
}
