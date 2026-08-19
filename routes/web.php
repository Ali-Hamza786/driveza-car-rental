<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\CarFrontController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CarFrontController::class, 'home'])->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/cars', [CarFrontController::class, 'index'])->name('car-list');

Route::get('/cars/{car}', [CarFrontController::class, 'findCar'])->name('car-detail');

Route::middleware('auth')->group(function () {
    Route::get('/car-booking', [CarFrontController::class, 'bookCar'])->name('booking');
    Route::post('/car-booking', [CarFrontController::class, 'storeHistory']);

    Route::get('/my-account', [UserController::class, 'index'])->name('my-account');

    Route::middleware('admin')->group(function () {
        Route::resource('my-cars', CarController::class);
        Route::post('my-cars/return/{id}', [CarController::class, 'carReturned'])->name('my-cars.return');

        Route::get('booking-history', [CarController::class, 'history'])->name('history');
    });
});
