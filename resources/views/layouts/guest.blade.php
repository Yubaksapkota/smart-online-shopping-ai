<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SmartShop') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Allura&display=swap" rel="stylesheet">

        <!-- Styles -->

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-jost text-primary-dark bg-bg-light antialiased min-h-screen">
        <!-- Logo Header -->
        <div class="fixed top-5 left-5 z-10">
            <a href="{{ route('home') }}" class="text-2xl font-black text-primary-dark no-underline flex items-center gap-1">
                Smart<span class="text-accent-gold font-allura text-xl font-normal">Shop</span>
            </a>
        </div>

        <!-- Main Content -->
        <div class="flex items-center justify-center min-h-screen p-5">
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- Scripts -->
        <script>
            // Smooth scroll behavior
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        </script>
    </body>
</html>
