<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SmartShopping</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-blue-50 min-h-screen flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <!-- Logo/Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-primary-dark to-blue-800 mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-black text-primary-dark">SmartShopping</h1>
            <p class="text-secondary-gray mt-2">Join us to start shopping smart</p>
        </div>

        <!-- Register Form Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
            <h2 class="text-2xl font-bold text-primary-dark mb-6">Create Account</h2>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-primary-dark mb-2">Full Name</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-secondary-gray" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="w-full pl-12 pr-4 py-3 border-2 border-border-gray rounded-lg bg-white text-primary-dark transition-all duration-200 focus:border-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-opacity-20 hover:border-accent-gold" placeholder="John Doe">
                    </div>
                    @error('name')
                        <p class="text-accent-red text-sm mt-2 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18.101 12.93a1 1 0 00-1.414-1.414L10 14.586l-6.687-6.687a1 1 0 00-1.414 1.414l8 8a1 1 0 001.414 0l8-8z" clip-rule="evenodd"/></path></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-primary-dark mb-2">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-secondary-gray" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="w-full pl-12 pr-4 py-3 border-2 border-border-gray rounded-lg bg-white text-primary-dark transition-all duration-200 focus:border-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-opacity-20 hover:border-accent-gold" placeholder="you@example.com">
                    </div>
                    @error('email')
                        <p class="text-accent-red text-sm mt-2 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18.101 12.93a1 1 0 00-1.414-1.414L10 14.586l-6.687-6.687a1 1 0 00-1.414 1.414l8 8a1 1 0 001.414 0l8-8z" clip-rule="evenodd"/></path></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-primary-dark mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-secondary-gray" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="new-password" class="w-full pl-12 pr-4 py-3 border-2 border-border-gray rounded-lg bg-white text-primary-dark transition-all duration-200 focus:border-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-opacity-20 hover:border-accent-gold" placeholder="••••••••">
                    </div>
                    @error('password')
                        <p class="text-accent-red text-sm mt-2 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18.101 12.93a1 1 0 00-1.414-1.414L10 14.586l-6.687-6.687a1 1 0 00-1.414 1.414l8 8a1 1 0 001.414 0l8-8z" clip-rule="evenodd"/></path></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-primary-dark mb-2">Confirm Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-secondary-gray" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full pl-12 pr-4 py-3 border-2 border-border-gray rounded-lg bg-white text-primary-dark transition-all duration-200 focus:border-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-opacity-20 hover:border-accent-gold" placeholder="••••••••">
                    </div>
                    @error('password_confirmation')
                        <p class="text-accent-red text-sm mt-2 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18.101 12.93a1 1 0 00-1.414-1.414L10 14.586l-6.687-6.687a1 1 0 00-1.414 1.414l8 8a1 1 0 001.414 0l8-8z" clip-rule="evenodd"/></path></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Terms & Conditions -->
                <div class="flex items-start gap-3 pt-2">
                    <input id="terms" type="checkbox" required class="w-5 h-5 rounded border-2 border-border-gray bg-white text-accent-gold focus:ring-2 focus:ring-accent-gold focus:ring-offset-0 cursor-pointer transition-all mt-0.5">
                    <label for="terms" class="text-sm text-secondary-gray cursor-pointer">
                        I agree to the <a href="#" class="text-accent-gold hover:text-yellow-600 font-semibold">Terms & Conditions</a> and <a href="#" class="text-accent-gold hover:text-yellow-600 font-semibold">Privacy Policy</a>
                    </label>
                </div>

                <!-- Register Button -->
                <button type="submit" class="w-full py-3 bg-gradient-to-r from-accent-gold to-yellow-500 text-white font-bold rounded-lg transition-all duration-200 hover:shadow-lg hover:shadow-yellow-200 hover:from-yellow-500 hover:to-accent-gold transform hover:scale-105 flex items-center justify-center gap-2 mt-6">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Create Account
                </button>
            </form>
        </div>

        <!-- Sign In Link -->
        <div class="mt-6 text-center">
            <p class="text-secondary-gray">Already have an account? <a href="{{ route('login') }}" class="text-primary-dark font-bold hover:text-blue-800 transition-colors duration-200">Sign in here</a></p>
        </div>

        <!-- Benefits -->
        <div class="mt-8 space-y-3 text-sm text-secondary-gray">
           
        </div>
    </div>
</body>
</html>
