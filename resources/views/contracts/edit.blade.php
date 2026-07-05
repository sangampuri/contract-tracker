@extends('layouts.app')

@section('title', 'Edit Contract')
@section('page-title', 'Edit Contract')

@section('content')
<div class="bg-white rounded-xl shadow p-8 max-w-lg mx-auto">
    <h2 class="text-xl font-semibold text-gray-800 mb-2">Edit Contract</h2>
    <p class="text-gray-500 text-sm mb-6">Teacher: <strong>{{ $contract->teacher->name }}</strong></p>

    <form method="POST" action="{{ route('contracts.update', $contract->id) }}" class="space-y-5">
        @csrf

        {{-- Start Date --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Start Date <span class="text-red-500">*</span></label>
            <input type="date" name="start_date" id="start_date"
                value="{{ old('start_date', $contract->start_date->format('Y-m-d')) }}"
                onchange="autoFillEndDate(this.value)"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       @error('start_date') border-red-400 @enderror">
            @error('start_date')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- End Date — auto-filled via JS, can still be manually overridden --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                End Date <span class="text-red-500">*</span>
                <span class="text-gray-400 text-xs font-normal ml-1">(auto-set to +6 months)</span>
            </label>
            <input type="date" name="end_date" id="end_date"
                value="{{ old('end_date', $contract->end_date->format('Y-m-d')) }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       @error('end_date') border-red-400 @enderror">
            @error('end_date')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition duration-150">
                Save Changes
            </button>
            <a href="{{ route('teachers.show', $contract->teacher_id) }}"
               class="text-gray-500 hover:text-gray-700 text-sm">Cancel</a>
        </div>
    </form>
</div>
<script>
function autoFillEndDate(startVal) {
    if (!startVal) return;
    const start = new Date(startVal);
    start.setMonth(start.getMonth() + 6);
    const y = start.getFullYear();
    const m = String(start.getMonth() + 1).padStart(2, '0');
    const d = String(start.getDate()).padStart(2, '0');
    document.getElementById('end_date').value = `${y}-${m}-${d}`;
}
</script>
@endsection