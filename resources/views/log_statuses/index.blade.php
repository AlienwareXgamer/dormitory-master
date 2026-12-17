@extends('layouts.app')

@section('title', 'Log Statuses')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Log Statuses</h1>
            <p class="text-sm text-gray-500">Manage dormitory log status categories</p>
        </div>
        <a href="{{ route('log-statuses.create') }}" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-lg">
            + Add Status
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Description</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($logStatuses as $logStatus)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $logStatus->status }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $logStatus->description ?? '—' }}</td>
                        <td class="px-4 py-3 text-center space-x-2">
                            <a href="{{ route('log-statuses.edit', $logStatus) }}" class="text-blue-600 hover:underline font-medium">Edit</a>
                            <form method="POST" action="{{ route('log-statuses.destroy', $logStatus) }}" class="inline" onsubmit="return confirm('Delete this log status?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-gray-500">No log statuses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
