<header class="sticky top-0 z-40 bg-gradient-to-r from-slate-900 to-slate-800 shadow-lg">
    <div class="max-w-screen-2xl mx-auto px-5 py-4 flex justify-between items-center gap-8 pl-20 pr-20">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="text-3xl font-black text-white no-underline flex items-center gap-1 flex-shrink-0 hover:scale-105 transition-transform duration-300">
            Smart<span class="text-accent-gold font-allura text-2xl font-normal">Shop</span>
        </a>

        <!-- Main Navigation -->
        <nav class="flex-1 flex justify-center hidden lg:flex px-5">
            <ul class="flex gap-8 list-none m-0 p-0">
                <li>
                    <a href="{{ route('home') }}" class="text-slate-200 no-underline font-semibold text-1xl transition-all duration-300 pb-2 border-b-2 border-b-transparent hover:text-accent-gold hover:border-b-accent-gold relative group">
                        Home
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-accent-gold transition-all duration-300 group-hover:w-full"></span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('shop') }}" class="text-slate-200 no-underline font-semibold text-1xl transition-all duration-300 pb-2 border-b-2 border-b-transparent hover:text-accent-gold hover:border-b-accent-gold relative group">
                        Shop
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-accent-gold transition-all duration-300 group-hover:w-full"></span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('new-arrivals') }}" class="text-slate-200 no-underline font-semibold text-1xl transition-all duration-300 pb-2 border-b-2 border-b-transparent hover:text-accent-gold hover:border-b-accent-gold relative group">
                        New Arrivals
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-accent-gold transition-all duration-300 group-hover:w-full"></span>
                    </a>
                </li>
                
            </ul>
        </nav>

        <!-- Right Side Actions -->
        <div class="flex gap-4 items-center flex-shrink-0">
           
            <!-- Cart with Badge -->
            <a href="{{ route('cart') }}" class="relative group" title="Shopping Cart">
                <div class="bg-slate-700 hover:bg-slate-600 text-slate-200 cursor-pointer transition-all duration-300 p-2.5 rounded-lg hover:text-accent-gold text-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                    🛒
                </div>
                <span class="cart-count absolute -top-2 -right-2 bg-accent-gold text-slate-900 text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center hidden shadow-lg animate-pulse"></span>
            </a>

            <!-- User Menu / Auth -->
            @auth
                <div class="relative group">
                    <button class="bg-slate-700 hover:bg-slate-600 text-slate-200 cursor-pointer transition-all duration-300 p-2.5 rounded-lg text-lg group-hover:text-accent-gold">👤</button>
                    <div class="absolute top-full right-0 bg-white rounded-lg min-w-[220px] mt-2 shadow-2xl hidden group-hover:block z-40 overflow-hidden border border-slate-200">
                        <div class="bg-gradient-to-r from-slate-100 to-bg-light px-4 py-3 border-b border-border-gray">
                            <p class="text-sm font-bold text-primary-dark">{{ Auth::user()?->name }}</p>
                            <p class="text-xs text-secondary-gray">{{ Auth::user()?->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="block w-full px-4 py-3 text-left bg-none border-none text-primary-dark cursor-pointer no-underline transition-all duration-200 hover:bg-accent-gold hover:text-white font-medium text-sm">👤 My Profile</a>
                        @if(Auth::user()?->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="block w-full px-4 py-3 text-left bg-none border-none text-primary-dark cursor-pointer no-underline transition-all duration-200 hover:bg-blue-500 hover:text-white font-medium text-sm border-t border-border-gray">⚙️ Admin Dashboard</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-3 text-left bg-none border-none text-primary-dark cursor-pointer transition-all duration-200 hover:bg-red-500 hover:text-white border-t border-border-gray font-medium text-sm">🚪 Logout</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="flex gap-3 items-center border-l border-slate-700 pl-4">
                    <a href="{{ route('login') }}" class="px-4 py-2.5 bg-slate-700 text-slate-200 border border-slate-600 cursor-pointer font-semibold no-underline text-sm transition-all duration-300 hover:bg-slate-600 hover:text-white hover:border-slate-500 rounded-lg">Login</a>
                    <a href="{{ route('register') }}" class="px-4 py-2.5 bg-accent-gold text-slate-900 border border-accent-gold cursor-pointer font-semibold no-underline text-sm transition-all duration-300 hover:bg-yellow-500 hover:border-yellow-500 rounded-lg shadow-md hover:shadow-lg">Sign Up</a>
                </div>
            @endauth
        </div>
    </div>
</header>

<div class="hidden fixed inset-0 bg-black/90 z-50 flex items-center justify-center" id="searchPopup">
    <div class="w-11/12 max-w-md relative">
        <button class="absolute -top-10 right-0 bg-none border-none text-white text-4xl cursor-pointer p-0" onclick="closeSearch()">✕</button>
        <form action="{{ route('shop') }}" method="GET">
            <input type="text" name="search" class="w-full px-[15px] py-[15px] border-none border-b-2 border-accent-gold bg-transparent text-white text-lg outline-none placeholder:text-white/50" placeholder="Search products..." autofocus>
        </form>
    </div>
</div>

<script>
    function openSearch() {
        document.getElementById('searchPopup').classList.remove('hidden');
        document.querySelector('.search-input').focus();
    }
    function closeSearch() {
        document.getElementById('searchPopup').classList.add('hidden');
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeSearch();
    });
</script>
