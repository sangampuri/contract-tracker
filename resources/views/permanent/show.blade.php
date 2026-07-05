@extends('layouts.app')

@section('title', $teacher->name)
@section('page-title', $teacher->name)

@section('content')

@php
    $eligible = $teacher->canIncreaseGrade();
    $days     = $teacher->daysUntilEligible();
@endphp

{{-- ── Profile Card ────────────────────────────────────────────────────────── --}}
<div class="bg-white rounded-xl shadow p-6 mb-6">
    <div class="flex items-start justify-between flex-wrap gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $teacher->name }}</h2>
            <p class="text-gray-500 mt-1">{{ $teacher->role }}</p>
            <p class="text-gray-400 text-sm mt-1">Contract Start: {{ $teacher->start_date->format('M d, Y') }}</p>

            <div class="flex items-center gap-3 mt-3 flex-wrap">
                <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                    Grade {{ $teacher->grade }}
                </span>
                @if($teacher->grade >= 8)
                    <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium">
                        ⭐ Maximum Grade Reached
                    </span>
                @elseif($eligible)
                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                        ✅ Eligible for Grade Increase
                    </span>
                @else
                    <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm font-medium">
                        ⏳ {{ $days }} day(s) until next eligible
                    </span>
                @endif
            </div>

            @if($teacher->last_grade_increase)
                <p class="text-gray-400 text-xs mt-2">
                    Last grade increase: {{ $teacher->last_grade_increase->format('M d, Y') }}
                </p>
            @endif
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('permanent.edit', $teacher->id) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-medium transition duration-150">
                ✏️ Edit
            </a>
            <form method="POST" action="{{ route('permanent.destroy', $teacher->id) }}"
                  onsubmit="return confirm('Delete {{ $teacher->name }}?')">
                @csrf
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm font-medium transition duration-150">
                    🗑️ Delete
                </button>
            </form>
            <a href="{{ route('permanent.index') }}"
               class="text-blue-600 hover:text-blue-800 text-sm font-medium">← Back</a>
        </div>
    </div>

    {{-- Grade Increase Banner --}}
    @if($eligible && $teacher->grade < 8)
        <div class="mt-5 bg-green-50 border border-green-200 rounded-lg p-4 flex items-center justify-between flex-wrap gap-3">
            <div>
                <p class="text-green-800 font-medium">
                    🔔 Eligible for grade increase to Grade {{ $teacher->expectedGrade() }}
                </p>
                <p class="text-green-600 text-sm mt-1">
                    {{ $teacher->yearsServed() }} year(s) served — current grade {{ $teacher->grade }}
                </p>
            </div>
            <form method="POST" action="{{ route('permanent.increaseGrade', $teacher->id) }}">
                @csrf
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition duration-150">
                    Update to Grade {{ $teacher->expectedGrade() }}
                </button>
            </form>
        </div>
    @endif
</div>

{{-- ── Grade History Card ───────────────────────────────────────────────────── --}}
<div class="bg-white rounded-xl shadow p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Grade Information</h3>
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="bg-gray-50 rounded-lg p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold">Current Grade</p>
            <p class="text-3xl font-bold text-blue-700 mt-1">{{ $teacher->grade }}</p>
        </div>
        <div class="bg-gray-50 rounded-lg p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold">Expected Grade</p>
            <p class="text-3xl font-bold text-green-600 mt-1">{{ $teacher->expectedGrade() }}</p>
        </div>
        <div class="bg-gray-50 rounded-lg p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold">Years Served</p>
            <p class="text-3xl font-bold text-gray-700 mt-1">{{ $teacher->yearsServed() }}</p>
        </div>
        <div class="bg-gray-50 rounded-lg p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold">Max Grade</p>
            <p class="text-3xl font-bold text-gray-400 mt-1">8</p>
        </div>
    </div>

    {{-- Grade progress bar --}}
    <div class="mt-6">
        <div class="flex justify-between text-xs text-gray-500 mb-1">
            <span>Grade 0</span>
            <span>Grade 8</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-3">
            <div class="bg-blue-600 h-3 rounded-full transition-all duration-500"
                 style="width: {{ ($teacher->grade / 8) * 100 }}%"></div>
        </div>
        <p class="text-xs text-gray-400 mt-1 text-right">{{ $teacher->grade }}/8</p>
    </div>
</div>

@endsection