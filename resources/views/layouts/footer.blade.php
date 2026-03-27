<footer class="bg-primary-dark text-white mt-1">
    <div class="max-w-screen-2xl mx-auto px-5 py-12 md:py-[30px]">
        <div class="grid grid-cols-1 md:grid-cols-[repeat(auto-fit,minmax(250px,1fr))] gap-10 md:gap-10 mb-10">
            <div class="max-w-xs">
                <h4 class="text-lg font-bold mb-5 text-accent-gold">{{ \App\Models\Setting::get('store_name', 'SmartShop') }}</h4>
                <p class="mb-5">Discover premium products with a touch of luxury.</p>
                <p class="text-sm text-white/70">
                    📍 {{ \App\Models\Setting::get('store_address', '123 Shopping Ave, Metro City') }}<br>
                    📞 {{ \App\Models\Setting::get('store_phone', '+1 (555) 123-4567') }}<br>
                    ✉️ {{ \App\Models\Setting::get('store_email', 'hello@smartshop.com') }}
                </p>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-5 text-accent-gold">Categories</h4>
                <ul class="list-none p-0 m-0">
                    @foreach(\App\Models\Category::orderBy('name')->get() as $cat)
                        <li class="mb-[12px]"><a href="{{ url('/shop?category[]=' . $cat->id) }}" class="text-white/70 no-underline text-sm transition-colors duration-300 hover:text-accent-gold">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-5 text-accent-gold">Quick Links</h4>
                <ul class="list-none p-0 m-0">
                    <li class="mb-[12px]"><a href="{{ url('/') }}" class="text-white/70 no-underline text-sm transition-colors duration-300 hover:text-accent-gold">Home</a></li>
                    <li class="mb-[12px]"><a href="{{ url('/shop') }}" class="text-white/70 no-underline text-sm transition-colors duration-300 hover:text-accent-gold">Shop</a></li>
                    <li class="mb-[12px]"><a href="{{ url('/new-arrivals') }}" class="text-white/70 no-underline text-sm transition-colors duration-300 hover:text-accent-gold">New Arrivals</a></li>
                    <li class="mb-[12px]"><a href="{{ url('/cart') }}" class="text-white/70 no-underline text-sm transition-colors duration-300 hover:text-accent-gold">Cart</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 pt-[30px] flex flex-col md:flex-row justify-between items-center gap-5 md:gap-0">
            <p class="m-0 text-sm text-white/70">&copy; 2024 SmartShop. All rights reserved.</p>
            <div class="flex gap-5">
                <a href="#" class="w-9 h-9 border border-white/20 flex items-center justify-center rounded-full text-white cursor-pointer transition-all duration-300 no-underline hover:bg-accent-gold hover:border-accent-gold hover:text-primary-dark" title="Facebook">f</a>

                <a href="#" class="w-9 h-9 border border-white/20 flex items-center justify-center rounded-full text-white cursor-pointer transition-all duration-300 no-underline hover:bg-accent-gold hover:border-accent-gold hover:text-primary-dark" title="Twitter">𝕏</a>
                <a href="#" class="w-9 h-9 border border-white/20 flex items-center justify-center rounded-full text-white cursor-pointer transition-all duration-300 no-underline hover:bg-accent-gold hover:border-accent-gold hover:text-primary-dark" title="LinkedIn">in</a>
            </div>
        </div>
    </div>
</footer>
