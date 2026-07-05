<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contract extends Model
{
    protected $fillable = ['teacher_id', 'start_date', 'end_date'];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    // ── Relationship ────────────────────────────────────────────────────────
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    // ── Dynamic Status Accessor ──────────────────────────────────────────────
    // Status is NEVER stored in DB — computed from end_date vs today via Carbon.
    // "expired"       → end_date already passed
    // "expiring_soon" → end_date is within exactly 1 month from today
    // "active"        → end_date more than 1 month away
    public function getStatusAttribute(): string
    {
        $today   = Carbon::today();
        $endDate = Carbon::parse($this->end_date);

        if ($endDate->isPast()) {
            return 'expired';
        }

        // Only show "Expiring Soon" if <= 1 month (31 days) remaining
        if ($endDate->lte($today->copy()->addMonth())) {
            return 'expiring_soon';
        }

        return 'active';
    }
}