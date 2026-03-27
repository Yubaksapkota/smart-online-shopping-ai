<x-app-layout>
<div class="max-w-screen-2xl mx-auto px-5 py-12 md:py-[40px]">
    <h1 class="text-4xl md:text-5xl font-black text-primary-dark mb-3">New Arrivals</h1>
    <p class="text-secondary-gray text-base">Discover our latest collection of luxury items</p>
</div>

<div class="max-w-screen-2xl mx-auto px-5 py-10">
    @if($newProducts->count() > 0)
        <div class="flex justify-between items-center mb-7 pb-5 border-b border-border-gray">
            <div class="text-sm text-secondary-gray">
                Showing {{ $newProducts->count() }} new items
            </div>
            <select class="py-2 px-3.75 border border-border-gray bg-white rounded-none cursor-pointer font-jost text-primary-dark" onchange="window.location.href=this.value">
                <option value="">Sort by</option>
                <option value="{{ route('new-arrivals', ['sort' => 'newest']) }}">Newest</option>
                <option value="{{ route('new-arrivals', ['sort' => 'price_low']) }}">Price: Low to High</option>
                <option value="{{ route('new-arrivals', ['sort' => 'price_high']) }}">Price: High to Low</option>
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[repeat(auto-fill,minmax(240px,1fr))] gap-[30px]">
            @foreach($newProducts as $product)
            <div class="bg-white overflow-visible transition-all duration-300 flex flex-col border border-transparent hover:border-border-gray">
                <div class="relative w-full h-[300px] bg-bg-light overflow-hidden mb-5">
                    @if($product->image)
                        <img class="w-full h-full object-cover transition-opacity duration-300 product-image" src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
                    @else
                        <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                            <svg class="w-3/5 h-3/5 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                            </svg>
                        </div>
                    @endif
                    <div class="absolute top-[15px] right-[15px] bg-accent-gold text-white px-4 py-2 text-xs font-semibold uppercase z-10 animate-pulse">🆕 New</div>
                </div>

                <div class="flex-grow flex flex-col px-2.5">
                    <div class="text-xs text-accent-gold uppercase font-semibold mb-2">{{ $product->category->name ?? 'Category' }}</div>
                    <h3 class="text-base font-black text-primary-dark mb-2 leading-snug">{{ $product->name }}</h3>
                    <p class="text-sm text-secondary-gray mb-3 flex-grow">{{ Str::limit($product->description, 60) }}</p>
                    <div class="text-sm text-accent-gold mb-3">★★★★★</div>
                </div>

                <div class="flex justify-between items-center pt-[15px] border-t border-border-gray">
                    <div class="text-lg font-black text-primary-dark">RS. {{ number_format($product->price, 2) }}</div>
                    <div class="flex gap-2">
                        <button class="w-9 h-9 border border-border-gray bg-white cursor-pointer flex items-center justify-center transition-all duration-300 hover:bg-primary-dark hover:text-white hover:border-primary-dark rounded-none text-sm" title="Add to Wishlist">♡</button>
                        <button class="bg-primary-dark text-white border border-primary-dark px-4 py-2.5 text-xs font-semibold cursor-pointer transition-all duration-300 hover:bg-accent-gold hover:border-accent-gold rounded flex items-center gap-1.5 shadow-sm active:shadow-none" onclick="addToCart({{ $product->id }})">🛒 Add</button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12 md:py-[60px] text-secondary-gray">
            <h2 class="text-2xl text-primary-dark mb-2.5">No New Arrivals Yet</h2>
            <p>Check back soon for our latest products</p>
            <a href="{{ route('shop') }}" class="inline-block mt-5 px-[30px] py-3 bg-primary-dark text-white no-underline transition-all duration-300 hover:bg-accent-gold">Continue Shopping</a>
        </div>
    @endif
</div>

<script>
function addToCart(productId) {
    fetch('{{ route('cart.add') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Added to cart!');
            // Update cart count in navigation
            updateCartCount();
        } else {
            alert(data.error || 'Error adding to cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error adding to cart');
    });
}

function updateCartCount() {
    fetch('{{ route('cart.count') }}')
        .then(response => response.json())
        .then(data => {
            const cartIcon = document.querySelector('[title="Shopping Cart"]');
            if (cartIcon && data.count > 0) {
                let countBadge = cartIcon.querySelector('.cart-count');
                if (!countBadge) {
                    countBadge = document.createElement('span');
                    countBadge.className = 'cart-count';
                    cartIcon.appendChild(countBadge);
                }
                countBadge.textContent = data.count;
            }
        })
        .catch(err => console.log('Cart count update failed'));
}
</script>
</x-app-layout>
