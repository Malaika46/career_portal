<?php

// ─────────────────────────────────────────────────────────────────────────────
// STUDENT DASHBOARD ROUTES
// Add these inside your routes/web.php inside the auth middleware group
// ─────────────────────────────────────────────────────────────────────────────

use App\Http\Controllers\StudentDashboardController;

Route::middleware(['auth'])->group(function () {

    // Main dashboard
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])
        ->name('dashboard.index');

    // All bookings
    Route::get('/dashboard/bookings', [StudentDashboardController::class, 'bookings'])
        ->name('dashboard.bookings');

    // Saved careers page
    Route::get('/dashboard/saved-careers', [StudentDashboardController::class, 'savedCareers'])
        ->name('dashboard.saved-careers');

    // Save / unsave a career (POST, returns JSON or redirect)
    Route::post('/dashboard/save-career/{career}', [StudentDashboardController::class, 'toggleSave'])
        ->name('dashboard.save-career');

    // My progress page
    Route::get('/dashboard/progress', [StudentDashboardController::class, 'progress'])
        ->name('dashboard.progress');

});
