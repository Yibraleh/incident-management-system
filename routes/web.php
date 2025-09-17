<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProblemController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminUserController;
//use App\Http\Controllers\IncidentController;
//use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdminReportController;

// Public route (welcome page)
Route::get('/', function () {
    return view('welcome');
});

// Default dashboard (not used directly anymore, just fallback)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Role-based dashboards and routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Admin Dashboard
    Route::get('/admin/dashboard', [AdminReportController::class, 'dashboard'])
        ->name('admin.dashboard');

    // Admin Reports
    Route::get('/admin/reports', [AdminReportController::class, 'index'])
        ->name('admin.reports');
    // All Problems Report
     Route::get('/admin/all-problems', [AdminReportController::class, 'allproblem'])
        ->name('admin.allProblems');


// Admin approval dashboard
Route::get('/admin/pending-users', [AdminReportController::class, 'pendingUsers'])->name('admin.pendingUsers');

// Approve or reject users
Route::post('/admin/approve-user/{id}', [AdminReportController::class, 'approveUser'])->name('admin.approveUser');
Route::post('/admin/reject-user/{id}', [AdminReportController::class, 'rejectUser'])->name('admin.rejectUser');


// New routes for managing existing users
Route::get('/admin/users', [AdminReportController::class, 'manageUsers'])->name('admin.manageUsers');
Route::delete('/admin/users/{id}', [AdminReportController::class, 'deleteUser'])->name('admin.deleteUser');

    // IT Dashboard
    Route::get('/it/dashboard', function () {
        return view('it.dashboard', compact('problems'));
    })->name('it.dashboard');

    // Employee Dashboard
    Route::get('/employee/dashboard', function () {
        return view('employee.dashboard');
    })->name('employee.dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
      
    
   // Waiting page after registration
Route::get('/waiting', function () {
    return view('waiting');
})->name('waiting.page');

});






// Problem reporting routes (accessible to employees)
Route::post('/problems', [ProblemController::class, 'store'])->name('problems.store');
Route::get('/it-dashboard', [ProblemController::class, 'index'])->name('problems.index');

// IT-specific routes
Route::middleware(['auth'])->group(function () {
    // Show all problems to IT
    Route::get('/it-dashboard', [ProblemController::class, 'index'])->name('it.dashboard');
    // Update problem status
    Route::post('/problems/{id}/status/{status}', [ProblemController::class, 'updateStatus'])->name('problems.updateStatus');
});

// Status updates by IT
Route::post('/problems/{id}/progress', [ProblemController::class, 'markInProgress'])->name('problems.progress');
Route::post('/problems/{id}/resolve', [ProblemController::class, 'markResolved'])->name('problems.resolve');




Route::get('/waiting', function () {
    return view('waiting'); // tells user they are pending approval
})->name('waiting.page');

Route::get('/blocked', function () {
    return view('blocked'); // tells user they are rejected
})->name('blocked.page');











require __DIR__.'/auth.php';
