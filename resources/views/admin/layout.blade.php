<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - SmartShop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Allura&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/app.js'])
    <!-- Tailwind CSS CDN for prototyping -->
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/app.js'])

</head>

<body class="bg-bg-light text-primary-dark font-sans">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-slate-800 via-slate-900 to-slate-950 text-white fixed left-0 top-0 h-screen overflow-y-auto z-50 transform -translate-x-full transition-transform duration-300 md:translate-x-0 md:relative md:w-64 sidebar-menu shadow-2xl">
            <!-- Logo -->
            <div class="p-6 border-b border-slate-700/50">
                <h1 class="text-2xl font-black">Admin<span class="font-allura text-blue-400 text-lg ml-1">Panel</span></h1>
            </div>

            <!-- Menu -->
            <ul class="mt-8 space-y-1">
                <li><a href="{{ route('admin.dashboard') }}" @if(request()->route()->getName() === 'admin.dashboard') class="block px-6 py-3 bg-blue-600/20 text-blue-400 border-l-4 border-blue-400 rounded-sm shadow-sm" @else class="block px-6 py-3 text-slate-300 border-l-4 border-transparent hover:bg-slate-700/50 hover:text-blue-400 hover:border-blue-400 transition-all duration-300" @endif>Dashboard</a></li>
                <li><a href="{{ route('admin.products') }}" @if(str_contains(request()->route()->getName() ?? '', 'products')) class="block px-6 py-3 bg-blue-600/20 text-blue-400 border-l-4 border-blue-400 rounded-sm shadow-sm" @else class="block px-6 py-3 text-slate-300 border-l-4 border-transparent hover:bg-slate-700/50 hover:text-blue-400 hover:border-blue-400 transition-all duration-300" @endif>Products</a></li>
                <li><a href="{{ route('admin.categories.index') }}" @if(str_contains(request()->route()->getName() ?? '', 'categories')) class="block px-6 py-3 bg-blue-600/20 text-blue-400 border-l-4 border-blue-400 rounded-sm shadow-sm" @else class="block px-6 py-3 text-slate-300 border-l-4 border-transparent hover:bg-slate-700/50 hover:text-blue-400 hover:border-blue-400 transition-all duration-300" @endif>Categories</a></li>
                <li><a href="{{ route('admin.orders') }}" @if(str_contains(request()->route()->getName() ?? '', 'orders')) class="block px-6 py-3 bg-blue-600/20 text-blue-400 border-l-4 border-blue-400 rounded-sm shadow-sm" @else class="block px-6 py-3 text-slate-300 border-l-4 border-transparent hover:bg-slate-700/50 hover:text-blue-400 hover:border-blue-400 transition-all duration-300" @endif>Orders</a></li>
                <li><a href="{{ route('admin.users') }}" @if(str_contains(request()->route()->getName() ?? '', 'users')) class="block px-6 py-3 bg-blue-600/20 text-blue-400 border-l-4 border-blue-400 rounded-sm shadow-sm" @else class="block px-6 py-3 text-slate-300 border-l-4 border-transparent hover:bg-slate-700/50 hover:text-blue-400 hover:border-blue-400 transition-all duration-300" @endif>Users</a></li>

                <div class="mt-8 pt-6 border-t border-slate-700/50">
                    <h3 class="px-6 text-xs uppercase text-slate-400 font-semibold mb-3">Account</h3>
                    <ul class="space-y-1">
                        <li><a href="{{ route('admin.settings') }}" @if(request()->route()->getName() === 'admin.settings') class="block px-6 py-3 bg-blue-600/20 text-blue-400 border-l-4 border-blue-400 rounded-sm shadow-sm" @else class="block px-6 py-3 text-slate-300 border-l-4 border-transparent hover:bg-slate-700/50 hover:text-blue-400 hover:border-blue-400 transition-all duration-300" @endif>Settings</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit" class="w-full text-left px-6 py-3 text-slate-300 border-l-4 border-transparent hover:bg-slate-700/50 hover:text-blue-400 hover:border-blue-400 transition-all duration-300">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </ul>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col md:ml-0">
            <!-- Top Bar -->
            <div class="bg-white border-b border-border-gray shadow-sm p-4 md:p-6 flex justify-between items-center flex-wrap gap-4">
                <div class="flex items-center gap-4 flex-1">
                    <button class="md:hidden bg-primary-dark text-white px-3 py-2 rounded hover:bg-accent-gold transition-colors menu-toggle text-lg">☰</button>
                    <h2 class="text-xl md:text-2xl font-bold text-primary-dark">@yield('page-title', 'Dashboard')</h2>
                </div>
                <div class="flex items-center gap-4">
                    <div class="relative group">
                        <button class="bg-primary-dark text-white px-4 py-2 rounded font-semibold hover:bg-accent-gold transition-colors">{{ Auth::user()->name }}</button>
                        <div class="absolute right-0 mt-2 w-48 bg-white border border-border-gray rounded shadow-lg hidden group-hover:block z-50">
                            <a href="{{ route('admin.settings') }}" class="block px-4 py-2 text-primary-dark hover:bg-bg-light transition-colors">Settings</a>
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-border-gray">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-primary-dark hover:bg-bg-light transition-colors">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="flex-1 overflow-y-auto p-4 md:p-6">
                @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                    <strong class="block mb-2">Oops!</strong>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if (session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                    {{ session('success') }}
                </div>
                @endif

                @if (session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                    {{ session('error') }}
                </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.querySelector('.menu-toggle');
            const sidebar = document.querySelector('.sidebar-menu');

            if (!menuToggle || !sidebar) return;

            function toggleSidebar() {
                sidebar.classList.toggle('-translate-x-full');
                document.body.style.overflow = sidebar.classList.contains('-translate-x-full') ? 'auto' : 'hidden';
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                document.body.style.overflow = 'auto';
            }

            menuToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                toggleSidebar();
            });

            document.addEventListener('click', (e) => {
                if (!sidebar.classList.contains('-translate-x-full') && !sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                    closeSidebar();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !sidebar.classList.contains('-translate-x-full')) {
                    closeSidebar();
                }
            });

            sidebar.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 768) {
                        closeSidebar();
                    }
                });
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) {
                    sidebar.classList.remove('-translate-x-full');
                    document.body.style.overflow = 'auto';
                }
            });
        });
    </script>
</body>

</html>