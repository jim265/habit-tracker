<?php

use App\Http\Controllers\AiCoachController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Redirect welcome page to dashboard if logged in, or show welcome
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

// Scaffolded Authentication Routes
Auth::routes(['verify' => true]);

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    
    // Redirect home to dashboard
    Route::get('/home', function () {
        return redirect()->route('dashboard');
    });

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Habit Management Resource Routes (Index, Create, Store, Show, Edit, Update, Destroy)
    Route::resource('habits', HabitController::class);
    
    // Habit Custom Actions
    Route::put('habits/{habit}/archive', [HabitController::class, 'archive'])->name('habits.archive');
    Route::put('habits/{habit}/restore', [HabitController::class, 'restore'])->name('habits.restore');

    // Daily Habit Tracking
    Route::post('habits/{habit}/complete', [TrackingController::class, 'complete'])->name('habits.complete');
    Route::post('habits/{habit}/incomplete', [TrackingController::class, 'incomplete'])->name('habits.incomplete');

    // Progress & Analytics
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');

    // AI Coach
    Route::get('/ai-coach', [AiCoachController::class, 'index'])->name('ai_coach');
    Route::post('/ai-coach/analyze', [AiCoachController::class, 'analyze'])->name('ai_coach.analyze');
});
