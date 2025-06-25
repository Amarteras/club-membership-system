<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Membership;

class MembershipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $memberships = [
            [
                'type' => 'silver',
                'name' => 'Silver Membership',
                'description' => 'Basic access to club facilities',
                'price' => 50.00,
                'benefits' => json_encode([
                    'Basic Facilities',
                    'Standard Support',
                    'Monthly Newsletter'
                ])
            ],
            [
                'type' => 'gold',
                'name' => 'Gold Membership',
                'description' => 'Premium access with additional benefits',
                'price' => 100.00,
                'benefits' => json_encode([
                    'All Silver Benefits',
                    'Priority Support',
                    'Exclusive Events',
                    'Discount on Products'
                ])
            ],
            [
                'type' => 'platinum',
                'name' => 'Platinum Membership',
                'description' => 'VIP access with all premium benefits',
                'price' => 200.00,
                'benefits' => json_encode([
                    'All Gold Benefits',
                    '24/7 Support',
                    'VIP Events',
                    'Free Products',
                    'Personal Assistant'
                ])
            ]
        ];

        foreach ($memberships as $membership) {
            Membership::create($membership);
        }
    }
}
