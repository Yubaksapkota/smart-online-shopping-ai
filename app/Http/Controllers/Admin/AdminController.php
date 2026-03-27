<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalUsers = User::where('is_admin', false)->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        
        // Calculate total sales amount from all orders (all statuses)
        $totalSalesAmount = Order::sum('total_price');
        
        // Calculate total completed/success orders revenue
        $totalRevenue = Order::whereIn('status', ['completed', 'success'])->sum('total_price');
        
        // Calculate total profit from completed and success orders (Sales - Purchase Cost)
        $completedOrders = Order::whereIn('status', ['completed', 'success'])->with('products')->get();
        $totalProfit = $completedOrders->sum(function ($order) {
            return $order->calculateProfit();
        });
        
        $productsThisMonth = Product::where('created_at', '>=', Carbon::now()->startOfMonth())->count();
        $newUsersThisMonth = User::where('is_admin', false)->where('created_at', '>=', Carbon::now()->startOfMonth())->count();
        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $lowStockProducts = Product::where('stock', '<', 10)->latest('stock')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalUsers',
            'pendingOrders',
            'totalSalesAmount',
            'totalRevenue',
            'totalProfit',
            'productsThisMonth',
            'newUsersThisMonth',
            'recentOrders',
            'lowStockProducts'
        ));
    }

    public function settings()
    {
        $data = [
            'store_name' => Setting::get('store_name', 'SmartShop'),
            'store_email' => Setting::get('store_email', 'info@smartshopping.com'),
            'store_phone' => Setting::get('store_phone', '(+977) 000-0000'),
            'store_address' => Setting::get('store_address', '123 Shopping Street, Kathmandu'),
        ];

        return view('admin.settings', $data);
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'store_name' => 'required|string|max:255',
            'store_email' => 'required|email|max:255',
            'store_phone' => 'required|string|max:20',
            'store_address' => 'required|string|max:255',
        ]);

        Setting::set('store_name', $request->store_name);
        Setting::set('store_email', $request->store_email);
        Setting::set('store_phone', $request->store_phone);
        Setting::set('store_address', $request->store_address);

        return back()->with('success', 'Settings updated successfully!');
    }
}
