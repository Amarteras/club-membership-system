<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MembershipSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('memberships')->insert([
            [
                'name' => 'Silver',
                'price' => 50.00,
                'description' => 'Basic membership with access to standard facilities',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Gold',
                'price' => 100.00,
                'description' => 'Premium membership with access to all facilities and priority booking',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Platinum',
                'price' => 200.00,
                'description' => 'VIP membership with exclusive access to all facilities, priority booking, and special events',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
} 