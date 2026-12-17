@extends('layouts.app')

@section('title', 'Announcements')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8 space-y-8">
    <h1 class="font-display text-2xl font-bold text-slate-900">Announcements</h1>

    <form method="POST" action="{{ route('announcements.store') }}" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Title</label>
                <input type="text" name="title" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Audience</label>
                <select name="audience" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    <option value="ALL">All Residents</option>
                    <option value="FLOOR">Specific Floor</option>
                    <option value="ROOM">Specific Room</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Message</label>
            <textarea name="body" rows="3" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm"></textarea>
        </div>
        <button type="submit" class="px-5 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-xl">Publish</button>
    </form>

    <div class="space-y-4">
        @forelse ($announcements as $item)
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex items-start justify-between gap-4">
                <div>
                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-cyan-50 text-cyan-700">{{ $item->audience }}</span>
                    <h2 class="font-display font-bold text-slate-900 mt-1">{{ $item->title }}</h2>
                    <p class="text-sm text-slate-600 mt-1">{{ $item->body }}</p>
                </div>
                <form method="POST" action="{{ route('announcements.destroy', $item) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-rose-600 hover:underline font-semibold">Delete</button>
                </form>
            </div>
        @empty
            <p class="text-sm text-slate-500">No announcements yet.</p>
        @endforelse
    </div>
</div>
@endsection
