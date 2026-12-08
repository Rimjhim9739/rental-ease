<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/bikes', [PageController::class, 'bikes'])->name('bikes');
Route::get('/account', [PageController::class, 'account'])->name('account');
