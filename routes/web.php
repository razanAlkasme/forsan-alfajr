<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KnightLookupController;
use App\Http\Controllers\WebAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/lookup', [KnightLookupController::class, 'index'])->name('knights.lookup');

Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/mosques', [DashboardController::class, 'storeMosque'])->name('dashboard.mosques.store');
    Route::post('/dashboard/seasons', [DashboardController::class, 'storeSeason'])->name('dashboard.seasons.store');
    Route::post('/dashboard/knights', [DashboardController::class, 'storeKnight'])->name('dashboard.knights.store');
    Route::post('/dashboard/attendances', [DashboardController::class, 'recordAttendance'])->name('dashboard.attendances.store');
    Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');
});
