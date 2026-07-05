<?php

namespace App\Http\Controllers;

use App\Models\PermanentTeacher;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PermanentTeacherController extends Controller
{
    // Roles defined as class constant — avoids global constant conflicts
    private const ROLES = ['Teacher', 'Staff'];

    // Dashboard — list all permanent teachers/staff
    public function index()
    {
        $teachers      = PermanentTeacher::orderBy('name')->get();
        $total         = $teachers->count();
        $eligibleCount = $teachers->filter(fn($t) => $t->canIncreaseGrade())->count();
        $maxGrade      = $teachers->filter(fn($t) => $t->grade >= 8)->count();

        return view('permanent.index', compact('teachers', 'total', 'eligibleCount', 'maxGrade'));
    }

    // Show create form
    public function create()
    {
        $roles = self::ROLES;
        return view('permanent.create', compact('roles'));
    }

    // Store new permanent teacher
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'role'       => ['required', 'in:Teacher,Staff'],
            'start_date' => ['required', 'date'],
        ]);

        $teacher = PermanentTeacher::create([
            'name'       => $validated['name'],
            'role'       => $validated['role'],
            'start_date' => Carbon::parse($validated['start_date']),
            'grade'      => 0,
        ]);

        return redirect()->route('permanent.index')
            ->with('success', "\"{$teacher->name}\" added successfully at Grade 0.");
    }

    // Show detail page
    public function show(int $id)
    {
        $teacher = PermanentTeacher::findOrFail($id);
        $roles   = self::ROLES;
        return view('permanent.show', compact('teacher', 'roles'));
    }

    // Show edit form
    public function edit(int $id)
    {
        $teacher = PermanentTeacher::findOrFail($id);
        $roles   = self::ROLES;
        return view('permanent.edit', compact('teacher', 'roles'));
    }

    // Update teacher info
    public function update(Request $request, int $id)
    {
        $teacher = PermanentTeacher::findOrFail($id);

        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'role'       => ['required', 'in:Teacher,Staff'],
            'start_date' => ['required', 'date'],
        ]);

        $teacher->update($validated);

        return redirect()->route('permanent.show', $id)
            ->with('success', "Teacher \"{$teacher->name}\" updated successfully.");
    }

    // Delete teacher
    public function destroy(int $id)
    {
        $teacher = PermanentTeacher::findOrFail($id);
        $name    = $teacher->name;
        $teacher->delete();

        return redirect()->route('permanent.index')
            ->with('success', "\"{$name}\" deleted.");
    }

    // Increase grade to match years served (CAO confirms)
    public function increaseGrade(int $id)
    {
        $teacher = PermanentTeacher::findOrFail($id);

        if ($teacher->grade >= 8) {
            return redirect()->back()
                ->with('error', 'Maximum grade 8 already reached.');
        }

        if (! $teacher->canIncreaseGrade()) {
            $days = $teacher->daysUntilEligible();
            return redirect()->back()
                ->with('error', "Not eligible yet. {$days} day(s) remaining until next grade increase.");
        }

        $newGrade = $teacher->expectedGrade();

        $teacher->update([
            'grade'               => $newGrade,
            'last_grade_increase' => Carbon::today(),
        ]);

        return redirect()->back()
            ->with('success', "Grade updated to {$newGrade} for \"{$teacher->name}\".");
    }
}