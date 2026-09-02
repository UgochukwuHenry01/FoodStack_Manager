<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarketCore Manager</title>

    <meta name="description" content="MarketCore Manager - real-time food price tracking, food updates, Delicious Bite content, and marketplace integration.">
    <meta property="og:title" content="MarketCore Manager">
    <meta property="og:description" content="Real-time food price tracking and marketplace insights.">
    <meta property="og:image" content="{{ asset('images/og-image.svg') }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#22C55E">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <script type="application/ld+json">
        {!! str_replace(['"context":', '"type":'], ['"@context":', '"@type":'], json_encode([
            'context' => 'https://schema.org',
            'type' => 'Organization',
            'name' => 'MarketCore Manager',
            'url' => url('/'),
            'logo' => asset('images/logo.svg'),
            'sameAs' => []
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) !!}
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white text-gray-900">

    <a href="#main" class="sr-only focus:not-sr-only focus:inline-block px-4 py-2 bg-green-600 text-white rounded-md">Skip to main content</a>

    <!-- HERO SECTION -->
    <section id="main" role="main" class="relative min-h-screen flex items-center justify-center bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/sharon-pittaway-KUZnfk-2DSQ-unsplash.jpg') }}');">
        <div class="absolute inset-0 bg-green-950/75"></div>
        <div class="relative z-10 text-center px-4 sm:px-6 max-w-6xl mx-auto">
            <!-- Logo/Brand -->
            <div class="mb-8">
                <img src="{{ asset('images/logo.svg') }}" alt="MarketCore Manager Logo" class="w-20 h-20 mx-auto mb-4 opacity-90">
            </div>

            <!-- Main Headline -->
            <h1 class="text-4xl sm:text-6xl md:text-8xl font-extrabold text-white mb-6 leading-tight">
                Welcome to <span class="text-green-400">MarketCore Manager</span>
            </h1>

            <!-- Subheadline -->
            <p class="text-lg sm:text-xl md:text-2xl text-gray-200 mb-8 max-w-4xl mx-auto leading-relaxed">
                Revolutionize your food experience with real-time price tracking, insightful updates, engaging Delicious Bite content, and seamless marketplace integration.
            </p>

            <!-- Key Features List -->
            <div class="mb-10 max-w-4xl mx-auto">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-gray-200">
                    <div class="flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm font-medium">Real-time Tracking</span>
                    </div>
                    <div class="flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm font-medium">Food Updates</span>
                    </div>
                    <div class="flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm font-medium">Delicious Content</span>
                    </div>
                    <div class="flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm font-medium">Marketplace</span>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="mb-10 max-w-4xl mx-auto">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 text-white">
                    <div class="text-center">
                        <div class="text-2xl sm:text-3xl font-bold text-green-400 mb-1">10K+</div>
                        <div class="text-sm text-gray-300">Active Users</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl sm:text-3xl font-bold text-green-400 mb-1">500+</div>
                        <div class="text-sm text-gray-300">Chefs</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl sm:text-3xl font-bold text-green-400 mb-1">50K+</div>
                        <div class="text-sm text-gray-300">Products</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl sm:text-3xl font-bold text-green-400 mb-1">24/7</div>
                        <div class="text-sm text-gray-300">Support</div>
                    </div>
                </div>
            </div>

            <!-- Call to Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-6">
                @guest
                    <a href="{{ route('register') }}"
                       class="px-8 sm:px-10 py-4 sm:py-5 bg-green-600 text-white font-bold text-lg rounded-full shadow-2xl hover:bg-green-500 hover:scale-105 focus:outline-none focus:ring-4 focus:ring-green-400 transition-all duration-300 transform">
                        Get Started Free
                    </a>
                    <a href="{{ route('login') }}"
                       class="px-8 sm:px-10 py-4 sm:py-5 bg-transparent border-2 border-green-400 text-white font-bold text-lg rounded-full shadow-xl hover:bg-green-400 hover:text-black hover:scale-105 focus:outline-none focus:ring-4 focus:ring-green-400 transition-all duration-300">
                        Sign In
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                       class="px-8 sm:px-10 py-4 sm:py-5 bg-green-600 text-white font-bold text-lg rounded-full shadow-lg hover:bg-green-500 focus:outline-none focus:ring-4 focus:ring-green-400 transition-all duration-300">
                        Go to Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-8 sm:px-10 py-4 sm:py-5 bg-transparent border-2 border-green-400 text-white font-bold text-lg rounded-full shadow-xl hover:bg-green-400 hover:text-green-950 focus:outline-none focus:ring-4 focus:ring-green-400 transition-all duration-300">
                            Logout
                        </button>
                    </form>
                @endguest
            </div>

            <!-- Trust Indicators -->
            <div class="mt-12 max-w-2xl mx-auto">
                <p class="text-sm text-gray-400 mb-4">Trusted by food lovers worldwide</p>
                <div class="flex justify-center items-center space-x-6 opacity-60">
                    <div class="text-white text-xs font-medium">SECURE</div>
                    <div class="w-1 h-1 bg-green-400 rounded-full"></div>
                    <div class="text-white text-xs font-medium">RELIABLE</div>
                    <div class="w-1 h-1 bg-green-400 rounded-full"></div>
                    <div class="text-white text-xs font-medium">FAST</div>
                </div>
            </div>
        </div>
    </section>




</body>
</html>
