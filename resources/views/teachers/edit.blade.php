@extends('layouts.app')

@section('title', 'Edit Teacher')
@section('page-title', 'Edit Teacher')

@section('content')
<div class="bg-white rounded-xl shadow p-8 max-w-lg mx-auto">
    <h2 class="text-xl font-semibold text-gray-800 mb-6">Edit Teacher — {{ $teacher->name }}</h2>

    <form method="POST" action="{{ route('teachers.update', $teacher->id) }}" class="space-y-5">
        @csrf

        {{-- Name --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Teacher Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $teacher->name) }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       @error('name') border-red-400 @enderror">
            @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Department --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Department <span class="text-red-500">*</span></label>
            <select name="department"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       @error('department') border-red-400 @enderror">
                @foreach($departments as $dept)
                    <option value="{{ $dept }}" {{ old('department', $teacher->department) === $dept ? 'selected' : '' }}>
                        {{ $dept }}
                    </option>
                @endforeach
            </select>
            @error('department')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>


        <div class="flex items-center gap-4 pt-2">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition duration-150">
                Save Changes
            </button>
            <a href="{{ route('teachers.show', $teacher->id) }}" class="text-gray-500 hover:text-gray-700 text-sm">Cancel</a>
        </div>
    </form>
</div>
@endsection