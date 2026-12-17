@extends('layouts.app')

@section('title', 'Request to Leave')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 space-y-8">
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-1">Request to Leave</h1>
        <p class="text-sm text-gray-500 mb-6">Submit your leave / move-out notice (PDF, max 10MB).</p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('leave_contracts.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Tenant Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            <div>
                <label for="date_vacancy" class="block text-sm font-medium text-gray-700 mb-1">Date of Vacancy</label>
                <input id="date_vacancy" type="date" name="date_vacancy" value="{{ old('date_vacancy') }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            <div>
                <label for="file" class="block text-sm font-medium text-gray-700 mb-1">Leave Request PDF</label>
                <input id="file" type="file" name="file" accept="application/pdf" required
                    class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100">
            </div>

            <button type="submit" class="px-5 py-2.5 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-lg transition-colors">
                Submit Leave Request
            </button>
        </form>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-x-auto">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Submitted Leave Requests</h2>
        </div>
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3 text-left">Date of Vacancy</th>
                    <th class="px-4 py-3 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($contracts as $contract)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $contract->name }}</td>
                        <td class="px-4 py-3">{{ $contract->date_vacancy }}</td>
                        <td class="px-4 py-3 text-center">
                            @if ($contract->is_approved)
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-700">Approved</span>
                            @else
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">Pending</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-gray-500">No leave requests submitted yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
