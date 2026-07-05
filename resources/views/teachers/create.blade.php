@extends('layouts.app')

@section('title', 'Add New Teacher')
@section('page-title', 'Add New Teacher')

@section('content')
<div class="bg-white rounded-xl shadow p-8 max-w-lg mx-auto">
    <h2 class="text-xl font-semibold text-gray-800 mb-6">Teacher Information</h2>

    <form method="POST" action="{{ route('teachers.store') }}" class="space-y-5">
        @csrf

        {{-- Name --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="name">
                Teacher Name <span class="text-red-500">*</span>
            </label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       @error('name') border-red-400 @enderror"
                placeholder="e.g. Dr. Jane Smith">
            @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Department — fixed 3 options --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="department">
                Department <span class="text-red-500">*</span>
            </label>
            <select id="department" name="department"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       @error('department') border-red-400 @enderror">
                <option value="">— Select Department —</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept }}" {{ old('department') === $dept ? 'selected' : '' }}>
                        {{ $dept }}
                    </option>
                @endforeach
            </select>
            @error('department')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Contract Start Date --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="start_date">
                Contract Start Date <span class="text-red-500">*</span>
            </label>
            <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       @error('start_date') border-red-400 @enderror">
            <p class="text-gray-400 text-xs mt-1">End date auto-set to 6 months from start.</p>
            @error('start_date')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition duration-150">
                Add Teacher
            </button>
            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700 text-sm">Cancel</a>
        </div>
    </form>
</div>
@endsection