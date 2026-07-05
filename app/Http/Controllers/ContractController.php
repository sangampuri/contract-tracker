<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    // Renew: new start = current end_date, new end = +6 months
    public function renew(int $teacherId)
    {
        $teacher = Teacher::findOrFail($teacherId);
        $current = $teacher->currentContract();

        if (! $current) {
            return redirect()->back()->with('error', 'No contract found to renew.');
        }

        $newStart = Carbon::parse($current->end_date);
        $newEnd   = $newStart->copy()->addMonths(6);

        Contract::create([
            'teacher_id' => $teacher->id,
            'start_date' => $newStart,
            'end_date'   => $newEnd,
        ]);

        return redirect()->back()
            ->with('success', "Contract renewed: {$newStart->format('M d, Y')} → {$newEnd->format('M d, Y')}.");
    }

    // Edit a specific contract's dates
    public function edit(int $contractId)
    {
        $contract = Contract::with('teacher')->findOrFail($contractId);
        return view('contracts.edit', compact('contract'));
    }

    // Update contract dates
    public function update(Request $request, int $contractId)
    {
        $contract = Contract::findOrFail($contractId);

        $validated = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date'   => ['required', 'date', 'after:start_date'],
        ]);

        $contract->update($validated);

        return redirect()->route('teachers.show', $contract->teacher_id)
            ->with('success', 'Contract dates updated successfully.');
    }

    // Delete a contract
    public function destroy(int $contractId)
    {
        $contract  = Contract::findOrFail($contractId);
        $teacherId = $contract->teacher_id;
        $contract->delete();

        return redirect()->route('teachers.show', $teacherId)
            ->with('success', 'Contract deleted.');
    }
}