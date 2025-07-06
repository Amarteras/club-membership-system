<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Leisure Sport Clubhouse Unisex Jumper in Light Pink',
                'description' => 'Comfortable unisex jumper in light pink color',
                'image' => 'img/pink.jpg',
                'points_cost' => 500,
                'is_active' => true
            ],
            [
                'name' => 'Leisure Sport Clubhouse Unisex Jumper in Green',
                'description' => 'Comfortable unisex jumper in green color',
                'image' => 'img/green.jpg',
                'points_cost' => 500,
                'is_active' => true
            ],
            [
                'name' => 'Leisure Sport Clubhouse Unisex Jumper in Burnt Orange',
                'description' => 'Comfortable unisex jumper in burnt orange color',
                'image' => 'img/orange.jpg',
                'points_cost' => 1600,
                'is_active' => true
            ],
            [
                'name' => 'Leisure Sport Clubhouse Unisex Jumper in White',
                'description' => 'Comfortable unisex jumper in white color',
                'image' => 'img/white.jpg',
                'points_cost' => 2000,
                'is_active' => true
            ],
            [
                'name' => 'Leisure Sport Clubhouse Unisex Jumper in Black',
                'description' => 'Comfortable unisex jumper in black color',
                'image' => 'img/black.jpg',
                'points_cost' => 2000,
                'is_active' => true
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
