<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        // Electronics
        $electronics = $categories->firstWhere('slug', 'electronics');
        Product::create([
            'name' => 'Wireless Headphones',
            'description' => 'Premium quality wireless headphones with noise cancellation',
            'price' => 79.99,
            'stock' => 50,
            'category_id' => $electronics->id,
        ]);

        Product::create([
            'name' => 'USB-C Hub',
            'description' => '7-in-1 USB-C hub with multiple ports',
            'price' => 49.99,
            'stock' => 100,
            'category_id' => $electronics->id,
        ]);

        Product::create([
            'name' => 'Portable Power Bank',
            'description' => '20000mAh portable power bank with fast charging',
            'price' => 39.99,
            'stock' => 75,
            'category_id' => $electronics->id,
        ]);

        // Fashion
        $fashion = $categories->firstWhere('slug', 'fashion');
        Product::create([
            'name' => 'Classic White T-Shirt',
            'description' => '100% cotton comfortable t-shirt',
            'price' => 19.99,
            'stock' => 200,
            'category_id' => $fashion->id,
        ]);

        Product::create([
            'name' => 'Blue Jeans',
            'description' => 'Comfortable and stylish blue jeans',
            'price' => 59.99,
            'stock' => 120,
            'category_id' => $fashion->id,
        ]);

        Product::create([
            'name' => 'Casual Sneakers',
            'description' => 'Comfortable sneakers for everyday wear',
            'price' => 89.99,
            'stock' => 80,
            'category_id' => $fashion->id,
        ]);

        // Home & Kitchen
        $homeKitchen = $categories->firstWhere('slug', 'home-kitchen');
        Product::create([
            'name' => 'Coffee Maker',
            'description' => 'Automatic coffee maker with thermal carafe',
            'price' => 99.99,
            'stock' => 40,
            'category_id' => $homeKitchen->id,
        ]);

        Product::create([
            'name' => 'Non-Stick Frying Pan',
            'description' => 'Durable non-stick frying pan',
            'price' => 34.99,
            'stock' => 90,
            'category_id' => $homeKitchen->id,
        ]);

        Product::create([
            'name' => 'Wall Clock',
            'description' => 'Modern minimalist wall clock',
            'price' => 29.99,
            'stock' => 150,
            'category_id' => $homeKitchen->id,
        ]);

        // Sports
        $sports = $categories->firstWhere('slug', 'sports');
        Product::create([
            'name' => 'Yoga Mat',
            'description' => 'Non-slip yoga mat perfect for any workout',
            'price' => 24.99,
            'stock' => 110,
            'category_id' => $sports->id,
        ]);

        Product::create([
            'name' => 'Dumbbells Set',
            'description' => '20kg dumbbell set with carrying case',
            'price' => 149.99,
            'stock' => 30,
            'category_id' => $sports->id,
        ]);

        Product::create([
            'name' => 'Running Shoes',
            'description' => 'Professional running shoes with cushioning',
            'price' => 119.99,
            'stock' => 60,
            'category_id' => $sports->id,
        ]);

        // Books
        $books = $categories->firstWhere('slug', 'books');
        Product::create([
            'name' => 'The Art of Programming',
            'description' => 'Learn programming fundamentals',
            'price' => 45.99,
            'stock' => 70,
            'category_id' => $books->id,
        ]);

        Product::create([
            'name' => 'Web Development Guide',
            'description' => 'Complete guide to modern web development',
            'price' => 54.99,
            'stock' => 85,
            'category_id' => $books->id,
        ]);

        Product::create([
            'name' => 'Business Success',
            'description' => 'Strategies for business growth',
            'price' => 39.99,
            'stock' => 100,
            'category_id' => $books->id,
        ]);
    }
}
