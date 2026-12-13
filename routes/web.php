
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;

// Public pages
Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/bikes', [PageController::class, 'bikes'])->name('bikes');

// Authentication pages and actions
Route::get('/account', [PageController::class, 'account'])
    ->middleware('guest')
    ->name('account');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest')
    ->name('register');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Customer booking routes
Route::middleware('auth')->group(function () {

    // Open the booking form for a selected bike
    Route::get('/bikes/{bikeId}/book', [BookingController::class, 'create'])
        ->name('bookings.create');

    // Submit a bike booking
    Route::post('/bookings', [BookingController::class, 'store'])
        ->name('bookings.store');

    // View personal booking history
    Route::get('/my-bookings', [BookingController::class, 'index'])
        ->name('bookings.index');

});
