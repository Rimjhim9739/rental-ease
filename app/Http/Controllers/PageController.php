<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    private const BIKES = [
        [
            'name' => 'Royal Enfield Classic 350',
            'category' => 'Cruiser',
            'price' => 1499,
            'location' => 'Indiranagar, Bengaluru',
            'image' => 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1200&q=85',
            'alt' => 'Classic motorcycle parked outdoors',
            'badge' => 'Rider favourite',
        ],
        [
            'name' => 'KTM Duke 390',
            'category' => 'Street',
            'price' => 1899,
            'location' => 'Koramangala, Bengaluru',
            'image' => 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=1200&q=85',
            'alt' => 'Sport motorcycle ready for a city ride',
            'badge' => 'Great for the city',
        ],
        [
            'name' => 'Honda CB350 H’ness',
            'category' => 'Classic',
            'price' => 1599,
            'location' => 'Jubilee Hills, Hyderabad',
            'image' => 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1200&q=85&sat=-35',
            'alt' => 'Vintage style motorcycle on a quiet road',
            'badge' => 'Weekend pick',
        ],
        [
            'name' => 'Honda Activa 6G',
            'category' => 'Scooter',
            'price' => 699,
            'location' => 'Bandra West, Mumbai',
            'image' => 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=1200&q=85&sat=-45',
            'alt' => 'Easy-to-ride two wheeler for getting around town',
            'badge' => 'Easy rider',
        ],
    ];

    public function home(): View
    {
        return view('pages.home', [
            'featuredBikes' => array_slice(self::BIKES, 0, 3),
        ]);
    }

    public function bikes(): View
    {
        return view('pages.bikes', [
            'bikes' => self::BIKES,
        ]);
    }

    public function account(): View
    {
        return view('pages.account');
    }
}
