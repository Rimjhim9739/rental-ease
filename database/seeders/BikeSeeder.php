<?php

namespace Database\Seeders;

use App\Models\Bike;
use Illuminate\Database\Seeder;

class BikeSeeder extends Seeder
{
    public function run(): void
    {
        $bikes = [
            [
                'name' => 'Royal Enfield Classic 350',
                'brand' => 'Royal Enfield',
                'category' => 'Cruiser',
                'registration_number' => 'KA01AB1001',
                'description' => 'A comfortable classic motorcycle for city rides and weekend trips.',
                'price_per_day' => 1499,
                'location' => 'Indiranagar, Bengaluru',
                'image_url' => 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1200&q=85',
                'is_available' => true,
            ],
            [
                'name' => 'KTM Duke 390',
                'brand' => 'KTM',
                'category' => 'Street',
                'registration_number' => 'KA03CD2002',
                'description' => 'A sporty motorcycle suitable for city commuting.',
                'price_per_day' => 1899,
                'location' => 'Koramangala, Bengaluru',
                'image_url' => 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=1200&q=85',
                'is_available' => true,
            ],
            [
                'name' => 'Honda CB350 Hness',
                'brand' => 'Honda',
                'category' => 'Classic',
                'registration_number' => 'KA05EF3003',
                'description' => 'A stylish classic motorcycle for relaxed rides.',
                'price_per_day' => 1599,
                'location' => 'Jubilee Hills, Hyderabad',
                'image_url' => 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1200&q=85&sat=-35',
                'is_available' => true,
            ],
            [
                'name' => 'Honda Activa 6G',
                'brand' => 'Honda',
                'category' => 'Scooter',
                'registration_number' => 'KA51GH4004',
                'description' => 'An easy-to-ride scooter for everyday travel.',
                'price_per_day' => 699,
                'location' => 'Bandra West, Mumbai',
                'image_url' => 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=1200&q=85&sat=-45',
                'is_available' => true,
            ],
        ];

        foreach ($bikes as $bike) {
            Bike::updateOrCreate(
                ['registration_number' => $bike['registration_number']],
                $bike
            );
        }
    }
}
