<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Attendance\PinLogin;
use App\Livewire\Helpers\Index as HelpersIndex;
use App\Livewire\Helpers\Create as HelpersCreate;
use App\Livewire\Helpers\Edit as HelpersEdit;

// Redirect root to attendance login
Route::get('/', function () {
    return redirect()->route('attendance.pin');
});

// PIN-based attendance for helpers (no auth required)
Route::get('/attendance', PinLogin::class)->name('attendance.pin');

// Owner routes (protected)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::view('profile', 'profile')->name('profile');

    // Helper Management
    Route::get('helpers', function () {
        return view('helpers.index');
    })->name('helpers.index');
    Route::get('helpers/create', function () {
        return view('helpers.create');
    })->name('helpers.create');
    Route::get('helpers/{helper}/edit', function (\App\Models\Helper $helper) {
        return view('helpers.edit', ['helper' => $helper]);
    })->name('helpers.edit');

    // Attendance Management (placeholder routes)
    Route::get('attendances', function () {
        return view('attendances.index');
    })->name('attendances.index');

    // Salary Management (placeholder routes)
    Route::get('salaries', function () {
        return view('salaries.index');
    })->name('salaries.index');

    // Settings (placeholder route)
    Route::get('settings', function () {
        return view('settings.index');
    })->name('settings.index');
});

require __DIR__.'/auth.php';
