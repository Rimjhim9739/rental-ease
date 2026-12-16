<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminBikeController;
use App\Http\Controllers\AdminBlockedDateController;

// Public pages
Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/bikes', [PageController::class, 'bikes'])->name('bikes');

// Customer authentication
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
    Route::get('/bikes/{bikeId}/book', [BookingController::class, 'create'])
        ->name('bookings.create');

    Route::post('/bookings', [BookingController::class, 'store'])
        ->name('bookings.store');

    Route::get('/my-bookings', [BookingController::class, 'index'])
        ->name('bookings.index');
});

// Admin login routes
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])
        ->name('admin.login');

    Route::post('/admin/login', [AuthController::class, 'adminLogin'])
        ->name('admin.login.submit');
});

// Protected admin routes
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::resource('bikes', AdminBikeController::class)
            ->except(['show']);

        // Admin blocked-date management
        Route::get('/blocked-dates', [AdminBlockedDateController::class, 'index'])
            ->name('blocked-dates.index');

        Route::post('/blocked-dates', [AdminBlockedDateController::class, 'store'])
            ->name('blocked-dates.store');

        Route::delete('/blocked-dates/{blockedDate}', [AdminBlockedDateController::class, 'destroy'])
            ->name('blocked-dates.destroy');
    });
