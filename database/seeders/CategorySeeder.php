<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Mountain Bikes', 'slug' => 'mountain-bikes'],
            ['name' => 'Road Bikes', 'slug' => 'road-bikes'],
            ['name' => 'Hybrid Bikes', 'slug' => 'hybrid-bikes'],
            ['name' => 'Electric Bikes', 'slug' => 'electric-bikes'],
            ['name' => 'Kids Bikes', 'slug' => 'kids-bikes'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
