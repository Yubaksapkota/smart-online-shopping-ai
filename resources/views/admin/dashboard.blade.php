@extends('admin.layout')

@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col gap-3">
        <h1 class="text-3xl md:text-4xl font-black text-primary-dark">Dashboard</h1>
        <p class="text-secondary-gray text-sm md:text-base">Welcome back! Here's your business overview.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Total Products Card -->
        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 border-l-4 border-accent-gold p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-secondary-gray text-sm font-medium mb-2">Total Products</p>
                    <h3 class="text-3xl font-black text-primary-dark mb-2">{{ $totalProducts }}</h3>
                    <p class="text-xs text-accent-gold font-semibold">+{{ $productsThisMonth }} this month</p>
                </div>
                <div class="w-12 h-12 bg-accent-gold/10 rounded-lg flex items-center justify-center text-2xl">📦</div>
            </div>
        </div>

        <!-- Total Orders Card -->
        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 border-l-4 border-green-500 p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-secondary-gray text-sm font-medium mb-2">Total Orders</p>
                    <h3 class="text-3xl font-black text-primary-dark mb-2">{{ $totalOrders }}</h3>
                    <p class="text-xs text-green-600 font-semibold">RS. {{ number_format($totalProfit, 2) }} revenue</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center text-2xl">🛒</div>
            </div>
        </div>

        <!-- Total Customers Card -->
        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 border-l-4 border-blue-500 p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-secondary-gray text-sm font-medium mb-2">Total Customers</p>
                    <h3 class="text-3xl font-black text-primary-dark mb-2">{{ $totalUsers }}</h3>
                    <p class="text-xs text-blue-600 font-semibold">+{{ $newUsersThisMonth }} new this month</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-2xl">👥</div>
            </div>
        </div>

        <!-- Pending Orders Card -->
        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 border-l-4 border-yellow-500 p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-secondary-gray text-sm font-medium mb-2">Pending Orders</p>
                    <h3 class="text-3xl font-black text-primary-dark mb-2">{{ $pendingOrders }}</h3>
                    <p class="text-xs text-yellow-600 font-semibold">Require action</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center text-2xl">⏳</div>
            </div>
        </div>

        <!-- Total Sales Card -->
        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 border-l-4 border-purple-500 p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-secondary-gray text-sm font-medium mb-2">Total Sales</p>
                    <h3 class="text-3xl font-black text-primary-dark mb-2">RS. {{ number_format($totalSalesAmount, 2) }}</h3>
                    <p class="text-xs text-purple-600 font-semibold">All-time sales</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center text-2xl">💰</div>
            </div>
        </div>

        <!-- Total Profit Card -->
        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 border-l-4 border-emerald-500 p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-secondary-gray text-sm font-medium mb-2">Total Profit</p>
                    <h3 class="text-3xl font-black text-primary-dark mb-2">RS. {{ number_format($totalProfit, 2) }}</h3>
                    <p class="text-xs text-emerald-600 font-semibold">From completed orders</p>
                </div>
                <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center text-2xl">📈</div>
            </div>
        </div>
    </div>

    <!-- Recent Orders Section -->
    <div class="bg-white rounded-lg shadow-sm border border-border-gray">
        <div class="p-6 border-b border-border-gray flex justify-between items-center flex-wrap gap-4">
            <div>
                <h2 class="text-xl font-bold text-primary-dark">Recent Orders</h2>
                <p class="text-sm text-secondary-gray mt-1">Latest customer orders</p>
            </div>
            <a href="{{ route('admin.orders') }}" class="px-5 py-2 bg-accent-gold text-white rounded font-semibold hover:bg-yellow-700 transition-colors duration-300 text-sm">View All Orders</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-bg-light border-b border-border-gray">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Date</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-primary-dark uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-gray">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-bg-light transition-colors duration-200">
                            <td class="px-6 py-4 text-sm font-semibold text-primary-dark">#{{ $order->id }}</td>
                            <td class="px-6 py-4 text-sm">
                                <div class="font-medium text-primary-dark">{{ $order->user->name }}</div>
                                <div class="text-xs text-secondary-gray">{{ $order->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-primary-dark">RS. {{ number_format($order->total, 2) }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    @if($order->status === 'completed' || $order->status === 'success') bg-green-100 text-green-800
                                    @elseif($order->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-secondary-gray">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex px-4 py-2 bg-primary-dark text-white rounded text-xs font-semibold hover:bg-accent-gold transition-colors duration-300">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-secondary-gray">No orders yet</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Low Stock Products Section -->
    <div class="bg-white rounded-lg shadow-sm border border-border-gray">
        <div class="p-6 border-b border-border-gray flex justify-between items-center flex-wrap gap-4">
            <div>
                <h2 class="text-xl font-bold text-primary-dark">Low Stock Products</h2>
                <p class="text-sm text-secondary-gray mt-1">Products that need restocking</p>
            </div>
            <a href="{{ route('admin.products') }}" class="px-5 py-2 bg-accent-gold text-white rounded font-semibold hover:bg-yellow-700 transition-colors duration-300 text-sm">View All Products</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-bg-light border-b border-border-gray">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">SKU</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Price</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-primary-dark uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-gray">
                    @forelse($lowStockProducts as $product)
                        <tr class="hover:bg-bg-light transition-colors duration-200">
                            <td class="px-6 py-4 text-sm font-medium text-primary-dark">{{ $product->name }}</td>
                            <td class="px-6 py-4 text-sm text-secondary-gray">{{ $product->sku ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    @if($product->stock < 5) bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ $product->stock }} units
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-primary-dark">RS. {{ number_format($product->price, 2) }}</td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="inline-flex px-4 py-2 bg-primary-dark text-white rounded text-xs font-semibold hover:bg-accent-gold transition-colors duration-300">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-secondary-gray">All products have healthy stock levels</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
