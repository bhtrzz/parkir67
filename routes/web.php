<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParkirController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SlotController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExportController;

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES (Marketing pages - no login required)
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'welcome'])->name('welcome');
Route::get('/home', [PageController::class, 'home'])->name('home');
Route::get('/fitur', [PageController::class, 'fitur'])->name('fitur');
Route::get('/lokasi', [PageController::class, 'lokasi'])->name('lokasi');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerProcess'])->name('register.process');

Route::get('/admin/login', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| PUBLIC PARKIR FLOW
|--------------------------------------------------------------------------
*/
Route::get('/parkir', [PageController::class, 'parkir'])->name('parkir');
Route::post('/parkir/mulai', [ParkirController::class, 'mulai'])->name('parkir.mulai');
Route::post('/parkir/selesai', [ParkirController::class, 'selesai'])->name('parkir.selesai');
Route::get('/parkir/receipt/{id}', [ParkirController::class, 'receipt'])->name('parkir.receipt');
Route::get('/parkir/receipt/{id}/pdf', [ParkirController::class, 'receiptPdf'])->name('parkir.receipt.pdf');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', App\Http\Middleware\IsAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/parkirs', [ParkirController::class, 'index'])->name('parkirs');
        Route::get('/parkirs/{id}', [ParkirController::class, 'show'])->name('parkirs.show');
        Route::post('/parkirs/{id}/mark-paid', [ParkirController::class, 'markPaid'])->name('parkirs.mark_paid');
        Route::delete('/parkirs/{id}', [ParkirController::class, 'destroy'])->name('parkirs.destroy');
        Route::get('/parkirs/{id}/receipt', [ParkirController::class, 'receipt'])->name('parkirs.receipt');
        Route::get('/parkirs/{id}/receipt/pdf', [ParkirController::class, 'receiptPdf'])->name('parkirs.receipt.pdf');

        Route::get('/slots', [SlotController::class, 'index'])->name('slots.index');
        Route::get('/slots/create', [SlotController::class, 'create'])->name('slots.create');
        Route::post('/slots', [SlotController::class, 'store'])->name('slots.store');
        Route::get('/slots/{id}/edit', [SlotController::class, 'edit'])->name('slots.edit');
        Route::put('/slots/{id}', [SlotController::class, 'update'])->name('slots.update');
        Route::delete('/slots/{id}', [SlotController::class, 'destroy'])->name('slots.destroy');

        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit_logs');
        Route::get('/audit-logs/{id}', [AuditLogController::class, 'show'])->name('audit_logs.show');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
        Route::post('/users/{id}/toggle-admin', [UserController::class, 'toggleAdmin'])->name('users.toggle_admin');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/reports', [ExportController::class, 'showPrintPreview'])->name('reports.index');
        Route::get('/reports/preview', [ExportController::class, 'showPrintPreview'])->name('reports.preview');
        Route::get('/export/csv', [ExportController::class, 'exportCSV'])->name('export.csv');
    });
