<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\ItineraryController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TourPackageController;
use App\Http\Controllers\AuthController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/packages', [TourPackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{package:slug}', [TourPackageController::class, 'show'])->name('packages.show');
Route::get('/destinations/{destination:slug}', [DestinationController::class, 'show'])->name('destinations.show');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::resource('itineraries', ItineraryController::class);
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/itineraries/{itinerary}/book', [BookingController::class, 'store'])->name('bookings.store');
});
