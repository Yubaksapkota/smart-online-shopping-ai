<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::firstOrCreate(
            ['slug' => 'electronics'],
            ['name' => 'Electronics', 'description' => 'Electronic devices and gadgets']
        );

        Category::firstOrCreate(
            ['slug' => 'fashion'],
            ['name' => 'Fashion', 'description' => 'Clothing, shoes, and accessories']
        );

        Category::firstOrCreate(
            ['slug' => 'home-kitchen'],
            ['name' => 'Home & Kitchen', 'description' => 'Home decor and kitchen appliances']
        );

        Category::firstOrCreate(
            ['slug' => 'sports'],
            ['name' => 'Sports', 'description' => 'Sports equipment and accessories']
        );

        Category::firstOrCreate(
            ['slug' => 'books'],
            ['name' => 'Books', 'description' => 'Books and reading materials']
        );
    }
}
