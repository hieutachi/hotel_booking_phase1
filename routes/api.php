<?php

use App\Http\Controllers\Api\HotelApiController;
use App\Http\Controllers\Api\BookingApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // Public API
    Route::get('/hotels', [HotelApiController::class, 'index']);
    Route::get('/hotels/search', [HotelApiController::class, 'search']);
    Route::get('/hotels/{hotel}', [HotelApiController::class, 'show']);
    
    // Authenticated API
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/bookings', [BookingApiController::class, 'store']);
        Route::get('/bookings', [BookingApiController::class, 'index']);
        Route::get('/bookings/{booking}', [BookingApiController::class, 'show']);
    });
});



