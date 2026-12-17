@extends('layouts.app')

@section('title', 'Upload Contract')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Upload Contract</h1>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('contracts.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Tenant / Contract Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="date_issued" class="block text-sm font-medium text-gray-700 mb-1">Date Issued</label>
                    <input id="date_issued" type="date" name="date_issued" value="{{ old('date_issued') }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                </div>
                <div>
                    <label for="date_expired" class="block text-sm font-medium text-gray-700 mb-1">Date Expired</label>
                    <input id="date_expired" type="date" name="date_expired" value="{{ old('date_expired') }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                </div>
            </div>

            <div>
                <label for="file" class="block text-sm font-medium text-gray-700 mb-1">Contract PDF</label>
                <input id="file" type="file" name="file" accept="application/pdf" required
                    class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('contracts.index') }}" class="text-sm text-gray-600 hover:underline">Back</a>
                <button type="submit" class="px-5 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-lg">
                    Upload Contract
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
