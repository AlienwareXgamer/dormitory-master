<?php

namespace App\Http\Controllers;

use App\Models\LeaveContract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LeaveContractController extends Controller
{
    public function index()
    {
        $contracts = LeaveContract::latest()->get();
        return view('leavecontracts.index', compact('contracts'));
    }

    public function create()
    {
        return view('leavecontracts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'date_vacancy' => 'required|date',
            'file' => 'required|file|mimes:pdf|max:10240',
        ]);

        $file = $request->file('file');
        $fileName = time() . '_' . Str::slug($request->name) . '_leave.' . $file->getClientOriginalExtension();
        $file->storeAs('leave_contracts', $fileName, 'public');

        LeaveContract::create([
            'name' => $request->name,
            'date_vacancy' => $request->date_vacancy,
            'file' => 'leave_contracts/' . $fileName,
            'is_approved' => false,
        ]);

        return redirect()->route('leave_contracts.index')->with('success', 'Leave request submitted successfully.');
    }

    public function adminIndex()
    {
        $pendingLeaveContracts = LeaveContract::where('is_approved', false)->latest()->get();
        $approvedLeaveContracts = LeaveContract::where('is_approved', true)->latest()->get();

        return view('leavecontracts.admin', compact('pendingLeaveContracts', 'approvedLeaveContracts'));
    }

    public function approve($id)
    {
        $leaveContract = LeaveContract::findOrFail($id);
        $leaveContract->is_approved = true;
        $leaveContract->save();

        return redirect()->route('admin.leave_contracts.index')->with('success', 'Leave request approved.');
    }

    public function disapprove($id)
    {
        $leaveContract = LeaveContract::findOrFail($id);

        if ($leaveContract->file && Storage::disk('public')->exists($leaveContract->file)) {
            Storage::disk('public')->delete($leaveContract->file);
        }

        $leaveContract->delete();

        return redirect()->route('admin.leave_contracts.index')->with('success', 'Leave request disapproved and deleted.');
    }

    public function download($id)
    {
        $leaveContract = LeaveContract::findOrFail($id);

        if (!$leaveContract->file || !Storage::disk('public')->exists($leaveContract->file)) {
            return redirect()->back()->with('error', 'Leave contract file not found.');
        }

        return Storage::disk('public')->download($leaveContract->file);
    }
}
