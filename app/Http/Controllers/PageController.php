<?php

namespace App\Http\Controllers;

use App\Models\Bike;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    private function getBikeDetails(Bike $bike): array
    {
        return [
            'id' => $bike->id,
            'name' => $bike->name,
            'category' => $bike->category,
            'price' => $bike->price_per_day,
            'location' => $bike->location,
            'image' => $bike->image_url ?? 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1200&q=85',
            'alt' => $bike->name,
            'badge' => 'Available for rent',
        ];
    }

    public function home(): View
    {
        $bikes = Bike::where('is_available', true)
            ->latest()
            ->take(3)
            ->get();

        return view('pages.home', [
            'featuredBikes' => $bikes->map(
                fn (Bike $bike) => $this->getBikeDetails($bike)
            ),
        ]);
    }

    public function bikes(): View
    {
        $bikes = Bike::where('is_available', true)
            ->latest()
            ->get();

        return view('pages.bikes', [
            'bikes' => $bikes->map(
                fn (Bike $bike) => $this->getBikeDetails($bike)
            ),
        ]);
    }

    public function account(): View
    {
        return view('pages.account');
    }
}
