<x-app-layout>

<div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="text-3xl md:text-4xl font-black text-primary-dark mb-8">Shopping Cart</h1>

    <div class="flex flex-col lg:flex-row gap-8">
        <div class="flex-1 space-y-6">
            @if($cartItems->count() > 0)
                @foreach($cartItems as $item)
                <div class="flex flex-col md:flex-row gap-6 bg-white rounded-lg shadow-sm border border-border-gray p-5 items-center">
                    <div class="w-28 h-28 bg-bg-light rounded-lg overflow-hidden flex-shrink-0 flex items-center justify-center">
                        @if($item->product->image)
                            <img src="{{ Storage::url($item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-16 h-16 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                            </svg>
                        @endif
                    </div>
                    <div class="flex-1 flex flex-col md:flex-row md:items-center gap-4 w-full">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-primary-dark mb-1">{{ $item->product->name }}</h3>
                            <div class="text-xs text-secondary-gray mb-2">{{ $item->product->category->name ?? 'Category' }}</div>
                            <div class="text-base font-bold text-primary-dark mb-2" data-unit-price="{{ $item->product->price }}">RS. {{ number_format($item->product->price, 2) }}</div>
                            <div class="flex items-center gap-2 bg-bg-light px-2 py-1 rounded-lg w-fit">
                                <button type="button" class="bg-none border-none text-primary-dark cursor-pointer text-lg w-7 h-7 flex items-center justify-center transition-colors hover:text-accent-gold" onclick="updateQuantityAjax(this, {{ $item->id }}, -1)">−</button>
                                <input type="number" class="w-12 text-center border-none bg-none font-semibold text-primary-dark" value="{{ $item->quantity }}" readonly>
                                <button type="button" class="bg-none border-none text-primary-dark cursor-pointer text-lg w-7 h-7 flex items-center justify-center transition-colors hover:text-accent-gold" onclick="updateQuantityAjax(this, {{ $item->id }}, 1)">+</button>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-2 min-w-[120px]">
                            <div class="text-lg font-bold text-primary-dark" data-total-price>RS. {{ number_format($item->product->price * $item->quantity, 2) }}</div>
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-accent-red text-white px-3 py-1 rounded-md text-xs font-semibold shadow-md transition-all hover:bg-red-600 hover:shadow-lg cursor-pointer border-none">Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="bg-white rounded-lg shadow-sm border border-border-gray p-12 text-center text-secondary-gray">
                    <h2 class="text-2xl text-primary-dark mb-4">Your Cart is Empty</h2>
                    <p class="mb-6">Looks like you haven't added anything yet. Start shopping to fill your cart!</p>
                    <a href="{{ route('shop') }}" class="inline-block px-8 py-3 bg-primary-dark text-white rounded-lg font-semibold transition-all hover:bg-accent-gold">Start Shopping</a>
                </div>
            @endif
        </div>

        <div class="w-full lg:w-[350px] h-fit bg-bg-light rounded-lg shadow-sm border border-border-gray p-8 sticky top-10 self-start">
            <div class="text-xl font-bold text-primary-dark mb-6 pb-3 border-b border-border-gray">Order Summary</div>
            <div class="flex justify-between mb-4 text-base">
                <span>Subtotal</span>
                <span class="order-summary-subtotal">RS. {{ number_format($total, 2) }}</span>
            </div>
            <div class="flex justify-between mb-4 text-base">
                <span>Shipping</span>
                <span>Free</span>
            </div>
            <div class="flex justify-between mb-6 text-base pb-4 border-b border-border-gray">
                <span>Tax</span>
                <span class="order-summary-tax">RS. {{ number_format($total * 0.1, 2) }}</span>
            </div>
            <div class="flex justify-between text-lg font-bold text-primary-dark mb-6">
                <span>Total</span>
                <span class="order-summary-total">RS. {{ number_format($total * 1.1, 2) }}</span>
            </div>
            <button class="w-full py-3 bg-primary-dark text-white rounded-lg font-bold cursor-pointer transition-all hover:bg-accent-gold text-base mb-3" onclick="window.location.href='{{ route('checkout') }}'">Proceed to Checkout</button>
            <a href="{{ route('shop') }}" class="w-full py-3 bg-white text-primary-dark border border-border-gray rounded-lg font-semibold cursor-pointer transition-all hover:border-primary-dark hover:bg-bg-light no-underline text-center text-base block">Continue Shopping</a>
        </div>
    </div>
</div>

<script>
function updateQuantityAjax(btn, itemId, change) {
    // Find the quantity input (it's a sibling in the flex container)
    const input = btn.parentElement.querySelector('input[type="number"]');
    if (!input) {
        console.error('Could not find quantity input');
        return;
    }
    
    let currentQty = parseInt(input.value);
    let newQty = Math.max(1, currentQty + change);
    if (newQty === currentQty) return;

    fetch(`/cart/${itemId}/ajax-update`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify({ quantity: newQty })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            console.log('Update successful:', data);
            // Update quantity input
            input.value = data.quantity;
            
            // Find the main cart item container by going up to find bg-white class
            const cartItemContainer = btn.closest('[class*="bg-white"]');
            
            if (cartItemContainer) {
                // Find and update the item total price
                const totalPriceElem = cartItemContainer.querySelector('[data-total-price]');
                if (totalPriceElem) {
                    console.log('Updating item total from', totalPriceElem.textContent, 'to RS.', data.item_total);
                    totalPriceElem.textContent = 'RS. ' + data.item_total;
                } else {
                    console.error('Could not find [data-total-price] element');
                }
            } else {
                console.error('Could not find cart item container');
            }
            
            // Update order summary
            const subtotalElem = document.querySelector('.order-summary-subtotal');
            const taxElem = document.querySelector('.order-summary-tax');
            const totalElem = document.querySelector('.order-summary-total');
            
            if (subtotalElem) subtotalElem.textContent = 'RS. ' + data.subtotal;
            if (taxElem) taxElem.textContent = 'RS. ' + data.tax;
            if (totalElem) totalElem.textContent = 'RS. ' + data.total;
        } else {
            console.error('Update failed:', data);
            alert(data.error || 'Error updating cart.');
        }
    })
    .catch(err => {
        console.error('Fetch error:', err);
        alert('Error updating cart.');
    });
}
</script>
</x-app-layout>
