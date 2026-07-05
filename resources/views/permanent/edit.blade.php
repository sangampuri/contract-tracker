@extends('layouts.app')

@section('title', 'Edit Permanent Teacher / Staff')
@section('page-title', 'Edit Permanent Teacher / Staff')

@section('content')
<div class="bg-white rounded-xl shadow p-8 max-w-lg mx-auto">
    <h2 class="text-xl font-semibold text-gray-800 mb-6">Edit — {{ $teacher->name }}</h2>

    <form method="POST" action="{{ route('permanent.update', $teacher->id) }}" class="space-y-5">
        @csrf

        {{-- Name --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $teacher->name) }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       @error('name') border-red-400 @enderror">
            @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Role --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Role <span class="text-red-500">*</span></label>
            <select name="role"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       @error('role') border-red-400 @enderror">
                @foreach($roles as $role)
                    <option value="{{ $role }}" {{ old('role', $teacher->role) === $role ? 'selected' : '' }}>{{ $role }}</option>
                @endforeach
            </select>
            @error('role')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Start Date --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Contract Start Date <span class="text-red-500">*</span></label>
            <input type="date" name="start_date" value="{{ old('start_date', $teacher->start_date->format('Y-m-d')) }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       @error('start_date') border-red-400 @enderror">
            <p class="text-gray-400 text-xs mt-1">⚠️ Changing this affects grade-increase eligibility timing.</p>
            @error('start_date')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Grade (read-only display, not editable here) --}}
        <div class="bg-gray-50 rounded-lg p-3">
            <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold">Current Grade</p>
            <p class="text-gray-800 font-medium mt-1">
                Grade {{ $teacher->grade }}
                <span class="text-gray-400 text-xs font-normal ml-1">(use "Increase Grade" button on detail page to change)</span>
            </p>
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition duration-150">
                Save Changes
            </button>
            <a href="{{ route('permanent.show', $teacher->id) }}" class="text-gray-500 hover:text-gray-700 text-sm">Cancel</a>
        </div>
    </form>
</div>
@endsection