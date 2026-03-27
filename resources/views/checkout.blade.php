<x-app-layout>

<!-- Header Section -->
<div class="bg-gradient-to-br from-primary-dark via-slate-800 to-slate-900 py-16 md:py-20 relative overflow-hidden">
    <div class="absolute top-0 right-0 -mr-40 -mt-40 w-80 h-80 bg-accent-gold opacity-5 rounded-full"></div>
    <div class="max-w-7xl mx-auto px-4 md:px-6 relative z-10">
        <div class="flex items-center gap-3 mb-3">
            <span class="text-4xl">💳</span>
            <h1 class="text-4xl md:text-6xl font-black text-white">Secure Checkout</h1>
        </div>
        <p class="text-slate-200 text-lg font-medium">Complete your order with confidence</p>
    </div>
</div>

<!-- Progress Indicator -->
<div class="bg-gradient-to-r from-bg-light to-white border-b-2 border-border-gray">
    <div class="max-w-7xl mx-auto px-4 md:px-6 py-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-accent-gold to-yellow-500 text-white flex items-center justify-center font-bold text-lg shadow-lg">✓</div>
                <div>
                    <p class="text-xs text-secondary-gray uppercase font-bold tracking-wider">Step 1</p>
                    <span class="font-bold text-primary-dark">Cart Review</span>
                </div>
            </div>
            <div class="flex-1 h-1.5 bg-gradient-to-r from-accent-gold to-yellow-500 mx-4 rounded"></div>
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-accent-gold text-white flex items-center justify-center font-bold text-lg shadow-lg">2</div>
                <div>
                    <p class="text-xs text-secondary-gray uppercase font-bold tracking-wider">Step 2</p>
                    <span class="font-bold text-primary-dark">Shipping & Payment</span>
                </div>
            </div>
            <div class="flex-1 h-1.5 bg-border-gray mx-4 rounded"></div>
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-border-gray text-secondary-gray flex items-center justify-center font-bold text-lg">3</div>
                <div>
                    <p class="text-xs text-secondary-gray uppercase font-bold tracking-wider">Step 3</p>
                    <span class="font-semibold text-secondary-gray">Confirmation</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 md:px-6 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Form Section -->
        <div class="lg:col-span-2 space-y-6">
            <form class="space-y-6" method="POST" action="{{ route('checkout.process') }}">
                @csrf

                @if ($errors->any())
                    <div class="bg-gradient-to-r from-accent-red/10 to-red-50 border-l-4 border-accent-red px-6 py-5 rounded-r-xl shadow-md">
                        <p class="text-accent-red font-bold mb-3 flex items-center gap-2">❌ Please fix these errors</p>
                        <ul class="space-y-2">
                            @foreach ($errors->all() as $error)
                                <li class="text-accent-red text-sm flex items-start">
                                    <span class="mr-2">•</span>
                                    <span>{{ $error }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Shipping Information Card -->
                <div class="bg-white rounded-2xl shadow-md border border-border-gray p-8 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center gap-4 mb-8 pb-6 border-b-2 border-border-gray">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-accent-gold to-yellow-500 text-white flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2c5.523 0 10 4.477 10 10s-4.477 10-10 10S2 17.523 2 12 6.477 2 12 2zm0 2a8 8 0 100 16 8 8 0 000-16zm-1 5h2v6h-2v-6z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-secondary-gray uppercase font-bold tracking-wider">Section 1</p>
                            <h2 class="text-2xl font-bold text-primary-dark">🏠 Shipping Information</h2>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="first_name" class="block text-sm font-bold text-primary-dark mb-3 uppercase tracking-wide">First Name</label>
                            <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $user->name ?? '') }}" required class="w-full px-4 py-3 border-2 border-border-gray rounded-xl bg-white text-primary-dark transition-all duration-200 focus:border-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-opacity-30 hover:border-accent-gold/60 placeholder-gray-400">
                            @error('first_name')
                                <span class="text-accent-red text-xs mt-1.5 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="last_name" class="block text-sm font-bold text-primary-dark mb-3 uppercase tracking-wide">Last Name</label>
                            <input type="text" id="last_name" name="last_name" value="{{ old('last_name', '') }}" required class="w-full px-4 py-3 border-2 border-border-gray rounded-xl bg-white text-primary-dark transition-all duration-200 focus:border-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-opacity-30 hover:border-accent-gold/60 placeholder-gray-400">
                            @error('last_name')
                                <span class="text-accent-red text-xs mt-1.5 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-bold text-primary-dark mb-3 uppercase tracking-wide">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="w-full px-4 py-3 border-2 border-border-gray rounded-xl bg-white text-primary-dark transition-all duration-200 focus:border-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-opacity-30 hover:border-accent-gold/60 placeholder-gray-400">
                            @error('email')
                                <span class="text-accent-red text-xs mt-1.5 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-bold text-primary-dark mb-3 uppercase tracking-wide">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', '') }}" required class="w-full px-4 py-3 border-2 border-border-gray rounded-xl bg-white text-primary-dark transition-all duration-200 focus:border-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-opacity-30 hover:border-accent-gold/60 placeholder-gray-400">
                            @error('phone')
                                <span class="text-accent-red text-xs mt-1.5 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6 mt-6">
                        <div>
                            <label for="address" class="block text-sm font-bold text-primary-dark mb-3 uppercase tracking-wide">Street Address</label>
                            <input type="text" id="address" name="address" value="{{ old('address', '') }}" required class="w-full px-4 py-3 border-2 border-border-gray rounded-xl bg-white text-primary-dark transition-all duration-200 focus:border-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-opacity-30 hover:border-accent-gold/60 placeholder-gray-400">
                            @error('address')
                                <span class="text-accent-red text-xs mt-1.5 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                        <div>
                            <label for="city" class="block text-sm font-bold text-primary-dark mb-3 uppercase tracking-wide">City</label>
                            <input type="text" id="city" name="city" value="{{ old('city', '') }}" required class="w-full px-4 py-3 border-2 border-border-gray rounded-xl bg-white text-primary-dark transition-all duration-200 focus:border-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-opacity-30 hover:border-accent-gold/60 placeholder-gray-400">
                            @error('city')
                                <span class="text-accent-red text-xs mt-1.5 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="postal_code" class="block text-sm font-bold text-primary-dark mb-3 uppercase tracking-wide">Postal Code</label>
                            <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', '') }}" required class="w-full px-4 py-3 border-2 border-border-gray rounded-xl bg-white text-primary-dark transition-all duration-200 focus:border-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-opacity-30 hover:border-accent-gold/60 placeholder-gray-400">
                            @error('postal_code')
                                <span class="text-accent-red text-xs mt-1.5 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="country" class="block text-sm font-bold text-primary-dark mb-3 uppercase tracking-wide">Country</label>
                            <input type="text" id="country" name="country" value="{{ old('country', '') }}" required class="w-full px-4 py-3 border-2 border-border-gray rounded-xl bg-white text-primary-dark transition-all duration-200 focus:border-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-opacity-30 hover:border-accent-gold/60 placeholder-gray-400">
                            @error('country')
                                <span class="text-accent-red text-xs mt-1.5 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Payment Information Card -->
                <div class="bg-white rounded-2xl shadow-md border border-border-gray p-8 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center gap-4 mb-8 pb-6 border-b-2 border-border-gray">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-accent-gold to-yellow-500 text-white flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19.5 0h-15c-2.484 0-4.5 2.016-4.5 4.5v15c0 2.484 2.016 4.5 4.5 4.5h15c2.484 0 4.5-2.016 4.5-4.5v-15c0-2.484-2.016-4.5-4.5-4.5zm-15 3h15c.828 0 1.5.672 1.5 1.5v2.25h-18v-2.25c0-.828.672-1.5 1.5-1.5zm15 15h-15c-.828 0-1.5-.672-1.5-1.5v-8.25h18v8.25c0 .828-.672 1.5-1.5 1.5z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-secondary-gray uppercase font-bold tracking-wider">Secure</p>
                            <h2 class="text-2xl font-bold text-primary-dark">💰 Payment Details</h2>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="card_number" class="block text-sm font-bold text-primary-dark mb-3 uppercase tracking-wide">Card Number</label>
                            <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" value="{{ old('card_number', '') }}" maxlength="20" required class="w-full px-4 py-3 border-2 border-border-gray rounded-xl bg-white text-primary-dark transition-all duration-200 focus:border-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-opacity-30 hover:border-accent-gold/60 font-mono placeholder-gray-400">
                            @error('card_number')
                                <span class="text-accent-red text-xs mt-1.5 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label for="expiry" class="block text-sm font-bold text-primary-dark mb-3 uppercase tracking-wide">Expiry Date</label>
                            <input type="text" id="expiry" name="expiry" placeholder="MM/YY" value="{{ old('expiry', '') }}" maxlength="5" required class="w-full px-4 py-3 border-2 border-border-gray rounded-xl bg-white text-primary-dark transition-all duration-200 focus:border-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-opacity-30 hover:border-accent-gold/60 placeholder-gray-400">
                            @error('expiry')
                                <span class="text-accent-red text-xs mt-1.5 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="cvv" class="block text-sm font-bold text-primary-dark mb-3 uppercase tracking-wide">CVV</label>
                            <input type="text" id="cvv" name="cvv" placeholder="123" value="{{ old('cvv', '') }}" maxlength="4" required class="w-full px-4 py-3 border-2 border-border-gray rounded-xl bg-white text-primary-dark transition-all duration-200 focus:border-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-opacity-30 hover:border-accent-gold/60 placeholder-gray-400">
                            @error('cvv')
                                <span class="text-accent-red text-xs mt-1.5 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Security Info -->
                    <div class="mt-6 p-5 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border-2 border-green-200 flex items-start gap-3">
                        <svg class="w-6 h-6 text-green-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <p class="text-sm font-bold text-green-800 mb-1">🔒 Your payment is secure and encrypted</p>
                            <p class="text-xs text-green-700">Demo Mode: Use any valid card details for testing.</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4 mt-8">
                    <button type="submit" class="flex-1 py-4 bg-gradient-to-r from-accent-gold to-yellow-500 text-white font-bold rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-yellow-300 active:scale-95 flex items-center justify-center gap-2 transform hover:-translate-y-1 text-lg uppercase tracking-wide">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m8 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Place Order
                    </button>
                    <a href="{{ route('cart') }}" class="flex-1 py-4 bg-white border-3 border-primary-dark text-primary-dark font-bold rounded-xl transition-all duration-300 hover:bg-primary-dark hover:text-white hover:shadow-lg text-center flex items-center justify-center gap-2 uppercase tracking-wide">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Back to Cart
                    </a>
                </div>
            </form>
        </div>

        <!-- Order Summary Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-gradient-to-br from-white to-bg-light rounded-2xl shadow-lg border border-border-gray p-8 sticky top-24 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center gap-4 mb-8 pb-6 border-b-2 border-border-gray">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-accent-gold to-yellow-500 text-white flex items-center justify-center shadow-lg">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-secondary-gray uppercase font-bold tracking-wider">Review</p>
                        <h3 class="text-2xl font-bold text-primary-dark">📋 Order Summary</h3>
                    </div>
                </div>

                <!-- Items List -->
                <div class="space-y-4 mb-6 pb-6 border-b-2 border-border-gray max-h-72 overflow-y-auto">
                    @foreach($cartItems as $item)
                    <div class="flex justify-between items-start gap-3 p-3 bg-bg-light rounded-xl hover:bg-gray-200 transition-colors">
                        <div class="flex-1">
                            <p class="font-bold text-primary-dark text-sm">{{ $item->product->name }}</p>
                            <p class="text-xs text-secondary-gray mt-1.5 font-medium">Qty: <span class="text-accent-gold font-bold">{{ $item->quantity }}</span></p>
                        </div>
                        <p class="font-black text-accent-gold text-sm whitespace-nowrap">RS. {{ number_format($item->product->price * $item->quantity, 0) }}</p>
                    </div>
                    @endforeach
                </div>

                <!-- Pricing -->
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between text-sm">
                        <span class="text-secondary-gray font-semibold">Subtotal</span>
                        <span class="font-bold text-primary-dark">RS. {{ number_format($total, 0) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-secondary-gray font-semibold">Shipping</span>
                        <span class="font-bold text-green-600 flex items-center gap-1">✓ Free</span>
                    </div>
                    <div class="flex justify-between text-sm pb-4 border-b-2 border-border-gray">
                        <span class="text-secondary-gray font-semibold">Tax (10%)</span>
                        <span class="font-bold text-primary-dark">RS. {{ number_format($total * 0.1, 0) }}</span>
                    </div>
                </div>

                <!-- Total -->
                <div class="bg-gradient-to-r from-accent-gold/15 via-yellow-50 to-accent-gold/10 rounded-xl p-5 border-2 border-accent-gold/40 mb-6">
                    <div class="flex justify-between items-center">
                        <span class="text-base font-black text-primary-dark uppercase tracking-wide">Total</span>
                        <span class="text-3xl font-black text-accent-gold">RS. {{ number_format($total * 1.1, 0) }}</span>
                    </div>
                </div>

                <!-- Trust Badges -->
                <div class="space-y-3 pt-4 border-t-2 border-border-gray">
                    <div class="flex items-center gap-2 text-xs text-secondary-gray font-semibold">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>100% Secure Checkout</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-secondary-gray font-semibold">
                        <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>Encrypted Payment</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-secondary-gray font-semibold">
                        <svg class="w-5 h-5 text-accent-gold" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>Money Back Guarantee</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</x-app-layout>
