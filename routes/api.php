
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

// Check whether a bike is available for selected dates
Route::get('/bikes/{bikeId}/availability', [BookingController::class, 'checkAvailability'])
    ->name('api.bikes.availability');
