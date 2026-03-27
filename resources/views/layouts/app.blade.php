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


        
        <!-- Tailwind CSS CDN for prototyping -->
        <script src="https://cdn.tailwindcss.com"></script>
        @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/app.js'])
    </head>
    <body>
        <!-- Navigation -->
        @include('layouts.navigation')

        <!-- Main Content -->
        <main>
            {{ $slot }}
        </main>

        <!-- Footer -->
        @include('layouts.footer')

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

            // Add cart count on page load
            function updateCartCount() {
                fetch('{{ route("cart.count") }}')
                    .then(response => response.json())
                    .then(data => {
                        const cartIcon = document.querySelector('[title="Shopping Cart"]');
                        if (cartIcon) {
                            let countBadge = cartIcon.querySelector('.cart-count');
                            if (data.count > 0) {
                                if (!countBadge) {
                                    countBadge = document.createElement('span');
                                    countBadge.className = 'cart-count absolute -top-2 -right-2 bg-accent-gold text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center';
                                    cartIcon.appendChild(countBadge);
                                }
                                countBadge.textContent = data.count;
                                countBadge.classList.remove('hidden');
                            } else if (countBadge) {
                                countBadge.classList.add('hidden');
                            }
                        }
                    })
                    .catch(err => console.log('Cart count update failed'));
            }

            updateCartCount();
        </script>
    </body>
</html>
