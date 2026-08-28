@extends('admin.layouts.app')

@section('admin-content')
<!-- Full-Width Hero Carousel -->
<div x-data="adminCarousel()" class="relative w-full h-80 overflow-hidden rounded-lg shadow-lg mb-8">
    <template x-for="(slide, index) in slides" :key="index">
        <div x-show="currentSlide === index" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 scale-105" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-500" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute inset-0">
            <img :src="slide.image" :alt="slide.alt" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-900 via-blue-800 to-transparent flex items-center">
                <div class="text-left text-white max-w-2xl ml-8 md:ml-16">
                    <h1 class="text-3xl md:text-4xl font-bold mb-2" x-text="slide.title"></h1>
                    <p class="text-lg md:text-xl text-blue-100" x-text="slide.description"></p>
                </div>
            </div>
        </div>
    </template>
    <!-- Navigation Buttons -->
    <button @click="prevSlide()" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white rounded-full p-3 transition-all duration-300 hover:scale-110">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
    </button>
    <button @click="nextSlide()" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white rounded-full p-3 transition-all duration-300 hover:scale-110">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
    </button>
    <!-- Indicators -->
    <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-3">
        <template x-for="(slide, index) in slides" :key="index">
            <button @click="goToSlide(index)" class="w-3 h-3 rounded-full transition-all duration-300 hover:scale-125" :class="currentSlide === index ? 'bg-white scale-125' : 'bg-white/50 hover:bg-white/75'"></button>
        </template>
    </div>
</div>

<script>
    function adminCarousel() {
        return {
            currentSlide: 0,
            slides: [
                {
                    image: 'images/foodstak.jpg',
                    alt: 'Admin Overview',
                    title: 'FoodStack Admin Dashboard',
                    description: 'Monitor your platform performance and manage operations efficiently.'
                },
                {
                    image: 'images/track-price.jpg',
                    alt: 'Price Management',
                    title: 'Track Food Prices',
                    description: 'Keep track of market prices and help users make better decisions.'
                },
                {
                    image: 'images/spaghetti2.jpg',
                    alt: 'Order Management',
                    title: 'Manage Orders',
                    description: 'Oversee all orders and ensure smooth delivery operations.'
                },
                {
                    image: 'images/gloeries.jpg',
                    alt: 'User Management',
                    title: 'Manage Users',
                    description: 'Handle user registrations, chef approvals, and customer support.'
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

<div class="py-4">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-lg shadow-lg p-6 mb-6">
            <h1 class="text-2xl font-bold text-white mb-2">Welcome to Admin Dashboard!</h1>
            <p class="text-blue-100">Manage your FoodStack platform from here. Monitor activities, manage users, and oversee operations.</p>
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Users -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 transform hover:scale-105 transition-transform duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Users</p>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white">1,250</p>
                    </div>
                    <div class="bg-blue-100 dark:bg-blue-900 p-3 rounded-full">
                        <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm text-green-600">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>+12% this month</span>
                </div>
            </div>

            <!-- Total Orders -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 transform hover:scale-105 transition-transform duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Orders</p>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white">850</p>
                    </div>
                    <div class="bg-green-100 dark:bg-green-900 p-3 rounded-full">
                        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm text-green-600">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>+8% this month</span>
                </div>
            </div>

            <!-- Total Chefs -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 transform hover:scale-105 transition-transform duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Registered Chefs</p>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white">125</p>
                    </div>
                    <div class="bg-purple-100 dark:bg-purple-900 p-3 rounded-full">
                        <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm text-green-600">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>+5% this month</span>
                </div>
            </div>

            <!-- Total Revenue -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 transform hover:scale-105 transition-transform duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Revenue</p>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white">₦2.5M</p>
                    </div>
                    <div class="bg-yellow-100 dark:bg-yellow-900 p-3 rounded-full">
                        <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm text-green-600">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>+15% this month</span>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Quick Actions</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                <a href="{{ route('admin.chefs.index') }}" class="flex flex-col items-center p-4 bg-blue-50 dark:bg-blue-900 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-800 transition">
                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Chef Approvals</span>
                </a>
                <a href="{{ route('admin.orders') }}" class="flex flex-col items-center p-4 bg-green-50 dark:bg-green-900 rounded-lg hover:bg-green-100 dark:hover:bg-green-800 transition">
                    <svg class="w-8 h-8 text-green-600 dark:text-green-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">View Orders</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex flex-col items-center p-4 bg-purple-50 dark:bg-purple-900 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-800 transition">
                    <svg class="w-8 h-8 text-purple-600 dark:text-purple-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Manage Users</span>
                </a>
                <a href="{{ route('admin.products') }}" class="flex flex-col items-center p-4 bg-orange-50 dark:bg-orange-900 rounded-lg hover:bg-orange-100 dark:hover:bg-orange-800 transition">
                    <svg class="w-8 h-8 text-orange-600 dark:text-orange-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Products</span>
                </a>
                <a href="{{ route('admin.notifications') }}" class="flex flex-col items-center p-4 bg-red-50 dark:bg-red-900 rounded-lg hover:bg-red-100 dark:hover:bg-red-800 transition">
                    <svg class="w-8 h-8 text-red-600 dark:text-red-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Notifications</span>
                </a>
                <a href="{{ route('admin.settings') }}" class="flex flex-col items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                    <svg class="w-8 h-8 text-gray-600 dark:text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Settings</span>
                </a>
            </div>
        </div>

        <!-- Recent Orders & Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Recent Orders -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Recent Orders</h2>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="bg-green-100 dark:bg-green-900 p-2 rounded-full">
                                <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800 dark:text-white">Order #1234</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">John Doe - Jollof Rice</p>
                            </div>
                        </div>
                        <span class="text-green-600 font-medium">₦2,500</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="bg-yellow-100 dark:bg-yellow-900 p-2 rounded-full">
                                <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800 dark:text-white">Order #1235</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Jane Smith - Fried Rice</p>
                            </div>
                        </div>
                        <span class="text-yellow-600 font-medium">₦3,000</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="bg-blue-100 dark:bg-blue-900 p-2 rounded-full">
                                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800 dark:text-white">Order #1236</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Mike Johnson - Pounded Yam</p>
                            </div>
                        </div>
                        <span class="text-blue-600 font-medium">₦1,800</span>
                    </div>
                </div>
                <a href="{{ route('admin.orders') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-medium">View All Orders →</a>
            </div>

            <!-- Pending Chef Approvals -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Pending Chef Approvals</h2>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <img src="https://ui-avatars.com/api/?name=Chef+1&background=random" alt="Chef" class="w-10 h-10 rounded-full">
                            <div>
                                <p class="font-medium text-gray-800 dark:text-white">Chef David</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Specializing in Nigerian cuisine</p>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <button class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">Approve</button>
                            <button class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">Reject</button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <img src="https://ui-avatars.com/api/?name=Chef+2&background=random" alt="Chef" class="w-10 h-10 rounded-full">
                            <div>
                                <p class="font-medium text-gray-800 dark:text-white">Chef Sarah</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Pastry specialist</p>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <button class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">Approve</button>
                            <button class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">Reject</button>
                        </div>
                    </div>
                </div>
                <a href="{{ route('admin.chefs.index') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-medium">View All Chefs →</a>
            </div>
        </div>

        <!-- Recent Users & Price Updates -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Users -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">New Users</h2>
                <div class="space-y-3">
                    <div class="flex items-center space-x-3 p-2 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg">
                        <img src="https://ui-avatars.com/api/?name=User+1&background=random" alt="User" class="w-8 h-8 rounded-full">
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 dark:text-white">Alice Johnson</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">alice@example.com</p>
                        </div>
                        <span class="text-xs text-gray-500">2 hours ago</span>
                    </div>
                    <div class="flex items-center space-x-3 p-2 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg">
                        <img src="https://ui-avatars.com/api/?name=User+2&background=random" alt="User" class="w-8 h-8 rounded-full">
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 dark:text-white">Bob Williams</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">bob@example.com</p>
                        </div>
                        <span class="text-xs text-gray-500">5 hours ago</span>
                    </div>
                    <div class="flex items-center space-x-3 p-2 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg">
                        <img src="https://ui-avatars.com/api/?name=User+3&background=random" alt="User" class="w-8 h-8 rounded-full">
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 dark:text-white">Charlie Brown</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">charlie@example.com</p>
                        </div>
                        <span class="text-xs text-gray-500">1 day ago</span>
                    </div>
                </div>
                <a href="{{ route('admin.users.index') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-medium">View All Users →</a>
            </div>

            <!-- Price Updates -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Recent Price Updates</h2>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-2 border-b border-gray-200 dark:border-gray-700">
                        <div>
                            <p class="font-medium text-gray-800 dark:text-white">Rice (1 cup)</p>
                            <p class="text-sm text-green-600">↓ Decreased by 5%</p>
                        </div>
                        <span class="font-bold text-gray-800 dark:text-white">₦450 → ₦420</span>
                    </div>
                    <div class="flex items-center justify-between p-2 border-b border-gray-200 dark:border-gray-700">
                        <div>
                            <p class="font-medium text-gray-800 dark:text-white">Tomatoes (1 basket)</p>
                            <p class="text-sm text-red-600">↑ Increased by 12%</p>
                        </div>
                        <span class="font-bold text-gray-800 dark:text-white">₦2,000 → ₦2,400</span>
                    </div>
                    <div class="flex items-center justify-between p-2 border-b border-gray-200 dark:border-gray-700">
                        <div>
                            <p class="font-medium text-gray-800 dark:text-white">Garlic (1 wrap)</p>
                            <p class="text-sm text-green-600">↓ Decreased by 3%</p>
                        </div>
                        <span class="font-bold text-gray-800 dark:text-white">₦300 → ₦290</span>
                    </div>
                </div>
                <a href="{{ route('admin.foodprice.index') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-medium">View All Prices →</a>
            </div>
        </div>

    </div>
</div>
@endsection
