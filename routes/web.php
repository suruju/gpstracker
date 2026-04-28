<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VehicleController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('vehicles', VehicleController::class);
Route::view('/tracker', 'tracker')->name('tracker');
