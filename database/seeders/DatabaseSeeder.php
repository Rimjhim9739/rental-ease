<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BikeSeeder::class,
        ]);

        // Admin account, configured with ADMIN_EMAIL / ADMIN_PASSWORD.
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if ($email && $password) {
            $admin = User::firstOrNew(['email' => $email]);
            $admin->name = $admin->name ?: 'Admin';
            $admin->password = $password;
            $admin->role = 'admin';
            $admin->save();
        }
    }
}
