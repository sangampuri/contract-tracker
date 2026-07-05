@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    {{-- ── Summary Cards ─────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        {{-- Total Teachers --}}
        <div class="bg-white border-l-4 border-blue-500 shadow rounded-lg p-5">
            <p class="text-gray-500 text-xs uppercase tracking-wide font-semibold">Total Teachers</p>
            <p class="text-4xl font-bold text-gray-800 mt-2">{{ $total }}</p>
            <p class="text-blue-400 text-2xl mt-1">👩‍🏫</p>
        </div>

        {{-- Expiring Soon --}}
        <div class="bg-white border-l-4 border-yellow-500 shadow rounded-lg p-5">
            <p class="text-gray-500 text-xs uppercase tracking-wide font-semibold">Expiring Soon</p>
            <p class="text-4xl font-bold text-gray-800 mt-2">{{ $expiringSoon }}</p>
            <p class="text-yellow-400 text-2xl mt-1">⚠️</p>
        </div>

        {{-- Expired --}}
        <div class="bg-white border-l-4 border-red-500 shadow rounded-lg p-5">
            <p class="text-gray-500 text-xs uppercase tracking-wide font-semibold">Expired Contracts</p>
            <p class="text-4xl font-bold text-gray-800 mt-2">{{ $expired }}</p>
            <p class="text-red-400 text-2xl mt-1">❌</p>
        </div>

    </div>

    {{-- ── Teachers Table ──────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-xl shadow p-6">

        {{-- Table Header --}}
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-800">All Teachers</h2>
            <a href="{{ route('teachers.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-medium transition duration-150">
                + Add Teacher
            </a>
        </div>

        @if($teachers->isEmpty())
            {{-- Empty State --}}
            <div class="text-center py-16 text-gray-400">
                <p class="text-lg mb-3">No teachers added yet.</p>
                <a href="{{ route('teachers.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition duration-150">
                    Add First Teacher
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Department</th>
                            <th class="px-4 py-3">Contract End Date</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($teachers as $teacher)
                            @php
                                $contract = $teacher->currentContract();
                                $status   = $contract ? $contract->status : null;

                                $rowClass = match($status) {
                                    'expired'       => 'bg-red-50 border-l-4 border-red-500',
                                    'expiring_soon' => 'bg-yellow-50 border-l-4 border-yellow-500',
                                    default         => 'bg-white',
                                };
                            @endphp
                            <tr class="{{ $rowClass }}">
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $teacher->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $teacher->department }}</td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ $contract ? $contract->end_date->format('M d, Y') : '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    @if($status === 'active')
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm font-medium">Active</span>
                                    @elseif($status === 'expiring_soon')
                                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-sm font-medium">Expiring Soon</span>
                                    @elseif($status === 'expired')
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-sm font-medium">Expired</span>
                                    @else
                                        <span class="text-gray-400 text-sm">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('teachers.show', $teacher->id) }}"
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