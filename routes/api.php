<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TrackingController;
use App\Http\Controllers\VehicleController;

Route::post('/v1/update-location', [TrackingController::class, 'store']);
Route::get('/v1/vehicles', [VehicleController::class, 'apiIndex']);
Route::get('/v1/vehicles/{id}/history', [VehicleController::class, 'history']);
Route::get('/v1/vehicles/{id}/sessions', [VehicleController::class, 'sessions']);

