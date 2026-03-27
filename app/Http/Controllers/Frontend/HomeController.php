<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with('category')->inStock()->latest()->take(8)->get();
        $newProducts = Product::with('category')->latest()->take(4)->get();
        $categories = Category::withCount('products')->get();

        $stats = [
            'totalProducts' => Product::count(),
            'totalCustomers' => User::where('is_admin', false)->count(),
            'totalOrders' => Order::count(),
        ];

        return view('home', compact('featuredProducts', 'newProducts', 'categories', 'stats'));
    }

    public function newArrivals()
    {
        $newProducts = Product::with('category')->latest()->take(12)->get();

        return view('new-arrivals', compact('newProducts'));
    }
}
