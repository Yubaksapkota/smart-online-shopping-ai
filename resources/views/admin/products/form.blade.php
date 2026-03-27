@extends('admin.layout')

@section('page-title', isset($product) ? 'Edit Product' : 'Create Product')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Form Container -->
    <div class="bg-white rounded-lg shadow-md border border-slate-200">
        <!-- Form Header -->
        <div class="px-6 py-5 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-slate-100">
            <h2 class="text-xl font-bold text-slate-800">{{ isset($product) ? '✎ Edit Product' : '+ Create New Product' }}</h2>
            <p class="text-sm text-slate-600 mt-1">{{ isset($product) ? 'Update product information' : 'Add a new product to your catalog' }}</p>
        </div>

        <!-- Form Content -->
        <form method="POST" action="{{ isset($product) ? route('admin.products.update', $product->id) : route('admin.products.store') }}" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @if(isset($product))
                @method('PUT')
            @endif

            <!-- Two Column Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Product Name -->
                <div class="flex flex-col">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Product Name <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="name" 
                        value="{{ old('name', $product->name ?? '') }}" 
                        required 
                        placeholder="Enter product name"
                        class="px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors bg-white text-slate-800 placeholder-slate-400"
                    >
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- SKU -->
                <div class="flex flex-col">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">SKU</label>
                    <input 
                        type="text" 
                        name="sku" 
                        value="{{ old('sku', $product->sku ?? '') }}" 
                        placeholder="e.g., PROD-001"
                        class="px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors bg-white text-slate-800 placeholder-slate-400"
                    >
                    @error('sku')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div class="flex flex-col">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Category <span class="text-red-500">*</span>
                    </label>
                    <select 
                        name="category_id" 
                        required
                        class="px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors bg-white text-slate-800"
                    >
                        <option value="">Select a category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (old('category_id', $product->category_id ?? null) == $cat->id) ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price -->
                <div class="flex flex-col">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Price ($) <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="number" 
                        name="price" 
                        value="{{ old('price', $product->price ?? '') }}" 
                        step="0.01" 
                        required 
                        placeholder="0.00"
                        class="px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors bg-white text-slate-800 placeholder-slate-400"
                    >
                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Stock Quantity -->
                <div class="flex flex-col">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Stock Quantity <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="number" 
                        name="stock" 
                        value="{{ old('stock', $product->stock ?? '') }}" 
                        required 
                        placeholder="0"
                        class="px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors bg-white text-slate-800 placeholder-slate-400"
                    >
                    @error('stock')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cost -->
                <div class="flex flex-col">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Cost ($)</label>
                    <input 
                        type="number" 
                        name="cost" 
                        value="{{ old('cost', $product->cost ?? '') }}" 
                        step="0.01" 
                        placeholder="0.00"
                        class="px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors bg-white text-slate-800 placeholder-slate-400"
                    >
                    @error('cost')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div class="flex flex-col">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Description</label>
                <textarea 
                    name="description" 
                    placeholder="Enter product description"
                    rows="5"
                    class="px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors bg-white text-slate-800 placeholder-slate-400 resize-vertical"
                >{{ old('description', $product->description ?? '') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image Upload -->
            <div class="flex flex-col">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Product Image</label>
                <div class="border-2 border-dashed border-slate-300 rounded-lg p-6 bg-slate-50 hover:bg-slate-100 transition-colors cursor-pointer">
                    <input 
                        type="file" 
                        name="image" 
                        accept="image/*"
                        class="w-full h-full cursor-pointer file:cursor-pointer file:px-4 file:py-2 file:border-0 file:rounded file:bg-blue-500 file:text-white file:font-semibold hover:file:bg-blue-600 transition-colors"
                    >
                    <p class="text-sm text-slate-600 mt-2">Drag and drop an image or click to browse</p>
                </div>
                @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <!-- Current Image Preview -->
                @if(isset($product) && $product->image)
                    <div class="mt-4 p-4 bg-slate-50 border border-slate-200 rounded-lg">
                        <p class="text-sm font-semibold text-slate-700 mb-3">📸 Current Image:</p>
                        <div class="max-w-xs rounded-lg overflow-hidden border border-slate-300 shadow-sm">
                            <img 
                                src="{{ Storage::url($product->image) }}" 
                                alt="{{ $product->name }}" 
                                class="w-full h-auto object-cover"
                            >
                        </div>
                    </div>
                @endif
            </div>

            <!-- Form Buttons -->
            <div class="flex gap-4 pt-6 border-t border-slate-200">
                <button 
                    type="submit" 
                    class="flex-1 px-6 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors shadow-sm active:shadow-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    {{ isset($product) ? '💾 Update Product' : '➕ Create Product' }}
                </button>
                <a 
                    href="{{ route('admin.products') }}" 
                    class="flex-1 px-6 py-2.5 bg-slate-600 text-white font-semibold rounded-lg hover:bg-slate-700 transition-colors shadow-sm active:shadow-none focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 text-center"
                >
                    ← Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
