<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ContractController extends Controller
{
    public function index()
    {
        $contracts = Contract::latest()->get();
        return view('contracts.index', compact('contracts'));
    }

    public function create()
    {
        return view('contracts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'date_issued' => 'required|date',
            'date_expired' => 'required|date|after:date_issued',
            'file' => 'required|file|mimes:pdf|max:10240',
        ]);

        $file = $request->file('file');
        $fileName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
        $file->storeAs('contracts', $fileName, 'public');

        Contract::create([
            'name' => $request->name,
            'date_issued' => $request->date_issued,
            'date_expired' => $request->date_expired,
            'file' => 'contracts/' . $fileName,
            'is_approved' => false,
        ]);

        return redirect()->route('contracts.index')->with('success', 'Contract uploaded successfully.');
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
