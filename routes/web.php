<?php

use App\Http\Controllers\Admin\CrewController;
use App\Http\Controllers\Admin\OwnerController;
use App\Http\Controllers\Admin\SaccoController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// Login and logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Pages for any logged-in user
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pages only the Sacco administrator can open
    Route::middleware(EnsureRole::class . ':admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('sacco', [SaccoController::class, 'edit'])->name('sacco.edit');
        Route::put('sacco', [SaccoController::class, 'update'])->name('sacco.update');

        Route::resource('owners', OwnerController::class)->only(['index', 'create', 'store']);
        Route::resource('vehicles', VehicleController::class)->only(['index', 'create', 'store']);
        Route::resource('crew', CrewController::class)->only(['index', 'create', 'store']);
    });
});
