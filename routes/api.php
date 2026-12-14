<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\CarApiController;
use App\Http\Controllers\Api\DriverApiController;
use App\Http\Controllers\Api\BookingApiController;
use App\Http\Controllers\Api\WorkshopApiController;

// Public Endpoints (Tanpa Token)
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);

Route::get('/cars', [CarApiController::class, 'index']);
Route::get('/cars/{car}', [CarApiController::class, 'show']);

Route::get('/drivers', [DriverApiController::class, 'index']);
Route::get('/drivers/{driver}', [DriverApiController::class, 'show']);

Route::get('/workshops', [WorkshopApiController::class, 'index']);
Route::get('/workshops/{workshop}', [WorkshopApiController::class, 'show']);

Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout'])->name('logout');

    // Transaksi Booking (Customer & Admin)
    Route::apiResource('bookings', BookingApiController::class);

    // Master Data Mobil, Supir & Bengkel Mitra (Khusus Admin)
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('cars', CarApiController::class)->except(['index', 'show']);
        Route::apiResource('drivers', DriverApiController::class)->except(['index', 'show']);
        Route::apiResource('workshops', WorkshopApiController::class)->except(['index', 'show']);
    });
});