@extends('layouts.app')

@section('title', 'Edit Log Status')

@section('content')
<div class="max-w-xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Log Status</h1>

    <form method="POST" action="{{ route('log-statuses.update', $logStatus) }}" class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <input id="status" type="text" name="status" value="{{ old('status', $logStatus->status) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea id="description" name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">{{ old('description', $logStatus->description) }}</textarea>
        </div>
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('log-statuses.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
            <button type="submit" class="px-5 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-lg">Update</button>
        </div>
    </form>
</div>
@endsection
