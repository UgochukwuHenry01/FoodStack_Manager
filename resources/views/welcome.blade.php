<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodStack Manager</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-black via-red-900 to-black text-white">

    <!-- MAIN CONTENT -->
    <div class="min-h-screen flex flex-col justify-center items-center px-6">

        <h1 class="text-5xl md:text-6xl font-extrabold text-center drop-shadow-xl animate-fade-in">
            Welcome to
            <span class="text-red-500">FoodStack Manager</span>
        </h1>

        <p class="mt-6 text-xl text-center max-w-2xl text-gray-300">
            Your premium platform for food updates, price tracking, Delicious Bite food content,
            and a powerful Buy.com shopping experience.
        </p>

        <div class="mt-10 flex space-x-6">
            <a href="{{ route('register') }}"
               class="px-8 py-4 bg-red-600 text-black font-bold rounded-xl shadow-2xl hover:bg-red-500 hover:scale-105 transition-all duration-300">
                Register
            </a>

            <a href="{{ route('login') }}"
               class="px-8 py-4 bg-black/40 border border-red-500 font-bold rounded-xl shadow-xl hover:bg-black/60 hover:scale-105 transition-all duration-300">
                Login
            </a>
        </div>

        <!-- FEATURES SECTION -->
        <div class="mt-24 w-full max-w-4xl">
            <div class="p-12 rounded-3xl bg-black/40 backdrop-blur-xl border border-red-700 shadow-2xl">
                <h2 class="text-3xl font-bold mb-6 text-red-500">
                    Why Choose FoodStack-Manager?
                </h2>

                <ul class="space-y-4 text-lg text-gray-200">
                    <li class="flex items-center">
                        <svg class="w-6 h-6 mr-3 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                  clip-rule="evenodd"></path>
                        </svg>
                        Real-time Food Price Tracking
                    </li>

                    <li class="flex items-center">
                        <svg class="w-6 h-6 mr-3 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                  clip-rule="evenodd"></path>
                        </svg>
                        Food Updates & Trends
                    </li>

                    <li class="flex items-center">
                        <svg class="w-6 h-6 mr-3 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                  clip-rule="evenodd"></path>
                        </svg>
                        Delicious Bite Food Blog
                    </li>

                    <li class="flex items-center">
                        <svg class="w-6 h-6 mr-3 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                  clip-rule="evenodd"></path>
                        </svg>
                        Buy.com Marketplace Integration
                    </li>
                </ul>
            </div>
        </div>

    </div>

    <!-- POWERFUL RED & BLACK FOOTER -->
    <footer class="bg-black/90 mt-20 py-12 text-white border-t border-red-700">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-3 gap-10">

            <div>
                <h3 class="text-2xl font-bold text-red-500 mb-3">FoodStack-Manager</h3>
                <p class="text-gray-300">
                    A revolutionary platform for food intelligence, analytics, and marketplace power.
                </p>
            </div>

            <div>
                <h3 class="text-xl font-semibold text-red-400 mb-3">Explore</h3>
                <ul class="space-y-2 text-gray-300">
                    <li><a href="#" class="hover:text-red-400">Food Updates</a></li>
                    <li><a href="#" class="hover:text-red-400">Price Tracker</a></li>
                    <li><a href="#" class="hover:text-red-400">Delicious Bite</a></li>
                    <li><a href="#" class="hover:text-red-400">Buy.com Market</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xl font-semibold text-red-400 mb-3">Contact</h3>
                <p class="text-gray-300">support@foodstack.com</p>
                <p class="text-gray-300">+234 (000) 000-0000</p>
            </div>
        </div>

        <div class="text-center mt-10 text-gray-400">
            © {{ date('Y') }} FoodStack-Manager — All Rights Reserved.
        </div>
    </footer>
</body>
</html>
