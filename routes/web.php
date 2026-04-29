<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\AuthController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
// Temporary preview route for the new landing page (avoids DB while previewing)
Route::view('/landing', 'welcome')->name('landing');
Route::resource('vehicles', VehicleController::class);
Route::get('/drivers', [VehicleController::class, 'drivers'])->name('drivers.index');
Route::view('/tracker', 'tracker')->name('tracker');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
