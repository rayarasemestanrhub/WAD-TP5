<?php

use App\Http\Controllers\WorkshopController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Models\Car;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $cars = Car::all();
    return view('dashboard', compact('cars'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Modul Booking (Semua user login)
    Route::resource('bookings', BookingController::class);

    // Modul Master Data (Khusus Admin)
    Route::middleware('role:admin')->group(function () {
        Route::resource('cars', CarController::class);
        Route::resource('drivers', DriverController::class);
        Route::resource('workshops', WorkshopController::class);
    });
});

require __DIR__.'/auth.php';