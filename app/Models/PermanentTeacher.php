<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class PermanentTeacher extends Model
{
    protected $fillable = [
        'name',
        'role',
        'start_date',
        'grade',
        'last_grade_increase',
    ];

    protected $casts = [
        'start_date'          => 'date',
        'last_grade_increase' => 'date',
    ];

    // ── Years served since start_date ─────────────────────────────────────────
    // e.g. started 2024-01-01 → 2 years → eligible for Grade 2
    public function yearsServed(): int
    {
        return (int) Carbon::parse($this->start_date)->diffInYears(Carbon::today());
    }

    // ── Expected grade based on years served (capped at 8) ───────────────────
    public function expectedGrade(): int
    {
        return min($this->yearsServed(), 8);
    }

    // ── Can CAO increase grade? ───────────────────────────────────────────────
    // True if expected grade (from years served) is higher than current grade
    public function canIncreaseGrade(): bool
    {
        return $this->expectedGrade() > $this->grade;
    }

    // ── How many days until next grade increase is due ───────────────────────
    public function daysUntilEligible(): int
    {
        if ($this->canIncreaseGrade()) return 0;

        // Next grade increase = start_date + (current grade + 1) years
        $nextEligible = Carbon::parse($this->start_date)
            ->addYears($this->grade + 1);

        return (int) Carbon::today()->diffInDays($nextEligible);
    }
}