@extends('layouts.app')

@section('content')
    <!-- Full-Width Hero Carousel -->
    <div x-data="carousel()" class="relative w-full h-screen overflow-hidden animate-fade-in">
        <template x-for="(slide, index) in slides" :key="index">
            <div x-show="currentSlide === index" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 scale-105" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-500" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute inset-0">
                <img :src="slide.image" :alt="slide.alt" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-black via-black/70 to-transparent flex items-center">
                    <div class="text-left text-white max-w-2xl ml-8 md:ml-16 animate-slide-up">
                        <h1 class="text-4xl md:text-6xl font-bold mb-4 text-white drop-shadow-lg" x-text="slide.title"></h1>
                        <p class="text-xl md:text-2xl mb-8 text-gray-200 drop-shadow-md" x-text="slide.description"></p>
                        <a href="#features" class="inline-block bg-red-600 hover:bg-red-700 text-white px-8 py-3 rounded-full font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl animate-pulse-slow">Explore Features</a>
                    </div>
                </div>
            </div>
        </template>
        <!-- Navigation Buttons -->
        <button @click="prevSlide()" class="absolute left-6 top-1/2 transform -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white rounded-full p-3 transition-all duration-300 hover:scale-110">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>
        <button @click="nextSlide()" class="absolute right-6 top-1/2 transform -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white rounded-full p-3 transition-all duration-300 hover:scale-110">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>
        <!-- Indicators -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-3">
            <template x-for="(slide, index) in slides" :key="index">
                <button @click="goToSlide(index)" class="w-3 h-3 rounded-full transition-all duration-300 hover:scale-125" :class="currentSlide === index ? 'bg-white scale-125' : 'bg-white/50 hover:bg-white/75'"></button>
            </template>
        </div>
    </div>

    <div class="py-16 bg-gradient-to-br from-gray-900 via-gray-800 to-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

            <script>
                function carousel() {
                    return {
                        currentSlide: 0,
                        slides: [
                            {
                                image: 'images/foodhub.jpg',
                                alt: 'Fresh Nigerian Food',
                                title: 'Welcome to MarketCore Manager',
                                description: 'Empowering Nigerians with smart food management tools for better living.'
                            },
                            {
                                image: 'images/food track.jpg',
                                alt: 'Market Prices',
                                title: 'Track Food Prices in Real-Time',
                                description: 'Stay informed about price fluctuations and make better budgeting decisions.'
                            },
                            {
                                image: 'images/post price.jpg',
                                alt: 'Posting current food item prices',
                                title: 'Post Current Item Prices',
                                description: 'Help shoppers make informed decisions by sharing accurate, up-to-date prices from your market.'
                            },
                            {
                                image: 'images/shopping groceries.jpg',
                                alt: 'Fresh Groceries',
                                title: 'Shop Groceries and Essentials',
                                description: 'Find everything you need with competitive prices and fast delivery.'
                            }
                        ],
                        nextSlide() {
                            this.currentSlide = (this.currentSlide + 1) % this.slides.length;
                        },
                        prevSlide() {
                            this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
                        },
                        goToSlide(index) {
                            this.currentSlide = index;
                        },
                        init() {
                            setInterval(() => {
                                this.nextSlide();
                            }, 5000); // Auto-slide every 5 seconds
                        }
                    }
                }
            </script>

            <!-- Features Section -->
            <div id="features" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- Food Price Tracker -->
                <div class="bg-gray-900 rounded-lg overflow-hidden transform hover:scale-105 transition-all duration-300 animate-fade-in-up">
                    <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Food Price Tracker" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-white mb-4">Food Price Tracker</h3>
                        <p class="text-gray-300 mb-4">Track the rising and falling of food prices in Nigerian markets. Stay informed to make better food planning, decision-making, and daily budgeting decisions. Save more by adjusting to price fluctuations in real-time.</p>
                        <ul class="list-disc list-inside text-sm text-gray-400 mb-4">
                            <li>Real-time price updates</li>
                            <li>Historical data analysis</li>
                            <li>Personalized alerts</li>
                        </ul>
                        <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition transform hover:scale-110">Start Tracking</a>
                    </div>
                </div>

                <!-- Posting Prices -->
                <div class="bg-gray-900 rounded-lg overflow-hidden transform hover:scale-105 transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.1s">
                    <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Posting Prices" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-white mb-4">Post Prices</h3>
                        <p class="text-gray-300 mb-4">Contribute to the community by posting current food prices. Help thousands of Nigerians adjust their food planning, make informed decisions, and budget effectively. Your posts empower others to save and thrive.</p>
                        <ul class="list-disc list-inside text-sm text-gray-400 mb-4">
                            <li>Easy price submission</li>
                            <li>Community-driven data</li>
                            <li>Impact thousands of lives</li>
                        </ul>
                        <a href="#" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition transform hover:scale-110">Post Now</a>
                    </div>
                </div>

                <!-- Delicious Bite Ordering -->
                <div class="bg-gray-900 rounded-lg overflow-hidden transform hover:scale-105 transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.2s">
                    <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Delicious Bite" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-white mb-4">Delicious Bite</h3>
                        <p class="text-gray-300 mb-4">Order already-made delicious meals in no time. Enjoy satisfying, high-quality food delivered to your satisfaction. From local delicacies to international cuisines, indulge in flavors that delight.</p>
                        <ul class="list-disc list-inside text-sm text-gray-400 mb-4">
                            <li>Quick ordering system</li>
                            <li>Wide variety of meals</li>
                            <li>Fast delivery</li>
                        </ul>
                        <a href="#" class="bg-orange-600 text-white px-4 py-2 rounded hover:bg-orange-700 transition transform hover:scale-110">Order Now</a>
                    </div>
                </div>

                <!-- Buy.com Groceries -->
                <div class="bg-gray-900 rounded-lg overflow-hidden transform hover:scale-105 transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.3s">
                    <img src="https://images.unsplash.com/photo-1556909114-4c36e03f7b4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Buy.com Groceries" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-white mb-4">Buy.com</h3>
                        <p class="text-gray-300 mb-4">Purchase groceries and essentials like sugar, milk, and more. Enjoy a seamless shopping experience with competitive prices, fast delivery, and a wide selection to meet all your needs.</p>
                        <ul class="list-disc list-inside text-sm text-gray-400 mb-4">
                            <li>Extensive product catalog</li>
                            <li>Secure payments</li>
                            <li>Home delivery</li>
                        </ul>
                        <a href="#" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition transform hover:scale-110">Shop Now</a>
                    </div>
                </div>

                <!-- Additional Feature: Community Insights -->
                <div class="bg-gray-900 rounded-lg overflow-hidden transform hover:scale-105 transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.4s">
                    <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Community Insights" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-white mb-4">Community Insights</h3>
                        <p class="text-gray-300 mb-4">Join discussions, share tips, and get insights from fellow Nigerians on food trends, recipes, and savings hacks. Build a supportive community for better food management.</p>
                        <ul class="list-disc list-inside text-sm text-gray-400 mb-4">
                            <li>Expert advice</li>
                            <li>Recipe sharing</li>
                            <li>Trend analysis</li>
                        </ul>
                        <a href="#" class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700 transition transform hover:scale-110">Join Community</a>
                    </div>
                </div>

                <!-- Additional Feature: Budget Planner -->
                <div class="bg-gray-900 rounded-lg overflow-hidden transform hover:scale-105 transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.5s">
                    <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Budget Planner" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-white mb-4">Budget Planner</h3>
                        <p class="text-gray-300 mb-4">Plan your meals and budget with our intelligent tools. Input your preferences and get personalized meal plans that fit your wallet and nutritional needs.</p>
                        <ul class="list-disc list-inside text-sm text-gray-400 mb-4">
                            <li>Custom meal plans</li>
                            <li>Cost estimation</li>
                            <li>Nutritional tracking</li>
                        </ul>
                        <a href="#" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition transform hover:scale-110">Plan Budget</a>
                    </div>
                </div>

            </div>

            <!-- Quick Actions -->
            <div class="bg-gray-900 rounded-lg shadow-lg p-8">
                <h2 class="text-3xl font-bold text-white mb-6 text-center">Quick Actions</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                    <a href="#" class="bg-blue-600 text-white p-4 rounded-lg hover:bg-blue-700 transition text-center transform hover:scale-110">
                        <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Track Prices
                    </a>
                    <a href="#" class="bg-green-600 text-white p-4 rounded-lg hover:bg-green-700 transition text-center transform hover:scale-110">
                        <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Post Price
                    </a>
                    <a href="#" class="bg-orange-600 text-white p-4 rounded-lg hover:bg-orange-700 transition text-center transform hover:scale-110">
                        <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        Order Meal
                    </a>
                    <a href="#" class="bg-purple-600 text-white p-4 rounded-lg hover:bg-purple-700 transition text-center transform hover:scale-110">
                        <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        Shop Groceries
                    </a>
                    <a href="#" class="bg-teal-600 text-white p-4 rounded-lg hover:bg-teal-700 transition text-center transform hover:scale-110">
                        <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        View Community
                    </a>
                    <a href="#" class="bg-green-600 text-white p-4 rounded-lg hover:bg-green-700 transition text-center transform hover:scale-110">
                        <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        Plan Budget
                    </a>
                </div>
            </div>

            <!-- Analytics Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-gray-900 rounded-lg shadow-md p-6 text-center">
                    <div class="text-4xl font-bold text-blue-600 mb-2">1,250</div>
                    <div class="text-gray-300">Total Price Posts</div>
                </div>
                <div class="bg-gray-900 rounded-lg shadow-md p-6 text-center">
                    <div class="text-4xl font-bold text-green-600 mb-2">850</div>
                    <div class="text-gray-300">Meals Ordered</div>
                </div>
                <div class="bg-gray-900 rounded-lg shadow-md p-6 text-center">
                    <div class="text-4xl font-bold text-purple-600 mb-2">₦2.5M</div>
                    <div class="text-gray-300">Savings Generated</div>
                </div>
                <div class="bg-gray-900 rounded-lg shadow-md p-6 text-center">
                    <div class="text-4xl font-bold text-orange-600 mb-2">5,200</div>
                    <div class="text-gray-300">Active Users</div>
                </div>
            </div>

            <!-- Notifications Panel -->
            <div x-data="{ open: false }" class="bg-gray-900 rounded-lg shadow-lg overflow-hidden">
                <div class="p-6 border-b border-gray-700">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-2xl font-bold text-white">Notifications & Updates</h3>
                        <svg class="w-6 h-6 transform transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                </div>
                <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 max-h-0" x-transition:enter-end="opacity-100 max-h-96" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 max-h-96" x-transition:leave-end="opacity-0 max-h-0" class="overflow-hidden">
                    <div class="p-6 space-y-4">
                        <div class="flex items-start space-x-4">
                            <div class="bg-blue-900 p-2 rounded-full">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-white font-semibold">Price Alert: Rice prices have increased by 15%</p>
                                <p class="text-gray-300 text-sm">2 hours ago</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="bg-green-900 p-2 rounded-full">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-white font-semibold">New Feature: Budget Planner is now available!</p>
                                <p class="text-gray-300 text-sm">1 day ago</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="bg-orange-900 p-2 rounded-full">
                                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-white font-semibold">Weekly Savings Report: You've saved ₦15,000 this week!</p>
                                <p class="text-gray-300 text-sm">3 days ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Call to Action -->
            <div class="bg-blue-600 text-white rounded-lg shadow-lg p-8 text-center">
                <h2 class="text-3xl font-bold mb-4">Ready to Transform Your Food Experience?</h2>
                <p class="text-xl mb-6">Join thousands of Nigerians using MarketCore Manager to track prices, order meals, and shop smarter.</p>
                <a href="#" class="bg-white text-blue-600 px-8 py-4 rounded-full font-semibold hover:bg-gray-100 transition">Get Started Today</a>
            </div>

        </div>
    </div>
@endsection
