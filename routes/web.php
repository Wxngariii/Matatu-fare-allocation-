<?php

use App\Http\Controllers\Admin\CrewController;
use App\Http\Controllers\Admin\FeeRuleController;
use App\Http\Controllers\Admin\HeldMessageController;
use App\Http\Controllers\Admin\LedgerController;
use App\Http\Controllers\Admin\OwnerController;
use App\Http\Controllers\Admin\PaymentSimulatorController;
use App\Http\Controllers\Admin\SaccoController;
use App\Http\Controllers\Admin\SettlementController as AdminSettlementController;
use App\Http\Controllers\Admin\StatementController as AdminStatementController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Owner\LedgerController as OwnerLedgerController;
use App\Http\Controllers\Owner\SettlementController as OwnerSettlementController;
use App\Http\Controllers\Owner\StatementController as OwnerStatementController;
use App\Http\Controllers\VehicleCardController;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\PreventBackHistory;
use Illuminate\Support\Facades\Route;

// Visitors see the home page, logged-in users go straight to their dashboard
Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('landing'))->name('home');

// Login and logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware(['guest', PreventBackHistory::class]);
Route::post('/login', [AuthController::class, 'login'])->middleware(['guest', PreventBackHistory::class]);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware(['auth', PreventBackHistory::class]);

// Pages for any logged-in user
Route::middleware(['auth', PreventBackHistory::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/vehicles/{vehicle}/card', [VehicleCardController::class, 'show'])->name('vehicles.card');

    // Pages only the Sacco administrator can open
    Route::middleware(EnsureRole::class . ':admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('sacco', [SaccoController::class, 'edit'])->name('sacco.edit');
        Route::put('sacco', [SaccoController::class, 'update'])->name('sacco.update');

        Route::resource('owners', OwnerController::class)->only(['index', 'create', 'store']);
        Route::resource('vehicles', VehicleController::class)->only(['index', 'create', 'store']);
        Route::resource('crew', CrewController::class)->only(['index', 'create', 'store']);

        // Prototype 2: fee rules, simulated payments, held messages and the ledger
        Route::resource('fee-rules', FeeRuleController::class)->only(['index', 'create', 'store']);
        Route::post('fee-rules/{feeRule}/end', [FeeRuleController::class, 'end'])->name('fee-rules.end');

        Route::get('payments/simulate', [PaymentSimulatorController::class, 'create'])->name('payments.create');
        Route::post('payments/simulate', [PaymentSimulatorController::class, 'store'])->name('payments.store');
        Route::post('payments/generate', [PaymentSimulatorController::class, 'generate'])->name('payments.generate');

        Route::get('held-messages', [HeldMessageController::class, 'index'])->name('held.index');
        Route::post('held-messages/{heldMessage}/assign', [HeldMessageController::class, 'assign'])->name('held.assign');
        Route::post('held-messages/{heldMessage}/dismiss', [HeldMessageController::class, 'dismiss'])->name('held.dismiss');

        Route::get('ledger', [LedgerController::class, 'index'])->name('ledger.index');

        // Prototype 3: statements and settlements
        Route::get('statements', [AdminStatementController::class, 'index'])->name('statements.index');
        Route::post('statements/generate', [AdminStatementController::class, 'generate'])->name('statements.generate');

        Route::get('settlements', [AdminSettlementController::class, 'index'])->name('settlements.index');
        Route::post('settlements/{settlement}/confirm', [AdminSettlementController::class, 'confirm'])->name('settlements.confirm');
        Route::post('settlements/{settlement}/reject', [AdminSettlementController::class, 'reject'])->name('settlements.reject');
    });

    // Pages only owners can open
    Route::middleware(EnsureRole::class . ':owner')->prefix('owner')->name('owner.')->group(function () {
        Route::get('ledger', [OwnerLedgerController::class, 'index'])->name('ledger');
        Route::get('statements', [OwnerStatementController::class, 'index'])->name('statements');
        Route::post('statements/{statement}/settle', [OwnerSettlementController::class, 'store'])->name('settlements.store');
    });
});
