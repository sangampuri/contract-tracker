<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\PermanentTeacherController;
use Illuminate\Support\Facades\Route;

// ── Auth ─────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Protected ────────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::get('/', fn() => redirect('/temp-teachers'));

    // Dashboard
    Route::get('/temp-teachers', [DashboardController::class, 'index'])->name('dashboard');

    // Teachers — full CRUD
    Route::get('/teachers/create',          [TeacherController::class, 'create'])->name('teachers.create');
    Route::post('/teachers',                [TeacherController::class, 'store'])->name('teachers.store');
    Route::get('/teachers/{id}',            [TeacherController::class, 'show'])->name('teachers.show');
    Route::get('/teachers/{id}/edit',       [TeacherController::class, 'edit'])->name('teachers.edit');
    Route::post('/teachers/{id}/update',    [TeacherController::class, 'update'])->name('teachers.update');
    Route::post('/teachers/{id}/delete',    [TeacherController::class, 'destroy'])->name('teachers.destroy');


    // Contracts
    Route::post('/teachers/{id}/renew',         [ContractController::class, 'renew'])->name('contracts.renew');
    Route::get('/contracts/{contractId}/edit',   [ContractController::class, 'edit'])->name('contracts.edit');
    Route::post('/contracts/{contractId}/update',[ContractController::class, 'update'])->name('contracts.update');
    Route::post('/contracts/{contractId}/delete',[ContractController::class, 'destroy'])->name('contracts.destroy');

    // Permanent Teachers & Staff
    Route::get('/permanent-teachers',                  [PermanentTeacherController::class, 'index'])->name('permanent.index');
    Route::get('/permanent-teachers/create',           [PermanentTeacherController::class, 'create'])->name('permanent.create');
    Route::post('/permanent-teachers',                 [PermanentTeacherController::class, 'store'])->name('permanent.store');
    Route::get('/permanent-teachers/{id}',             [PermanentTeacherController::class, 'show'])->name('permanent.show');
    Route::get('/permanent-teachers/{id}/edit',        [PermanentTeacherController::class, 'edit'])->name('permanent.edit');
    Route::post('/permanent-teachers/{id}/update',     [PermanentTeacherController::class, 'update'])->name('permanent.update');
    Route::post('/permanent-teachers/{id}/delete',     [PermanentTeacherController::class, 'destroy'])->name('permanent.destroy');
    Route::post('/permanent-teachers/{id}/increase-grade', [PermanentTeacherController::class, 'increaseGrade'])->name('permanent.increaseGrade');

});