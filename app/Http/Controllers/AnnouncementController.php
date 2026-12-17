<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->get();
        return view('announcements.index', compact('announcements'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:2000',
            'audience' => 'required|in:ALL,FLOOR,ROOM',
            'target_value' => 'nullable|string|max:50',
        ]);

        $admin = Auth::guard('admin')->user();
        $validated['created_by'] = $admin->id ?? null;

        $announcement = Announcement::create($validated);
        AuditService::logOperational('announcement_created', $admin->role ?? 'admin', $admin->id ?? null, 'Announcement', $announcement->id);

        return redirect()->route('announcements.index')->with('success', 'Announcement published.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return redirect()->route('announcements.index')->with('success', 'Announcement deleted.');
    }
}
