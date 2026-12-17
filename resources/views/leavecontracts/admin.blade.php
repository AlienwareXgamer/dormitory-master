@extends('layouts.app')

@section('title', 'Tenant Leave Requests')

@section('content')
<div class="max-w-screen-xl mx-auto px-4 py-8 space-y-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Tenant Leave Requests</h1>
        <p class="text-sm text-gray-500">Review, download, approve, or disapprove tenant move-out requests</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-x-auto">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Pending Leave Requests</h2>
        </div>
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Tenant Name</th>
                    <th class="px-4 py-3 text-left">Date of Vacancy</th>
                    <th class="px-4 py-3 text-center">File</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($pendingLeaveContracts as $leave)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $leave->name }}</td>
                        <td class="px-4 py-3">{{ $leave->date_vacancy }}</td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('admin.leave_contracts.download', $leave->id) }}" class="text-cyan-600 hover:underline font-medium">Download PDF</a>
                        </td>
                        <td class="px-4 py-3 text-center space-x-2">
                            <form method="POST" action="{{ route('admin.leave_contracts.approve', $leave->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold rounded-lg">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.leave_contracts.disapprove', $leave->id) }}" class="inline" onsubmit="return confirm('Disapprove and delete this leave request?')">
                                @csrf
                                <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg">Disapprove</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">No pending leave requests.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-x-auto">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Approved Leave Requests</h2>
        </div>
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Tenant Name</th>
                    <th class="px-4 py-3 text-left">Date of Vacancy</th>
                    <th class="px-4 py-3 text-center">File</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($approvedLeaveContracts as $leave)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $leave->name }}</td>
                        <td class="px-4 py-3">{{ $leave->date_vacancy }}</td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('admin.leave_contracts.download', $leave->id) }}" class="text-cyan-600 hover:underline font-medium">Download PDF</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-gray-500">No approved leave requests yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
