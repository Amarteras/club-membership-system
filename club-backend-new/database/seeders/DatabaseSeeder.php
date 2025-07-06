<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            MembershipSeeder::class,
            ProductSeeder::class,
        ]);

        // Create admin user
        if (!User::where('email', 'admin@club.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@club.com',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
                'points' => 1000,
                'monthly_bookings_reset_date' => now()->startOfMonth()
            ]);
        }

        // Create test user
        if (!User::where('email', 'test@example.com')->exists()) {
            User::create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'points' => 500,
                'monthly_bookings_reset_date' => now()->startOfMonth()
            ]);
        }
    }
}
