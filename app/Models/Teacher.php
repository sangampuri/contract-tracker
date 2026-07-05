<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    protected $fillable = ['name', 'department', 'level'];

    // ── Relationships ────────────────────────────────────────────────────────
    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    // ── Current Contract ─────────────────────────────────────────────────────
    // Returns the latest contract by start_date.
    public function currentContract(): ?Contract
    {
        return $this->contracts()
                    ->orderByDesc('start_date')
                    ->first();
    }

    // ── Total Months of Service ──────────────────────────────────────────────
    // Sums service from the first contract start_date to today.
    // Returns 0 if no contracts exist.
    public function totalMonthsOfService(): int
    {
        $first = $this->contracts()
                      ->orderBy('start_date')
                      ->first();

        if (! $first) {
            return 0;
        }

        return (int) Carbon::parse($first->start_date)->diffInMonths(Carbon::today());
    }
}