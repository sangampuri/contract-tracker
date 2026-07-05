<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Http\Request;

// Allowed departments — single source of truth

class TeacherController extends Controller
{
    private const DEPARTMENTS = ['BCE', 'BEE', 'BEEX'];

    // Show create form
    public function create()
    {
        $departments = self::DEPARTMENTS;
        return view('teachers.create', compact('departments'));
    }

    // Store new teacher + first contract
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'department' => ['required', 'in:BCE,BEE,BEEX'],
            'start_date' => ['required', 'date'],
        ]);

        $teacher = Teacher::create([
            'name'       => $validated['name'],
            'department' => $validated['department'],
            'level'      => 1,
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        Contract::create([
            'teacher_id' => $teacher->id,
            'start_date' => $startDate,
            'end_date'   => $startDate->copy()->addMonths(6),
        ]);

        return redirect('/temp-teachers')
            ->with('success', "Teacher \"{$teacher->name}\" added successfully.");
    }

    // Teacher detail page
    public function show(int $id)
    {
        $teacher = Teacher::with(['contracts' => function ($q) {
            $q->orderByDesc('start_date');
        }])->findOrFail($id);

        $departments = self::DEPARTMENTS;
        return view('teachers.show', compact('teacher', 'departments'));
    }

    // Show edit form
    public function edit(int $id)
    {
        $teacher     = Teacher::findOrFail($id);
        $departments = self::DEPARTMENTS;
        return view('teachers.edit', compact('teacher', 'departments'));
    }

    // Update teacher info
    public function update(Request $request, int $id)
    {
        $teacher = Teacher::findOrFail($id);

        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'department' => ['required', 'in:BCE,BEE,BEEX'],
        ]);

        $teacher->update($validated);

        return redirect()->route('teachers.show', $id)
            ->with('success', "Teacher \"{$teacher->name}\" updated successfully.");
    }

    // Delete teacher
    public function destroy(int $id)
    {
        $teacher = Teacher::findOrFail($id);
        $name    = $teacher->name;
        $teacher->delete();

        return redirect()->route('dashboard')
            ->with('success', "Teacher \"{$name}\" deleted.");
    }
}