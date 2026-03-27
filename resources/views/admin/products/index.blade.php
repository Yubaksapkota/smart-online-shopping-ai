@extends('admin.layout')

@section('page-title', 'Products')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex justify-between items-center flex-wrap gap-4">
        <div>
            <h1 class="text-3xl md:text-4xl font-black text-primary-dark">Products Management</h1>
            <p class="text-sm text-secondary-gray mt-1">Manage your product inventory</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="px-6 py-3 bg-accent-gold text-white rounded-lg font-semibold hover:bg-yellow-700 transition-colors duration-300 shadow-sm">+ Add New Product</a>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-border-gray p-6">
        <form method="GET" action="{{ route('admin.products') }}" class="space-y-0">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-primary-dark mb-2">Search Products</label>
                    <input type="text" name="search" placeholder="Product name, SKU..." value="{{ request('search', '') }}" class="w-full px-4 py-2 border border-border-gray rounded-lg text-sm focus:outline-none focus:border-accent-gold focus:ring-1 focus:ring-accent-gold/10">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-primary-dark mb-2">Category</label>
                    <select name="category" class="w-full px-4 py-2 border border-border-gray rounded-lg text-sm focus:outline-none focus:border-accent-gold focus:ring-1 focus:ring-accent-gold/10">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-primary-dark mb-2">Stock Status</label>
                    <select name="stock_status" class="w-full px-4 py-2 border border-border-gray rounded-lg text-sm focus:outline-none focus:border-accent-gold focus:ring-1 focus:ring-accent-gold/10">
                        <option value="">All Products</option>
                        <option value="in_stock" {{ request('stock_status') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                        <option value="low_stock" {{ request('stock_status') == 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                        <option value="out_of_stock" {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full px-4 py-2 bg-primary-dark text-white rounded-lg font-semibold hover:bg-accent-gold transition-colors duration-300">Filter</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-lg shadow-sm border border-border-gray overflow-hidden">
        <div class="p-6 border-b border-border-gray">
            <p class="text-sm text-secondary-gray">
                Showing <strong class="text-primary-dark">{{ count($products) }}</strong> {{ count($products) === 1 ? 'product' : 'products' }}
            </p>
        </div>

        @if($products->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-bg-light border-b border-border-gray">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">SKU</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Stock</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Status</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-primary-dark uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-gray">
                        @foreach($products as $product)
                            <tr class="hover:bg-bg-light transition-colors duration-200">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($product->image)
                                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-lg object-cover border border-border-gray">
                                        @else
                                            <div class="w-12 h-12 bg-bg-light rounded-lg border border-border-gray flex items-center justify-center">
                                                <svg class="w-6 h-6 text-secondary-gray" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-semibold text-primary-dark text-sm">{{ Str::limit($product->name, 20) }}</div>
                                            <div class="text-xs text-secondary-gray">{{ Str::limit($product->description, 25) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-secondary-gray">{{ $product->sku ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-sm text-secondary-gray">{{ $product->category->name ?? 'Uncategorized' }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-primary-dark">RS. {{ number_format($product->price, 2) }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if($product->stock > 10) bg-green-100 text-green-800
                                        @elseif($product->stock > 0) bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ $product->stock }} units
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if($product->stock > 0)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Active</span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="px-3 py-1 bg-primary-dark text-white rounded text-xs font-semibold hover:bg-accent-gold transition-colors duration-300">Edit</a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" onsubmit="return confirm('Are you sure?');" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded text-xs font-semibold hover:bg-red-700 transition-colors duration-300">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center">
                <div class="text-5xl mb-4">📭</div>
                <p class="text-lg font-semibold text-primary-dark mb-2">No products found</p>
                <p class="text-secondary-gray mb-4">Try adjusting your filters or create a new product</p>
                <a href="{{ route('admin.products.create') }}" class="inline-block px-6 py-2 bg-accent-gold text-white rounded-lg font-semibold hover:bg-yellow-700 transition-colors duration-300">Create New Product</a>
            </div>
        @endif
    </div>
</div>
@endsection
