@extends('layouts.app')

@section('title', 'Permanent Teachers & Staff')
@section('page-title', 'Permanent Teachers & Staff Dashboard')

@section('content')

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white border-l-4 border-blue-500 shadow rounded-lg p-5">
            <p class="text-gray-500 text-xs uppercase tracking-wide font-semibold">Total</p>
            <p class="text-4xl font-bold text-gray-800 mt-2">{{ $total }}</p>
            <p class="text-2xl mt-1">🏛️</p>
        </div>
        <div class="bg-white border-l-4 border-green-500 shadow rounded-lg p-5">
            <p class="text-gray-500 text-xs uppercase tracking-wide font-semibold">Eligible for Grade Increase</p>
            <p class="text-4xl font-bold text-gray-800 mt-2">{{ $eligibleCount }}</p>
            <p class="text-2xl mt-1">⬆️</p>
        </div>
        <div class="bg-white border-l-4 border-purple-500 shadow rounded-lg p-5">
            <p class="text-gray-500 text-xs uppercase tracking-wide font-semibold">Max Grade Reached</p>
            <p class="text-4xl font-bold text-gray-800 mt-2">{{ $maxGrade }}</p>
            <p class="text-2xl mt-1">⭐</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-800">All Permanent Teachers & Staff</h2>
            <a href="{{ route('permanent.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-medium transition duration-150">
                + Add New
            </a>
        </div>

        @if($teachers->isEmpty())
            <div class="text-center py-16 text-gray-400">
                <p class="text-lg mb-3">No permanent teachers or staff added yet.</p>
                <a href="{{ route('permanent.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition duration-150">
                    Add First Entry
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Start Date</th>
                            <th class="px-4 py-3">Grade</th>
                            <th class="px-4 py-3">Grade Status</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($teachers as $teacher)
                            @php
                                $eligible = $teacher->canIncreaseGrade();
                                $rowClass = $eligible && $teacher->grade < 8
                                    ? 'bg-green-50 border-l-4 border-green-400'
                                    : 'bg-white';
                            @endphp
                            <tr class="{{ $rowClass }}">
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $teacher->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $teacher->role }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $teacher->start_date->format('M d, Y') }}</td>
                                <td class="px-4 py-3">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">
                                        Grade {{ $teacher->grade }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($teacher->grade >= 8)
                                        <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs font-medium">⭐ Max Grade</span>
                                    @elseif($eligible)
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">✅ Eligible</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs font-medium">
                                            {{ $teacher->daysUntilEligible() }}d remaining
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('permanent.show', $teacher->id) }}"
                                       class="bg-blue-600 hover:bg-blue-700 text-white rounded px-3 py-1 text-sm transition duration-150">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection