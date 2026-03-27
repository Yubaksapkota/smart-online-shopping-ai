@extends('admin.layout')

@section('page-title', 'Settings')

@section('content')
<div class="max-w-2xl">
    @if (session('success'))
        <div class="px-[15px] py-[15px] mb-6 rounded bg-green-100 text-green-900 border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="px-[15px] py-[15px] mb-6 rounded bg-red-100 text-red-900 border border-red-300">
            <strong>Please fix the following errors:</strong>
            <ul class="ml-5 mt-[10px]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Store Settings -->
    <div class="bg-white rounded border border-border-gray p-6 mb-6 shadow-sm">
        <h2 class="text-xl text-primary-dark mb-5 pb-[15px] border-b-2 border-border-gray">Store Settings</h2>

        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf

            <div class="mb-5">
                <label for="store_name" class="block font-semibold mb-2 text-primary-dark">Store Name</label>
                <input type="text" id="store_name" name="store_name" value="{{ old('store_name', $store_name) }}" class="w-full px-3 py-3 border border-border-gray rounded font-jost text-sm text-primary-dark transition-all duration-300 focus:outline-none focus:border-accent-gold focus:ring-1 focus:ring-offset-0 focus:ring-accent-gold/10" required>
                @error('store_name')
                    <span class="text-red-600 text-xs mt-[5px] block">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-5">
                <label for="store_email" class="block font-semibold mb-2 text-primary-dark">Store Email</label>
                <input type="email" id="store_email" name="store_email" value="{{ old('store_email', $store_email) }}" class="w-full px-3 py-3 border border-border-gray rounded font-jost text-sm text-primary-dark transition-all duration-300 focus:outline-none focus:border-accent-gold focus:ring-1 focus:ring-offset-0 focus:ring-accent-gold/10" required>
                @error('store_email')
                    <span class="text-red-600 text-xs mt-[5px] block">{{ $message }}</span>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="store_phone" class="block font-semibold mb-2 text-primary-dark">Store Phone</label>
                    <input type="tel" id="store_phone" name="store_phone" placeholder="+977 00000000" value="{{ old('store_phone', $store_phone) }}" class="w-full px-3 py-3 border border-border-gray rounded font-jost text-sm text-primary-dark transition-all duration-300 focus:outline-none focus:border-accent-gold focus:ring-1 focus:ring-offset-0 focus:ring-accent-gold/10" required>
                    @error('store_phone')
                        <span class="text-red-600 text-xs mt-[5px] block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="store_address" class="block font-semibold mb-2 text-primary-dark">Store Address</label>
                    <input type="text" id="store_address" name="store_address" value="{{ old('store_address', $store_address) }}" class="w-full px-3 py-3 border border-border-gray rounded font-jost text-sm text-primary-dark transition-all duration-300 focus:outline-none focus:border-accent-gold focus:ring-1 focus:ring-offset-0 focus:ring-accent-gold/10" required>
                    @error('store_address')
                        <span class="text-red-600 text-xs mt-[5px] block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="flex gap-[15px] mt-[30px]">
                <button type="submit" class="bg-accent-gold text-white border-none px-[30px] py-3 rounded font-semibold cursor-pointer transition-all duration-300 hover:bg-yellow-700 hover:-translate-y-[2px] hover:shadow-lg hover:shadow-accent-gold/30">Save Settings</button>
                <a href="{{ route('admin.dashboard') }}" class="bg-white text-primary-dark border border-border-gray px-[30px] py-3 rounded font-semibold cursor-pointer transition-all duration-300 no-underline inline-block hover:bg-bg-light hover:border-primary-dark">Cancel</a>
            </div>
        </form>
    </div>

</div>

@endsection
