<?php

namespace Database\Seeders;

use App\Models\Contract;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── CAO User ─────────────────────────────────────────────────────────
        User::create([
            'name'     => 'Chief Accounting Officer',
            'email'    => 'cao@university.com',
            'password' => Hash::make('admin123'),
        ]);

        // ── Sample Teachers ───────────────────────────────────────────────────

        // 1. ACTIVE contract — end date 3 months from now
        $t1 = Teacher::create(['name' => 'Dr. Ana Santos',    'department' => 'BCE',  'level' => 1]);
        Contract::create([
            'teacher_id' => $t1->id,
            'start_date' => Carbon::today()->subMonths(3),
            'end_date'   => Carbon::today()->addMonths(3),
        ]);

        // 2. EXPIRING SOON — end date 15 days from now (within 1 month)
        $t2 = Teacher::create(['name' => 'Prof. Carlos Lima', 'department' => 'BEE',  'level' => 2]);
        Contract::create([
            'teacher_id' => $t2->id,
            'start_date' => Carbon::today()->subMonths(6)->addDays(15),
            'end_date'   => Carbon::today()->addDays(15),
        ]);

        // 3. EXPIRED — end date 2 months ago
        $t3 = Teacher::create(['name' => 'Ms. Fatima Noor',   'department' => 'BEEX', 'level' => 3]);
        Contract::create([
            'teacher_id' => $t3->id,
            'start_date' => Carbon::today()->subMonths(8),
            'end_date'   => Carbon::today()->subMonths(2),
        ]);

        // 4. ELIGIBLE FOR PROMOTION — started 14 months ago, still level 1
        $t4 = Teacher::create(['name' => 'Mr. James Okafor',  'department' => 'BCE',  'level' => 1]);
        // First contract: 14 months ago → 8 months ago
        Contract::create([
            'teacher_id' => $t4->id,
            'start_date' => Carbon::today()->subMonths(14),
            'end_date'   => Carbon::today()->subMonths(8),
        ]);
        // Renewed contract: 8 months ago → 2 months ago
        Contract::create([
            'teacher_id' => $t4->id,
            'start_date' => Carbon::today()->subMonths(8),
            'end_date'   => Carbon::today()->subMonths(2),
        ]);
        // Current contract: 2 months ago → 4 months from now
        Contract::create([
            'teacher_id' => $t4->id,
            'start_date' => Carbon::today()->subMonths(2),
            'end_date'   => Carbon::today()->addMonths(4),
        ]);
    }
}