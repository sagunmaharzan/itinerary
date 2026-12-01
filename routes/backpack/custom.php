<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'admin',
    'middleware' => array_merge(
        (array) config('backpack.base.web_middleware', 'web'),
        (array) config('backpack.base.middleware_key', 'admin')
    ),
], function () {
    Route::crud('user', \App\Http\Controllers\Admin\UserCrudController::class);
    Route::crud('itinerary-item', \App\Http\Controllers\Admin\ItineraryItemCrudController::class);
    Route::crud('category', \App\Http\Controllers\Admin\CategoryCrudController::class);
    Route::crud('destination', \App\Http\Controllers\Admin\DestinationCrudController::class);
    Route::crud('tour-package', \App\Http\Controllers\Admin\TourPackageCrudController::class);
    Route::crud('itinerary', \App\Http\Controllers\Admin\ItineraryCrudController::class);
    Route::crud('booking', \App\Http\Controllers\Admin\BookingCrudController::class);
}); 

