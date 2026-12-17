@extends('layouts.app')

@section('title', 'Pending Contracts')

@section('content')
<div class="max-w-screen-xl mx-auto px-4 py-8 space-y-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Pending Contracts</h1>
        <p class="text-sm text-gray-500">Review, download, approve, or disapprove submitted tenant contracts</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-x-auto">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Awaiting Approval</h2>
        </div>
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3 text-left">Date Issued</th>
                    <th class="px-4 py-3 text-left">Date Expired</th>
                    <th class="px-4 py-3 text-center">File</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($pendingContracts as $contract)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $contract->name }}</td>
                        <td class="px-4 py-3">{{ $contract->date_issued }}</td>
                        <td class="px-4 py-3">{{ $contract->date_expired }}</td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('pending-contracts.download', $contract->id) }}" class="text-cyan-600 hover:underline font-medium">Download PDF</a>
                        </td>
                        <td class="px-4 py-3 text-center space-x-2">
                            <form method="POST" action="{{ route('pending-contracts.approve', $contract->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold rounded-lg">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('pending-contracts.disapprove', $contract->id) }}" class="inline" onsubmit="return confirm('Disapprove and delete this contract?')">
                                @csrf
                                <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg">Disapprove</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No pending contracts.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-x-auto">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Approved Contracts</h2>
        </div>
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3 text-left">Date Issued</th>
                    <th class="px-4 py-3 text-left">Date Expired</th>
                    <th class="px-4 py-3 text-center">File</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($approvedContracts as $contract)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $contract->name }}</td>
                        <td class="px-4 py-3">{{ $contract->date_issued }}</td>
                        <td class="px-4 py-3">{{ $contract->date_expired }}</td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('pending-contracts.download', $contract->id) }}" class="text-cyan-600 hover:underline font-medium">Download PDF</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">No approved contracts yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
