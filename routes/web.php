<?php

use App\Http\Controllers\ComplaintCategoryController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Tiket Keluhan (Urutan create wajib di atas {complaint})
    Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');

    Route::middleware('permission:complaints.create')->group(function () {
        Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
    });

    Route::get('/complaints/{complaint}', [ComplaintController::class, 'show'])->name('complaints.show');
    Route::get('/complaints/{complaint}/edit', [ComplaintController::class, 'edit'])->name('complaints.edit');
    Route::put('/complaints/{complaint}', [ComplaintController::class, 'update'])->name('complaints.update');

    Route::post('/complaints/{complaint}/assign', [ComplaintController::class, 'assign'])
        ->middleware('permission:complaints.assign')
        ->name('complaints.assign');

    Route::post('/complaints/{complaint}/status', [ComplaintController::class, 'updateStatus'])
        ->middleware('permission:complaints.update_status')
        ->name('complaints.update_status');

    Route::delete('/complaints/{complaint}', [ComplaintController::class, 'destroy'])
        ->middleware('permission:complaints.delete')
        ->name('complaints.destroy');

    // Pengelolaan RBAC (Role & Permission)
    Route::middleware('permission:rbac.manage')->group(function () {
        Route::resource('roles', RoleController::class)->except(['show', 'create']);
    });

    // CRUD User & Assign Role
    Route::middleware('permission:users.manage')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    // CRUD Kategori Keluhan
    Route::middleware('permission:categories.manage')->group(function () {
        Route::resource('categories', ComplaintCategoryController::class)->except(['show']);
    });

    // CRUD Unit Properti
    Route::middleware('permission:units.manage')->group(function () {
        Route::resource('units', UnitController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';
