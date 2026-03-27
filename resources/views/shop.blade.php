<x-app-layout>

<!-- Enhanced Header -->
<section class="bg-gradient-to-r from-primary-dark to-slate-700 text-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-5">
        <h1 class="text-5xl md:text-6xl font-black mb-4">Shop Our Collection</h1>
        <p class="text-lg text-gray-200">Discover our carefully curated selection of premium products handpicked just for you</p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-5 py-10 grid grid-cols-1 lg:grid-cols-[250px_1fr] gap-10">
    <!-- Sidebar Filters -->
    <aside class="bg-white sticky top-20 h-fit p-6 rounded-xl shadow-lg border border-border-gray">
        <h3 class="text-xl font-black text-primary-dark mb-6 pb-4 border-b-2 border-accent-gold flex items-center gap-2">🔍 Filters</h3>

        <form method="GET" id="filterForm" action="{{ route('shop') }}">
            <!-- Category Filter -->
            <div class="mb-8">
                <div class="text-base font-bold text-primary-dark mb-4 flex items-center gap-2">📂 Categories</div>
                <div class="space-y-3">
                    @foreach($allCategories as $cat)
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox" name="category[]" value="{{ $cat->id }}"
                                {{ in_array($cat->id, request('category', [])) ? 'checked' : '' }}
                                class="w-5 h-5 cursor-pointer accent-accent-gold">
                            <span class="ml-3 text-sm text-secondary-gray group-hover:text-accent-gold transition-colors">{{ $cat->name }}</span>
                        </label>
                    @endforeach
                </div>
                <button type="submit" class="w-full mt-4 py-3 bg-gradient-to-r from-accent-gold to-yellow-500 text-white border-none cursor-pointer font-bold text-sm hover:shadow-lg transition-all rounded-lg">Apply Filters</button>
            </div>

            <!-- Price Filter -->
            <div class="mb-6 pb-6 border-t border-border-gray" >
                <div class="text-base font-bold text-primary-dark mb-4 mt-4 flex items-center gap-2">💰 Price Range</div>
                <div class="flex gap-2 items-center">
                    <input type="number" name="min_price" placeholder="Min" class="w-full px-3 py-2 border border-border-gray text-sm rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-gold" value="{{ request('min_price', '') }}">
                    <span class="text-primary-dark font-bold">-</span>
                    <input type="number" name="max_price" placeholder="Max" class="w-full px-3 py-2 border border-border-gray text-sm rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-gold" value="{{ request('max_price', '') }}">
                </div>
                <button type="submit" class="w-full mt-4 py-3 bg-primary-dark text-white border-none cursor-pointer font-bold text-sm hover:bg-accent-gold transition-all rounded-lg">Update Price</button>
            </div>

           
    </aside>

    <!-- Main Products Area -->
    <div class="flex flex-col">
        <div class="flex justify-between items-center mb-8 pb-6 border-b-2 border-border-gray flex-col md:flex-row gap-4 bg-bg-light p-4 rounded-lg">
            <span class="text-sm font-semibold text-primary-dark">📦 Showing <span class="text-accent-gold">{{ count($products) }}</span> products</span>
            <div class="flex items-center gap-2">
                <span class="text-sm text-secondary-gray">Sort by:</span>
                <select class="px-4 py-2 border-2 border-border-gray bg-white cursor-pointer text-primary-dark font-semibold rounded-lg hover:border-accent-gold transition-all focus:outline-none focus:ring-2 focus:ring-accent-gold" id="sortSelect" onchange="document.getElementById('sortForm').submit();">
                    <option value="">📊 Default</option>
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>✨ Newest</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>💰 Price: Low to High</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>💎 Price: High to Low</option>
                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>🔥 Most Popular</option>
                </select>
            </div>
            <form id="sortForm" method="GET" style="display: none;">
                <input type="hidden" name="sort" id="sortInput">
                @foreach(request('category', []) as $cat)
                    <input type="hidden" name="category[]" value="{{ $cat }}">
                @endforeach
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @forelse($products as $product)
                <div class="bg-white flex flex-col border border-border-gray rounded-2xl shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden group">
                    <div class="relative w-full h-48 bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="product-image w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                <svg class="w-3/5 h-3/5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                </svg>
                            </div>
                        @endif
                        @if($product->isNewArrival())
                            <span class="absolute top-4 right-4 bg-gradient-to-r from-accent-gold to-yellow-500 text-white px-4 py-2 text-xs font-bold rounded-full animate-bounce z-10 shadow-md">🆕 New</span>
                        @elseif($product->stock < 5 && $product->stock > 0)
                            <span class="absolute top-4 right-4 bg-accent-red text-white px-4 py-2 text-xs font-bold rounded-full z-10 shadow-md">⚠️ Low Stock</span>
                        @elseif($product->stock == 0)
                            <span class="absolute top-4 right-4 bg-gray-600 text-white px-4 py-2 text-xs font-bold rounded-full z-10 shadow-md">❌ Out</span>
                        @endif
                    </div>

                    <div class="flex-grow flex flex-col gap-2.5 px-4 py-4 relative">
                        <div class="text-xs text-accent-gold uppercase font-bold tracking-widest">{{ $product->category->name ?? 'Category' }}</div>
                        <a href="{{ route('product.detail', $product->id) }}" class="no-underline group/name line-clamp-2">
                            <h3 class="text-sm font-bold text-primary-dark leading-tight group-hover/name:text-accent-gold transition-colors">{{ $product->name }}</h3>
                        </a>
                        <p class="text-xs text-secondary-gray flex-grow line-clamp-2">{{ Str::limit($product->description, 40) }}</p>

                        <div class="flex justify-between items-end pt-3 border-t border-border-gray gap-2">
                            <div class="text-lg font-black text-accent-gold">RS. {{ number_format($product->price, 0) }}</div>
                            <div class="flex gap-1.5">
                                <a href="{{ route('product.detail', $product->id) }}" class="w-8 h-8 border-2 border-primary-dark bg-white cursor-pointer flex items-center justify-center transition-all hover:bg-primary-dark hover:text-white rounded-lg text-xs" title="View Details">👁️</a>
                                @if($product->stock > 0)
                                    <form action="{{ route('cart.add') }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="w-8 h-8 border-2 border-primary-dark bg-primary-dark text-white cursor-pointer flex items-center justify-center transition-all hover:bg-accent-gold hover:border-accent-gold rounded-lg text-xs font-bold hover:scale-110" title="Add to Cart">🛒</button>
                                    </form>
                                @else
                                    <button disabled class="w-8 h-8 border-2 border-gray-300 bg-gray-300 text-gray-500 cursor-not-allowed flex items-center justify-center rounded-lg text-xs">🛒</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-20 px-5">
                    <div class="text-6xl mb-4">🔍</div>
                    <h2 class="text-2xl font-black text-primary-dark mb-3">No products found</h2>
                    <p class="text-secondary-gray mb-6">Try adjusting your filters or browse our full collection</p>
                    <a href="{{ route('shop') }}" class="inline-block bg-gradient-to-r from-accent-gold to-yellow-500 text-white font-bold px-8 py-3 rounded-lg hover:shadow-lg transition-all">Clear All Filters</a>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    document.getElementById('sortSelect').addEventListener('change', function() {
        document.getElementById('sortInput').value = this.value;
    });
</script>

</x-app-layout>
