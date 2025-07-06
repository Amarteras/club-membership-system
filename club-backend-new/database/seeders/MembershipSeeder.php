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
                'description' => 'Basic access to club facilities with 100 welcome points and 5 monthly bookings',
                'price' => 50.00,
                'benefits' => json_encode([
                    'Basic Facilities',
                    'Standard Support',
                    'Monthly Newsletter',
                    '100 Welcome Points',
                    '5 Activity Bookings per Month'
                ])
            ],
            [
                'type' => 'gold',
                'name' => 'Gold Membership',
                'description' => 'Premium access with 500 welcome points and 10 monthly bookings',
                'price' => 100.00,
                'benefits' => json_encode([
                    'All Silver Benefits',
                    'Priority Support',
                    'Exclusive Events',
                    'Discount on Products',
                    '500 Welcome Points',
                    '10 Activity Bookings per Month'
                ])
            ],
            [
                'type' => 'platinum',
                'name' => 'Platinum Membership',
                'description' => 'VIP access with 1000 welcome points and 30 monthly bookings',
                'price' => 200.00,
                'benefits' => json_encode([
                    'All Gold Benefits',
                    '24/7 Support',
                    'VIP Events',
                    'Free Products',
                    'Personal Assistant',
                    '1000 Welcome Points',
                    '30 Activity Bookings per Month'
                ])
            ]
        ];

        foreach ($memberships as $membership) {
            Membership::create($membership);
        }
    }
}
