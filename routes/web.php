<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


// 1. Redirect Halaman Utama ke Login
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. Route Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});


// 3. Route Logout (Bisa diakses user login)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 4. Route Dashboard & Fitur (Wajib Login)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/dashboard/data', [DashboardController::class, 'data'])->name('dashboard.data');
    
    // Analytic
    Route::get('/analytic', [DashboardController::class, 'analytic'])->name('analytic');
    
    // Logs (History & Export)
    Route::get('/logs', [DashboardController::class, 'logs'])->name('logs');
    Route::get('/logs/export', [DashboardController::class, 'export'])->name('logs.export');

    // Settings (Pengaturan)
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

});