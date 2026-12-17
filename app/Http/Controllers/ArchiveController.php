<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\Aroom;
use Illuminate\Http\Request;

class ArchiveController extends Controller
{
    public function create(Aroom $aroom)
    {
        return view('archives.create', compact('aroom'));
    }

    public function store(Request $request, Aroom $aroom)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:archives,email',
            'address' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'status' => 'required|string|max:50',
        ]);

        $validated['aroom_id'] = $aroom->id;

        Archive::create($validated);
        $aroom->update(['is_archived' => true]);

        return redirect()->route('arooms.index')->with('success', 'Tenant archived successfully.');
    }

    public function edit(Archive $archive)
    {
        $aroom = $archive->aroom;
        return view('archives.edit', compact('archive', 'aroom'));
    }

    public function update(Request $request, Archive $archive)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:archives,email,' . $archive->id,
            'address' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'status' => 'required|string|max:50',
        ]);

        $archive->update($validated);

        return redirect()->route('arooms.index')->with('success', 'Archive record updated.');
    }

    public function destroy(Archive $archive)
    {
        $aroom = $archive->aroom;
        if ($aroom) {
            $aroom->update(['is_archived' => false]);
        }

        $archive->delete();

        return redirect()->route('arooms.index')->with('success', 'Archive record deleted.');
    }
}
