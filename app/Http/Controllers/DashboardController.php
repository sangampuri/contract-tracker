<?php

namespace App\Http\Controllers;

use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index()
    {
        // Eager-load contracts so we don't N+1 on currentContract()
        $teachers = Teacher::with('contracts')->get();

        // Summary counts computed from dynamic status accessor
        $total        = $teachers->count();
        $expiringSoon = 0;
        $expired      = 0;

        foreach ($teachers as $teacher) {
            $contract = $teacher->currentContract();
            if (! $contract) continue;

            $status = $contract->status; // dynamic accessor
            if ($status === 'expiring_soon') $expiringSoon++;
            if ($status === 'expired')       $expired++;
        }

        return view('dashboard.index', compact('teachers', 'total', 'expiringSoon', 'expired'));
    }
}