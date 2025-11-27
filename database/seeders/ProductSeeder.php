<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $mountainBikes = Category::where('slug', 'mountain-bikes')->first();
        $roadBikes = Category::where('slug', 'road-bikes')->first();
        $electricBikes = Category::where('slug', 'electric-bikes')->first();

        if ($mountainBikes) {
            Product::firstOrCreate(
                ['name' => 'Trek Marlin 7'],
                [
                    'category_id' => $mountainBikes->id,
                    'description' => 'Sepeda gunung serbaguna dengan frame aluminium dan suspensi depan RockShox',
                    'price' => 12500000,
                    'stock' => 5,
                ]
            );

            Product::firstOrCreate(
                ['name' => 'Polygon Xtrada 6'],
                [
                    'category_id' => $mountainBikes->id,
                    'description' => 'Mountain bike dengan teknologi terkini untuk petualangan off-road',
                    'price' => 8500000,
                    'stock' => 8,
                ]
            );
        }

        if ($roadBikes) {
            Product::firstOrCreate(
                ['name' => 'Giant TCR Advanced'],
                [
                    'category_id' => $roadBikes->id,
                    'description' => 'Road bike carbon fiber untuk performa maksimal di jalan raya',
                    'price' => 25000000,
                    'stock' => 3,
                ]
            );
        }

        if ($electricBikes) {
            Product::firstOrCreate(
                ['name' => 'Specialized Turbo Vado'],
                [
                    'category_id' => $electricBikes->id,
                    'description' => 'E-bike dengan motor powerful dan battery tahan lama',
                    'price' => 35000000,
                    'stock' => 2,
                ]
            );
        }
    }
}
