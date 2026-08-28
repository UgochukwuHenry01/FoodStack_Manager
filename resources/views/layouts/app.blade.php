<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'FoodStack Manager' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

    <!-- NAVBAR -->
    <nav class="w-full bg-black text-white shadow-md fixed top-0 left-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            
            <!-- Logo -->
            <div class="text-2xl font-extrabold text-red-500">
                FoodStack
            </div>

            <!-- Nav Links -->
                <ul class="hidden md:flex space-x-6 items-center text-white font-semibold">
                <li><a class="hover:text-red-500 {{ request()->routeIs('dashboard') ? 'text-red-400' : '' }}" href="{{ route('dashboard') }}">Home</a></li>
                <li><a class="hover:text-red-500 {{ request()->routeIs('foodprice') ? 'text-red-400' : '' }}" href="{{ route('foodprice') }}">Tracker</a></li>
                <li><a class="hover:text-red-500 {{ request()->routeIs('postprice.index') ? 'text-red-400' : '' }}" href="{{ route('postprice.index') }}">Post Price</a></li>
                <li><a class="hover:text-red-500 {{ request()->routeIs('deliciousbites') ? 'text-red-400' : '' }}" href="{{ route('deliciousbites') }}">Delicious Bites</a></li>
                <li><a class="hover:text-red-500 {{ request()->routeIs('store') ? 'text-red-400' : '' }}" href="{{ route('store') }}">Store</a></li>

            
                @auth
                    <li>
                        <a class="hover:text-red-500" href="{{ route('supermarket.create') }}">
                            Register as Supermarket
                        </a>
                    </li>
                @endauth

                {{-- Global cart icon / count --}}
                <li>
                    <a id="globalCartBtn" class="flex items-center space-x-2 hover:text-red-500" href="{{ route('deliciousbites') }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4"/></svg>
                        <span>Cart</span>
                        <span id="globalCartCount" class="ml-1 bg-red-600 text-white text-xs rounded-full px-2 py-0.5">0</span>
                    </a>
                </li>
            </ul>

            <!-- User -->
            @auth
            <div class="hidden md:flex items-center space-x-4">
                <span class="text-gray-300">Hi, {{ Auth::user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="px-4 py-2 bg-red-600 hover:bg-red-500 rounded-lg font-bold text-white">
                        Logout
                    </button>
                </form>
            </div>
            @endauth

            <!-- Mobile Menu Button -->
            <button id="mobileBtn" class="md:hidden text-red-500 text-3xl">
                ☰
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden bg-black text-white md:hidden px-6 pb-4 space-y-4">
            <a class="block hover:text-red-500 {{ request()->routeIs('dashboard') ? 'text-red-400' : '' }}" href="{{ route('dashboard') }}">Home</a>
            <a class="block hover:text-red-500 {{ request()->routeIs('foodprice') ? 'text-red-400' : '' }}" href="{{ route('foodprice') }}">Tracker</a>
            <a class="block hover:text-red-500 {{ request()->routeIs('postprice.index') ? 'text-red-400' : '' }}" href="{{ route('postprice.index') }}">Post Price</a>
            <a class="block hover:text-red-500 {{ request()->routeIs('deliciousbites') ? 'text-red-400' : '' }}" href="{{ route('deliciousbites') }}">Delicious Bites</a>
            <a class="block hover:text-red-500 {{ request()->routeIs('store') ? 'text-red-400' : '' }}" href="{{ route('store') }}">Store</a>

            

            <a class="block hover:text-red-500 flex items-center space-x-2 {{ request()->routeIs('deliciousbites') ? 'text-red-400' : '' }}" href="{{ route('deliciousbites') }}">
                <span>Cart</span>
                <span id="mobileCartCount" class="ml-2 bg-red-600 text-white text-xs rounded-full px-2 py-0.5">0</span>
            </a>

            @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="block w-full px-4 py-2 bg-red-600 hover:bg-red-500 rounded-lg font-bold text-black">
                    Logout
                </button>
            </form>
            @endauth
        </div>
    </nav>

    <!-- Flash Messages -->
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- PAGE CONTENT -->
    <main>
        {{-- Support both legacy @section('content') and component slot usage --}}
        @if(isset($slot) && trim((string) $slot) !== '')
            {{ $slot }}
        @else
            @yield('content')
        @endif
    </main>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-gray-300 py-12 mt-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="col-span-1 md:col-span-2">
                    <h3 class="text-2xl font-bold text-white mb-4">FoodStack Manager</h3>
                    <p class="text-gray-400 mb-4">
                        Empowering Nigerians with smart food management tools for better living. Track prices, order meals, and shop smarter.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Home</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Price Tracker</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Post Prices</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Delicious Bites</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Buy.com Store</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Support</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Help Center</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Contact Us</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Privacy Policy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Terms of Service</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Community</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-500 text-sm">
                    &copy; {{ date('Y') }} FoodStack Manager. All Rights Reserved. | Empowering Nigerians with smart food solutions.
                </p>
            </div>
        </div>
    </footer>

    <!-- Mobile Menu Script -->
    <script>
        const btn = document.getElementById('mobileBtn');
        const menu = document.getElementById('mobileMenu');
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>

    <!-- Global cart count updater -->
    <script>
        function updateCartCount(){
            try{
                const cart = JSON.parse(localStorage.getItem('delish_cart') || '[]');
                const count = cart.reduce((s,i)=>s + (i.qty||0), 0);
                const g = document.getElementById('globalCartCount');
                const m = document.getElementById('mobileCartCount');
                if(g) g.textContent = count;
                if(m) m.textContent = count;
            }catch(e){ console.warn('cart read failed', e); }
        }
        document.addEventListener('DOMContentLoaded', updateCartCount);
        window.addEventListener('storage', function(e){ if(e.key==='delish_cart') updateCartCount(); });
    </script>

    {{-- Page-specific scripts --}}
    @stack('scripts')

</body>
</html>
