<?php

namespace App\Http\Controllers;

use App\Models\Bike;
use App\Models\Booking;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'totalBikes' => Bike::count(),
            'availableBikes' => Bike::where('is_available', true)->count(),
            'totalBookings' => Booking::count(),
            'pendingBookings' => Booking::where('status', 'pending')->count(),
            'recentBookings' => Booking::with(['user', 'bike'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
