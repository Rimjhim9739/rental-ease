
<?php

use Illuminate\Support\Facades\Route;
use App\Models\Bike;
use App\Http\Controllers\BookingController;

// Get all available bikes
Route::get('/bikes', function () {
    return response()->json([
        'bikes' => Bike::where('is_available', true)
            ->get([
                'id',
                'name',
                'brand',
                'category',
                'price_per_day',
                'location',
            ]),
    ]);
})->name('api.bikes.index');

// Check bike availability
Route::get('/bikes/{bikeId}/availability', [BookingController::class, 'checkAvailability'])
    ->name('api.bikes.availability');

    