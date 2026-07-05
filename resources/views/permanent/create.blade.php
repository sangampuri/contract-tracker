@extends('layouts.app')

@section('title', 'Add Permanent Teacher / Staff')
@section('page-title', 'Add Permanent Teacher / Staff')

@section('content')
<div class="bg-white rounded-xl shadow p-8 max-w-lg mx-auto">
    <h2 class="text-xl font-semibold text-gray-800 mb-6">New Permanent Entry</h2>

    <form method="POST" action="{{ route('permanent.store') }}" class="space-y-5">
        @csrf

        {{-- Name --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       @error('name') border-red-400 @enderror"
                placeholder="e.g. Dr. Jane Smith">
            @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Role --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Role <span class="text-red-500">*</span></label>
            <select name="role"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       @error('role') border-red-400 @enderror">
                <option value="">— Select Role —</option>
                @foreach($roles as $role)
                    <option value="{{ $role }}" {{ old('role') === $role ? 'selected' : '' }}>{{ $role }}</option>
                @endforeach
            </select>
            @error('role')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Start Date --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Contract Start Date <span class="text-red-500">*</span></label>
            <input type="date" name="start_date" value="{{ old('start_date') }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       @error('start_date') border-red-400 @enderror">
            <p class="text-gray-400 text-xs mt-1">Grade starts at 0. Can increase by 1 every year.</p>
            @error('start_date')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition duration-150">
                Add Entry
            </button>
            <a href="{{ route('permanent.index') }}" class="text-gray-500 hover:text-gray-700 text-sm">Cancel</a>
        </div>
    </form>
</div>
@endsection