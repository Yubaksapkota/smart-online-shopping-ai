<x-app-layout>

<!-- Hero Section -->
<section class="bg-gradient-to-br from-primary-dark via-slate-800 to-slate-900 py-24 md:py-32 relative overflow-hidden">
    <!-- Decorative elements -->
    <div class="absolute top-0 right-0 -mr-48 -mt-48 w-96 h-96 bg-accent-gold opacity-5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 -ml-48 -mb-48 w-96 h-96 bg-accent-gold opacity-3 rounded-full blur-3xl"></div>
    
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-16 items-center relative z-10">
        <div>
            <div class="inline-block mb-5 px-5 py-2 bg-gradient-to-r from-accent-gold to-yellow-500 rounded-full font-bold text-sm text-white uppercase tracking-wider shadow-lg">✨ Welcome to SmartShop</div>
            <h1 class="text-5xl md:text-7xl font-black text-white leading-tight mb-6">Discover Your Style</h1>
            <p class="text-xl text-slate-200 mb-10 leading-relaxed font-medium">Explore our curated collection of premium products designed for modern living. Find exactly what you're looking for with our personalized shopping experience.</p>
            <div class="flex flex-col sm:flex-row gap-4 flex-wrap">
                <a href="{{ route('shop') }}" class="bg-gradient-to-r from-accent-gold to-yellow-500 text-white border-none px-10 py-4 font-bold hover:shadow-lg hover:shadow-yellow-400 transition-all duration-300 inline-block rounded-xl text-center transform hover:-translate-y-1 uppercase tracking-wide text-lg">🛍️ Shop Collection</a>
                <a href="{{ route('shop') }}" class="bg-white text-primary-dark border-3 border-white px-10 py-4 font-bold hover:bg-slate-100 transition-all duration-300 inline-block rounded-xl text-center hover:shadow-lg uppercase tracking-wide text-lg">📚 Learn More</a>
            </div>
        </div>
        <div class="w-full h-80 md:h-96 bg-gradient-to-br from-gray-400 to-gray-600 flex items-center justify-center rounded-2xl shadow-2xl overflow-hidden hover:shadow-3xl transition-shadow duration-300">
            <img src="{{ asset('assets/images/slider2.jpg') }}" alt="Premium Products Collection" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
        </div>
    </div>
</section>

<!-- Recommended for You -->
<section id="recommendations-section" class="max-w-7xl mx-auto px-4 py-20 md:py-20">
    <div class="text-center mb-12">
        <h2 class="text-4xl md:text-5xl font-black text-primary-dark mb-4">Recommended for You</h2>
        <p class="text-lg text-secondary-gray">Personalized suggestions based on your preferences</p>
    </div>

    <div id="recommendations-loading" class="text-center py-12">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-primary-dark"></div>
        <p class="mt-4 text-secondary-gray">Loading recommendations...</p>
    </div>

    <div id="recommendations-container" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 hidden">
        <!-- Recommendations will be loaded here via JavaScript -->
    </div>

    <div id="recommendations-empty" class="text-center py-12 hidden">
        <p class="text-secondary-gray">No recommendations available at the moment</p>
    </div>
</section>

<!-- Categories Section -->
<section class="bg-gradient-to-b from-white to-bg-light py-24 md:py-24">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <div class="flex items-center justify-center gap-3 mb-4">
                <div class="w-1 h-8 bg-accent-gold rounded"></div>
                <h2 class="text-4xl md:text-5xl font-black text-primary-dark">🏆 Shop by Category</h2>
                <div class="w-1 h-8 bg-accent-gold rounded"></div>
            </div>
            <p class="text-lg text-secondary-gray font-medium">Find exactly what you're looking for</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
            @foreach($categories as $category)
            <a href="{{ route('shop') }}?category={{ $category->id }}" class="bg-white rounded-2xl p-8 text-center cursor-pointer border-2 border-border-gray shadow-md hover:shadow-2xl hover:border-accent-gold hover:-translate-y-2 transition-all duration-300 group">
                <div class="text-6xl mb-6 group-hover:scale-125 transition-transform duration-300">📦</div>
                <h3 class="text-lg font-black text-primary-dark mb-2 group-hover:text-accent-gold transition-colors">{{ $category->name }}</h3>
                <p class="text-sm font-semibold text-secondary-gray">{{ $category->products->count() }} items</p>
                <div class="mt-5 pt-5 border-t-2 border-border-gray">
                    <span class="text-xs font-bold text-accent-gold uppercase tracking-wider">Browse Now →</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="max-w-7xl mx-auto px-4 py-20 md:py-20">
    <div class="text-center mb-12">
        <h2 class="text-4xl md:text-5xl font-black text-primary-dark mb-4">Featured Products</h2>
        <p class="text-lg text-secondary-gray">Carefully selected items to elevate your lifestyle</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @forelse($featuredProducts as $product)
            <div class="bg-white flex flex-col border border-border-gray rounded-2xl shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden group">
                <div class="relative w-full h-48 bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden">
                    @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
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
            <p class="col-span-full text-center text-secondary-gray">No products available</p>
        @endforelse
    </div>
</section>

<!-- Stats Section -->
<section class="bg-gradient-to-r from-primary-dark via-slate-800 to-slate-900 text-white py-24 md:py-24 relative overflow-hidden">
    <!-- Decorative accents -->
    <div class="absolute top-0 right-0 -mr-40 -mt-40 w-80 h-80 bg-accent-gold opacity-5 rounded-full blur-3xl"></div>
    
    <div class="max-w-7xl mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white bg-opacity-10 backdrop-blur-md rounded-2xl p-8 border border-white border-opacity-20 hover:bg-opacity-20 transition-all duration-300 text-center hover:shadow-2xl hover:shadow-accent-gold/20">
                <div class="text-5xl md:text-6xl font-black mb-4 text-accent-gold">📦</div>
                <h3 class="text-4xl md:text-5xl font-black mb-3">{{ $stats['totalProducts'] ?? 0 }}</h3>
                <p class="text-lg font-semibold text-slate-200">Premium Products</p>
            </div>
            <div class="bg-white bg-opacity-10 backdrop-blur-md rounded-2xl p-8 border border-white border-opacity-20 hover:bg-opacity-20 transition-all duration-300 text-center hover:shadow-2xl hover:shadow-accent-gold/20">
                <div class="text-5xl md:text-6xl font-black mb-4 text-accent-gold">😊</div>
                <h3 class="text-4xl md:text-5xl font-black mb-3">{{ $stats['totalCustomers'] ?? 0 }}K+</h3>
                <p class="text-lg font-semibold text-slate-200">Happy Customers</p>
            </div>
            <div class="bg-white bg-opacity-10 backdrop-blur-md rounded-2xl p-8 border border-white border-opacity-20 hover:bg-opacity-20 transition-all duration-300 text-center hover:shadow-2xl hover:shadow-accent-gold/20">
                <div class="text-5xl md:text-6xl font-black mb-4 text-accent-gold">✅</div>
                <h3 class="text-4xl md:text-5xl font-black mb-3">{{ $stats['totalOrders'] ?? 0 }}</h3>
                <p class="text-lg font-semibold text-slate-200">Orders Fulfilled</p>
            </div>
            <div class="bg-white bg-opacity-10 backdrop-blur-md rounded-2xl p-8 border border-white border-opacity-20 hover:bg-opacity-20 transition-all duration-300 text-center hover:shadow-2xl hover:shadow-accent-gold/20">
                <div class="text-5xl md:text-6xl font-black mb-4 text-accent-gold">⭐</div>
                <h3 class="text-4xl md:text-5xl font-black mb-3">100%</h3>
                <p class="text-lg font-semibold text-slate-200">Quality Guaranteed</p>
            </div>
        </div>
    </div>
</section>

</x-app-layout>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadRecommendations();
});

function loadRecommendations() {
    const loading = document.getElementById('recommendations-loading');
    const container = document.getElementById('recommendations-container');
    const empty = document.getElementById('recommendations-empty');

    fetch('/api/recommendations')
        .then(response => response.json())
        .then(data => {
            loading.classList.add('hidden');

            if (data.success && data.data && data.data.length > 0) {
                // Limit to top 8 recommendations
                const limitedData = data.data.slice(0, 8);
                container.innerHTML = limitedData.map(product => createProductCard(product)).join('');
                container.classList.remove('hidden');
            } else {
                empty.classList.remove('hidden');
            }
        })
        .catch(error => {
            console.error('Error loading recommendations:', error);
            loading.classList.add('hidden');
            empty.classList.remove('hidden');
        });
}

function createProductCard(product) {
    const imageUrl = product.image || '/images/placeholder.png';
    const stockBadge = product.stock < 5 && product.stock > 0 ?
        '<span class="absolute top-4 right-4 bg-accent-red text-white px-4 py-2 text-xs font-bold rounded-full z-10 shadow-md">⚠️ Low Stock</span>' :
        (product.stock == 0 ? '<span class="absolute top-4 right-4 bg-gray-600 text-white px-4 py-2 text-xs font-bold rounded-full z-10 shadow-md">❌ Out</span>' : '');
    const newBadge = product.is_new_arrival ? '<span class="absolute top-4 right-4 bg-gradient-to-r from-accent-gold to-yellow-500 text-white px-4 py-2 text-xs font-bold rounded-full animate-bounce z-10 shadow-md">🆕 New</span>' : '';

    return `
        <div class="bg-white flex flex-col border border-border-gray rounded-2xl shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden group">
            <div class="relative w-full h-48 bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden">
                <img src="${imageUrl}" alt="${product.name}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                ${newBadge}
                ${stockBadge}
            </div>
            <div class="flex-grow flex flex-col gap-2.5 px-4 py-4 relative">
                <div class="text-xs text-accent-gold uppercase font-bold tracking-widest">${product.category?.name || 'Category'}</div>
                <a href="/product/${product.id}" class="no-underline group/name line-clamp-2">
                    <h3 class="text-sm font-bold text-primary-dark leading-tight group-hover/name:text-accent-gold transition-colors">${product.name}</h3>
                </a>
                <p class="text-xs text-secondary-gray flex-grow line-clamp-2">Personalized recommendation</p>

                <div class="flex justify-between items-end pt-3 border-t border-border-gray gap-2">
                    <div class="text-lg font-black text-accent-gold">RS. ${parseFloat(product.price).toFixed(0)}</div>
                    <div class="flex gap-1.5">
                        <a href="/product/${product.id}" class="w-8 h-8 border-2 border-primary-dark bg-white cursor-pointer flex items-center justify-center transition-all hover:bg-primary-dark hover:text-white rounded-lg text-xs" title="View Details">👁️</a>
                        ${product.stock > 0 ? `
                            <form action="{{ route('cart.add') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="product_id" value="${product.id}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-8 h-8 border-2 border-primary-dark bg-primary-dark text-white cursor-pointer flex items-center justify-center transition-all hover:bg-accent-gold hover:border-accent-gold rounded-lg text-xs font-bold hover:scale-110" title="Add to Cart">🛒</button>
                            </form>
                        ` : `
                            <button disabled class="w-8 h-8 border-2 border-gray-300 bg-gray-300 text-gray-500 cursor-not-allowed flex items-center justify-center rounded-lg text-xs">🛒</button>
                        `}
                    </div>
                </div>
            </div>
        </div>
    `;
}
</script>
