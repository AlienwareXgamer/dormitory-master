<?php

namespace App\Http\Controllers;

use App\Models\ProgressReport;
use App\Models\ServiceRequest;
use App\Models\Tenant;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with('room')->orderBy('last_name')->get();
        $inProgressRequests = ServiceRequest::with(['tenant', 'room', 'progressReports'])
            ->where('status', 'in_progress')
            ->latest()
            ->get();
        $completedRequests = ServiceRequest::with(['tenant', 'room', 'progressReports'])
            ->where('status', 'completed')
            ->latest()
            ->get();

        return view('servicerequests.index', compact('tenants', 'inProgressRequests', 'completedRequests'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'tenant_id' => 'required|exists:tenants,id',
            'room_id' => 'required|exists:rooms,id',
            'date_issued' => 'required|date',
        ]);

        ServiceRequest::create([
            'name' => $validated['name'],
            'tenant_id' => $validated['tenant_id'],
            'room_id' => $validated['room_id'],
            'date_issued' => $validated['date_issued'],
            'status' => 'in_progress',
        ]);

        return redirect()->route('service_requests.index')->with('success', 'Service request submitted.');
    }

    public function update(ServiceRequest $serviceRequest)
    {
        $serviceRequest->status = 'completed';
        $serviceRequest->save();

        return redirect()->route('service_requests.index')->with('success', 'Service request marked as completed.');
    }

    public function addProgressReport(Request $request, ServiceRequest $serviceRequest)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:1000',
        ]);

        $progressReport = new ProgressReport([
            'date' => $validated['date'],
            'description' => $validated['description'],
        ]);

        $serviceRequest->progressReports()->save($progressReport);

        return redirect()->route('service_requests.index')->with('success', 'Progress report added.');
    }

    public function destroy(ServiceRequest $serviceRequest)
    {
        $serviceRequest->progressReports()->delete();
        $serviceRequest->delete();

        return redirect()->route('service_requests.index')->with('success', 'Service request deleted.');
    }
}
