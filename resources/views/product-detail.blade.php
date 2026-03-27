<x-app-layout>

<div class="max-w-7xl mx-auto px-5 py-10">
    <!-- Breadcrumb -->
    <div class="mb-7.5 text-sm text-secondary-gray">
        <a href="{{ route('home') }}" class="text-accent-gold no-underline">Home</a>
        <span> / </span>
        <a href="{{ route('shop') }}" class="text-accent-gold no-underline">Shop</a>
        <span> / </span>
        <span>{{ $product->name }}</span>
    </div>

    <!-- Product Detail Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-20">
        <!-- Images -->
        <div class="lg:sticky lg:top-20 lg:h-fit">
            <div class="w-full bg-gradient-to-br from-bg-light to-gray-100 rounded-2xl overflow-hidden mb-6 shadow-lg hover:shadow-2xl transition-shadow">
                @if($product->image)
                    <img id="mainImage" src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-96 object-cover">
                @else
                    <div class="w-full h-96 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                        <svg class="w-3/5 h-3/5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                        </svg>
                    </div>
                @endif
            </div>
            <div class="grid grid-cols-4 gap-3">
                @if($product->image)
                    <img src="{{ Storage::url($product->image) }}" class="w-full h-24 bg-bg-light cursor-pointer rounded-xl overflow-hidden border-3 border-transparent hover:border-accent-gold transition-all shadow-md hover:shadow-lg thumbnail active" onclick="document.getElementById('mainImage').src = this.src;">
                @endif
                @if($product->image)
                    <img src="{{ Storage::url($product->image) }}" class="w-full h-24 bg-bg-light cursor-pointer rounded-xl overflow-hidden border-3 border-transparent hover:border-accent-gold transition-all shadow-md hover:shadow-lg thumbnail" onclick="document.getElementById('mainImage').src = this.src;">
                @endif
            </div>
        </div>

        <!-- Product Info -->
        <div class="flex flex-col justify-start">
            <div class="text-xs text-accent-gold uppercase font-bold tracking-widest mb-3">{{ $product->category->name ?? 'Category' }}</div>
            <div class="flex items-start gap-4 mb-6">
                <h1 class="text-5xl font-black text-primary-dark leading-tight">{{ $product->name }}</h1>
                @if($product->isNewArrival())
                <div class="flex gap-2.5 flex-shrink-0">
                    <span class="inline-block px-4 py-2 rounded-full text-xs font-bold uppercase bg-gradient-to-r from-accent-gold to-yellow-500 text-white animate-bounce shadow-lg">🆕 New</span>
                </div>
                @endif
            </div>

            <!-- Rating -->
            <div class="flex items-center gap-4 mb-6 pb-6 border-b-2 border-border-gray">
                <div class="text-2xl text-accent-gold">★★★★★</div>
                <div class="text-secondary-gray text-sm font-semibold">(124 verified reviews)</div>
            </div>

            <!-- Price Section -->
            <div class="mb-8 p-6 bg-gradient-to-r from-accent-gold/10 to-transparent rounded-2xl border border-accent-gold/30">
                <div class="text-sm text-secondary-gray uppercase font-bold mb-2">Price</div>
                <div class="text-4xl font-black text-primary-dark mb-3">RS. {{ number_format($product->price, 0) }}</div>
                <div class="text-sm font-semibold @if($product->stock < 5 && $product->stock > 0) text-accent-red @else text-green-600 @endif">
                    @if($product->stock > 10)
                        ✓ In Stock ({{ $product->stock }} available)
                    @elseif($product->stock > 0)
                        ⚠ Only {{ $product->stock }} left in stock
                    @else
                        ✗ Out of Stock
                    @endif
                </div>
            </div>

            <!-- Description -->
            <div class="text-base text-secondary-gray leading-relaxed mb-8 p-6 bg-white rounded-2xl border border-border-gray">
                {{ $product->description }}
            </div>

            <!-- Options -->
            <form action="{{ route('cart.add') }}" method="POST" id="addToCartForm" class="space-y-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <!-- Quantity Selector -->
                <div>
                    <label class="block mb-3 font-bold text-primary-dark text-sm uppercase tracking-wide">Select Quantity</label>
                    <div class="flex items-center gap-4">
                        <div class="flex border-2 border-primary-dark rounded-xl overflow-hidden w-fit">
                            <button type="button" onclick="decreaseQuantity()" class="w-12 h-12 bg-white border-none cursor-pointer font-bold text-xl transition-colors hover:bg-primary-dark hover:text-white">−</button>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-16 border-none text-center font-bold text-lg">
                            <button type="button" onclick="increaseQuantity()" class="w-12 h-12 bg-white border-none cursor-pointer font-bold text-xl transition-colors hover:bg-primary-dark hover:text-white">+</button>
                        </div>
                        <span class="text-sm text-secondary-gray font-semibold">Max: {{ $product->stock }} items</span>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="flex gap-4">
                    @if($product->stock > 0)
                        <button type="submit" class="flex-1 bg-gradient-to-r from-primary-dark to-slate-800 text-white border-none px-8 py-4 text-base font-bold cursor-pointer rounded-xl transition-all hover:shadow-lg hover:-translate-y-1 flex items-center justify-center gap-2 shadow-md">
                            🛒 Add to Cart
                        </button>
                    @else
                        <button type="button" class="flex-1 bg-gray-400 text-white border-none px-8 py-4 text-base font-bold cursor-not-allowed rounded-xl transition-all opacity-60 flex items-center justify-center gap-2" disabled>
                            Out of Stock
                        </button>
                    @endif
                </div>
            </form>

            <!-- Product Meta -->
            <div class="mt-8 pt-8 border-t-2 border-border-gray">
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 bg-bg-light rounded-xl">
                        <span class="text-xs text-accent-gold uppercase font-bold mb-2 block">SKU</span>
                        <span class="text-primary-dark font-bold">{{ $product->sku ?? 'N/A' }}</span>
                    </div>
                    <div class="p-4 bg-bg-light rounded-xl">
                        <span class="text-xs text-accent-gold uppercase font-bold mb-2 block">Category</span>
                        <span class="text-primary-dark font-bold">{{ $product->category->name ?? 'N/A' }}</span>
                    </div>
                    <div class="p-4 bg-bg-light rounded-xl">
                        <span class="text-xs text-accent-gold uppercase font-bold mb-2 block">Availability</span>
                        <span class="text-primary-dark font-bold">@if($product->stock > 0) In Stock @else Out of Stock @endif</span>
                    </div>
                    <div class="p-4 bg-bg-light rounded-xl">
                        <span class="text-xs text-accent-gold uppercase font-bold mb-2 block">Shipping</span>
                        <span class="text-primary-dark font-bold">Free over RS. 50</span>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Similar Products -->
    <div class="mt-20 pt-15 border-t-2 border-border-gray">
        <div class="flex items-center gap-3 mb-12">
            <div class="w-1 h-8 bg-accent-gold rounded"></div>
            <h2 class="text-3xl font-black text-primary-dark">🎯 Similar Products</h2>
        </div>

        <div id="similar-loading" class="text-center py-12">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-primary-dark"></div>
            <p class="mt-4 text-secondary-gray">Loading similar products...</p>
        </div>

        <div id="similar-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 hidden">
            <!-- Similar products will be loaded here via JavaScript -->
        </div>

        <div id="similar-empty" class="text-center py-12 hidden">
            <p class="text-secondary-gray text-lg">No similar products found</p>
        </div>
    </div>
</div>

<script>
    function increaseQuantity() {
        const input = document.getElementById('quantity');
        const max = parseInt(input.max);
        if (parseInt(input.value) < max) {
            input.value = parseInt(input.value) + 1;
        }
    }

    function decreaseQuantity() {
        const input = document.getElementById('quantity');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
        }
    }

    // Load similar products
    document.addEventListener('DOMContentLoaded', function() {
        loadSimilarProducts();
    });

    function loadSimilarProducts() {
        const loading = document.getElementById('similar-loading');
        const container = document.getElementById('similar-container');
        const empty = document.getElementById('similar-empty');

        fetch(`/api/recommendations/similar/{{ $product->id }}`)
            .then(response => response.json())
            .then(data => {
                loading.classList.add('hidden');

                if (data.success && data.data && data.data.length > 0) {
                    container.innerHTML = data.data.map(product => createSimilarProductCard(product)).join('');
                    container.classList.remove('hidden');
                } else {
                    empty.classList.remove('hidden');
                }
            })
            .catch(error => {
                console.error('Error loading similar products:', error);
                loading.classList.add('hidden');
                empty.classList.remove('hidden');
            });
    }

    function createSimilarProductCard(product) {
        const imageUrl = product.image || '/images/placeholder.png';

        return `
            <div class="bg-white rounded-2xl border border-border-gray shadow-md hover:shadow-lg hover:-translate-y-2 transition-all overflow-hidden group">
                <div class="w-full h-48 bg-bg-light rounded-t-2xl overflow-hidden">
                    <img src="${imageUrl}" alt="${product.name}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <h4 class="text-sm font-bold text-primary-dark mb-2 line-clamp-2">${product.name.substring(0, 35)}${product.name.length > 35 ? '...' : ''}</h4>
                    <p class="text-xs text-secondary-gray mb-3">Similar product you might like</p>
                    <p class="text-lg font-black text-accent-gold mb-4">RS. ${parseFloat(product.price).toFixed(0)}</p>
                    <a href="/product/${product.id}" class="block px-4 py-2 bg-primary-dark text-white text-center no-underline rounded-lg text-sm font-bold hover:bg-accent-gold transition-colors">View Product</a>
                </div>
            </div>
        `;
    }
</script>

</x-app-layout>
