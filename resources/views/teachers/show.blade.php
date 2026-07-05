@extends('layouts.app')

@section('title', $teacher->name)
@section('page-title', $teacher->name)

@section('content')

@php
    $current = $teacher->currentContract();
    $history = $teacher->contracts;
@endphp

{{-- ── SECTION 1: Teacher Profile ────────────────────────────────────────── --}}
<div class="bg-white rounded-xl shadow p-6 mb-6">
    <div class="flex items-start justify-between flex-wrap gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $teacher->name }}</h2>
            <p class="text-gray-500 mt-1">{{ $teacher->department }}</p>
        </div>

        {{-- Action buttons --}}
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('teachers.edit', $teacher->id) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-medium transition duration-150">
                ✏️ Edit Teacher
            </a>
            <form method="POST" action="{{ route('teachers.destroy', $teacher->id) }}"
                  onsubmit="return confirm('Delete {{ $teacher->name }}? This removes all their contracts too.')">
                @csrf
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm font-medium transition duration-150">
                    🗑️ Delete Teacher
                </button>
            </form>
            <a href="{{ route('dashboard') }}"
               class="text-blue-600 hover:text-blue-800 text-sm font-medium">← Dashboard</a>
        </div>
    </div>
</div>

{{-- ── SECTION 2: Current Contract ────────────────────────────────────────── --}}
<div class="bg-white rounded-xl shadow p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Current Contract</h3>

    @if($current)
        @php $status = $current->status; @endphp
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold">Start Date</p>
                <p class="text-gray-800 font-medium mt-1">{{ $current->start_date->format('M d, Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold">End Date</p>
                <p class="text-gray-800 font-medium mt-1">{{ $current->end_date->format('M d, Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold">Status</p>
                <div class="mt-1">
                    @include('teachers._status_badge', ['status' => $status])
                </div>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-4 flex items-center justify-between flex-wrap gap-3">
            <p class="text-gray-400 text-sm">
                Renewal: <strong>{{ $current->end_date->format('M d, Y') }}</strong>
                → <strong>{{ $current->end_date->copy()->addMonths(6)->format('M d, Y') }}</strong>
            </p>
            <div class="flex gap-2">
                <a href="{{ route('contracts.edit', $current->id) }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition duration-150">
                    ✏️ Edit Dates
                </a>
                <form method="POST" action="{{ route('contracts.renew', $teacher->id) }}">
                    @csrf
                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition duration-150">
                        🔄 Renew Contract
                    </button>
                </form>
            </div>
        </div>
    @else
        <p class="text-gray-400">No contract found.</p>
    @endif
</div>

{{-- ── SECTION 3: Contract History ─────────────────────────────────────────── --}}
<div class="bg-white rounded-xl shadow p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Contract History</h3>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Start Date</th>
                    <th class="px-4 py-3">End Date</th>
                    <th class="px-4 py-3">Duration</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @if($history->count() === 0)
                    <tr><td colspan="6" class="px-4 py-4 text-center text-gray-400">No contracts.</td></tr>
                @else
                    @foreach($history as $i => $contract)
                        @php
                            $s = $contract->status;
                            $rowClass = match($s) {
                                'expired'       => 'bg-red-50 border-l-4 border-red-500',
                                'expiring_soon' => 'bg-yellow-50 border-l-4 border-yellow-500',
                                default         => 'bg-white',
                            };
                        @endphp
                        <tr class="{{ $rowClass }}">
                            <td class="px-4 py-3 text-gray-500">{{ $i + 1 }}</td>
                            <td class="px-4 py-3">{{ $contract->start_date->format('M d, Y') }}</td>
                            <td class="px-4 py-3">{{ $contract->end_date->format('M d, Y') }}</td>
                            <td class="px-4 py-3 text-gray-500">6 months</td>
                            <td class="px-4 py-3">@include('teachers._status_badge', ['status' => $s])</td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('contracts.edit', $contract->id) }}"
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs transition duration-150">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('contracts.destroy', $contract->id) }}"
                                          onsubmit="return confirm('Delete this contract?')">
                                        @csrf
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs transition duration-150">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if($history->count() === 1)
                        <tr>
                            <td colspan="6" class="px-4 py-3 text-center text-gray-400 italic text-xs">
                                No previous contracts.
                            </td>
                        </tr>
                    @endif
                @endif
            </tbody>
        </table>
    </div>
</div>

@endsection