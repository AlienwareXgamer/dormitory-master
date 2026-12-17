<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Support\Facades\Storage;

class PendingContractController extends Controller
{
    public function index()
    {
        $pendingContracts = Contract::where('is_approved', false)->latest()->get();
        $approvedContracts = Contract::where('is_approved', true)->latest()->get();

        return view('pendingcontracts.index', compact('pendingContracts', 'approvedContracts'));
    }

    public function approve($id)
    {
        $contract = Contract::findOrFail($id);
        $contract->is_approved = true;
        $contract->save();

        return redirect()->route('pending-contracts.index')->with('success', 'Contract approved successfully.');
    }

    public function disapprove($id)
    {
        $contract = Contract::findOrFail($id);

        if ($contract->file && Storage::disk('public')->exists($contract->file)) {
            Storage::disk('public')->delete($contract->file);
        }

        $contract->delete();

        return redirect()->route('pending-contracts.index')->with('success', 'Contract disapproved and deleted.');
    }

    public function download($id)
    {
        $contract = Contract::findOrFail($id);

        if (!$contract->file || !Storage::disk('public')->exists($contract->file)) {
            return redirect()->back()->with('error', 'Contract file not found.');
        }

        return Storage::disk('public')->download($contract->file);
    }
}
