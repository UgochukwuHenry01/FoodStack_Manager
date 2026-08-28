@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 via-green-50 to-gray-50">
    
    <!-- ENHANCED HERO SECTION -->
    <div class="bg-gradient-to-r from-green-700 via-green-600 to-emerald-600 text-white relative overflow-hidden">
        <!-- Decorative elements -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full -mr-48 -mt-48"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white rounded-full -ml-24 -mb-24"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">
            <!-- Trust Badges -->
            <div class="flex flex-wrap gap-4 mb-8 justify-between items-start">
                <div class="flex gap-6">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 6.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z"></path>
                            <path fill-rule="evenodd" d="M0 10a8 8 0 1116 0 8 8 0 01-16 0zm5-2.5a3.5 3.5 0 117 0 3.5 3.5 0 01-7 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-sm font-medium">{{ $approvedSupermarkets->count() }} Verified Stores</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M5.5 13a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.3A4.5 4.5 0 1113.5 13H11V9.413l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13H5.5z"></path>
                        </svg>
                        <span class="text-sm font-medium">Free Delivery on Orders</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"></path>
                        </svg>
                        <span class="text-sm font-medium">Secure Checkout</span>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-medium">{{ $products->count() }} Products Available</p>
                </div>
            </div>

            <!-- Main Hero Content -->
            <div class="grid md:grid-cols-2 gap-8 items-center py-8">
                <div>
                    <h1 class="text-5xl md:text-6xl font-bold mb-4 leading-tight">
                        Fresh Groceries,<br>One Platform
                    </h1>
                    <p class="text-xl text-green-100 mb-8 leading-relaxed">
                        Shop from multiple verified supermarkets. Compare prices, check quality, and get the best deals all in one place.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <button onclick="document.querySelector('[data-search]').focus()" class="bg-white text-green-700 px-8 py-3 rounded-lg font-semibold hover:bg-green-50 transition shadow-lg flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Start Shopping
                        </button>
                    </div>
                </div>
                <div class="hidden md:flex justify-center">
                    <div class="relative">
                        <div class="absolute inset-0 bg-white/10 rounded-3xl transform rotate-6"></div>
                        <svg class="w-full h-auto text-white relative z-10" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M100 350C100 350 80 280 80 200C80 120 100 100 200 100C300 100 320 120 320 200C320 280 300 350 200 350C100 350 100 350 100 350Z" fill="currentColor" opacity="0.1"></path>
                            <path d="M150 300L200 150L250 300Z" fill="currentColor" opacity="0.3"></path>
                            <circle cx="200" cy="200" r="80" fill="none" stroke="currentColor" stroke-width="2" opacity="0.2"></circle>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Search Bar -->
            <div class="mt-8 mb-0 -mx-4 -mb-12 px-4 pb-12">
                <form action="{{ route('store') }}" method="GET" class="flex gap-2">
                    <div class="flex-1 relative">
                        <svg class="w-5 h-5 text-gray-400 absolute left-4 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input type="text" name="search" data-search value="{{ request('search') }}" placeholder="Search for products..." 
                            class="w-full pl-12 pr-4 py-4 rounded-lg text-gray-900 shadow-lg focus:ring-2 focus:ring-green-400 focus:outline-none">
                    </div>
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-8 py-4 rounded-lg font-semibold transition shadow-lg">
                        Search
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT WITH SUPERMARKET SIDEBAR -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- LEFT SIDEBAR - SUPERMARKETS ONLY -->
            <div class="lg:w-80">
                <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-20">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                        </svg>
                        Our Supermarkets
                    </h3>

                    <!-- All Supermarkets -->
                    <div class="space-y-2 mb-6">
                        <a href="{{ route('store') }}" 
                            class="flex items-center px-4 py-3 rounded-lg font-medium transition {{ !request('supermarket') ? 'bg-green-50 text-green-700 border-l-4 border-green-600' : 'text-gray-700 hover:bg-gray-50' }}">
                            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V8zm0 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="flex-1">All Supermarkets</span>
                            <span class="text-xs bg-green-100 text-green-700 px-2.5 py-0.5 rounded-full font-semibold">{{ $approvedSupermarkets->count() }}</span>
                        </a>
                    </div>

                    <!-- Supermarket List -->
                    <div class="space-y-2 border-t pt-4">
                        @forelse($approvedSupermarkets as $supermarket)
                        <a href="{{ route('store', ['supermarket' => $supermarket->id]) }}" 
                            class="flex items-start px-4 py-3 rounded-lg transition {{ request('supermarket') == $supermarket->id ? 'bg-green-50 text-green-700 border-l-4 border-green-600' : 'text-gray-700 hover:bg-gray-50' }}">
                            <div class="flex-1 min-w-0">
                                <!-- Store Logo/Avatar -->
                                @if($supermarket->logo)
                                    <img src="{{ Storage::url($supermarket->logo) }}" alt="{{ $supermarket->name }}" class="w-10 h-10 rounded-full object-cover mb-2">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mb-2 text-green-700 font-bold text-sm">
                                        {{ substr($supermarket->name, 0, 1) }}
                                    </div>
                                @endif
                                <h4 class="font-semibold text-sm truncate">{{ $supermarket->name }}</h4>
                                <p class="text-xs {{ request('supermarket') == $supermarket->id ? 'text-green-600' : 'text-gray-500' }} truncate">{{ $supermarket->address }}</p>
                            </div>
                            <div class="ml-2 text-right">
                                <span class="text-xs {{ request('supermarket') == $supermarket->id ? 'text-green-700 font-semibold' : 'text-gray-500' }}">
                                    {{ $supermarket->user->products()->count() }}
                                </span>
                                <p class="text-xs text-gray-400">products</p>
                            </div>
                        </a>
                        @empty
                        <p class="text-center text-gray-500 py-4">No approved supermarkets yet</p>
                        @endforelse
                    </div>

                    <!-- Categories Filter -->
                    <div class="mt-8 pt-6 border-t">
                        <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM13 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2h-2zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM13 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2h-2z"></path>
                            </svg>
                            Categories
                        </h4>
                        <div class="space-y-2">
                            <a href="{{ route('store') }}" class="flex items-center px-3 py-2 rounded-lg {{ !request('category') ? 'bg-gray-100 text-gray-900 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
                                <span class="flex-1">All Items</span>
                            </a>
                            @foreach($categories as $category)
                            <a href="{{ route('store', ['category' => $category]) }}" 
                                class="flex items-center px-3 py-2 rounded-lg {{ request('category') == $category ? 'bg-gray-100 text-gray-900 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
                                <span class="flex-1 capitalize">{{ $category }}</span>
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Sort -->
                    <div class="mt-8 pt-6 border-t">
                        <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 3a1 1 0 000 2h11a1 1 0 100-2H3zM3 7a1 1 0 000 2h5a1 1 0 000-2H3zM3 11a1 1 0 100 2h4a1 1 0 100-2H3zM13 16a1 1 0 102 0v-5.586l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 101.414 1.414L13 10.414V16z"></path>
                            </svg>
                            Sort By
                        </h4>
                        <form action="{{ route('store') }}" method="GET" class="space-y-2">
                            @foreach(request()->except('sort') as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endforeach
                            <select name="sort" onchange="this.form.submit()" class="w-full px-3 py-2 border-2 border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 hover:border-gray-300 cursor-pointer">
                                <option value="">Most Relevant</option>
                                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Recently Added</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>

            <!-- RIGHT SECTION - PRODUCTS + ADD BUTTON -->
            <div class="flex-1">
                <!-- Top Action Bar -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
                    <!-- Results Info -->
                    <div>
                        <p class="text-sm text-gray-600">
                            @if(request('search'))
                                <strong>"{{ request('search') }}"</strong> — 
                            @endif
                            Showing <strong>{{ $products->count() }}</strong> of <strong>{{ $products->total() }}</strong> products
                        </p>
                    </div>

                    <!-- Right Side Actions -->
                    <div class="flex gap-3 w-full sm:w-auto">
                        <!-- Add Product Button (for supermarket owners) -->
                        @if(auth()->check() && $userSupermarket && $userSupermarket->is_approved)
                            <a href="{{ route('user.products.create') }}" class="flex items-center gap-2 bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white px-6 py-2.5 rounded-lg font-semibold transition-all shadow-md flex-1 sm:flex-none justify-center">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                                Add Product
                            </a>
                        @endif

                        <!-- Cart Button -->
                        <button onclick="toggleCartModal()" class="flex items-center gap-2 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white px-6 py-2.5 rounded-lg font-semibold transition-all shadow-md flex-1 sm:flex-none justify-center">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 6H6.28l-.31-1.243A1 1 0 005 3H3zM5 16a2 2 0 11-4 0 2 2 0 014 0zm7 0a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <span>Cart</span>
                            <span id="cartBadge" class="bg-white text-green-600 text-xs font-bold px-2.5 py-0.5 rounded-full ml-1">0</span>
                        </button>
                    </div>
                </div>

                <!-- Products Grid -->
                @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($products as $product)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 group">
                        <!-- Product Image -->
                        <div class="h-48 bg-gray-200 relative overflow-hidden">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                            <!-- Stock Badge -->
                            @if($product->stock > 0)
                                <span class="absolute top-3 right-3 bg-green-100 text-green-700 text-xs font-semibold px-2 py-1 rounded-full">In Stock</span>
                            @else
                                <span class="absolute top-3 right-3 bg-red-100 text-red-700 text-xs font-semibold px-2 py-1 rounded-full">Out of Stock</span>
                            @endif
                            <!-- Quick View -->
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <a href="{{ route('products.show', $product->id) }}" class="bg-white text-green-700 px-4 py-2 rounded-lg font-medium hover:bg-green-50 transition">
                                    View Details
                                </a>
                            </div>
                        </div>
                        
                        <!-- Product Info -->
                        <div class="p-5">
                            <!-- Category -->
                            @if($product->category)
                            <span class="text-xs text-green-600 font-medium">{{ $product->category }}</span>
                            @endif
                            
                            <!-- Product Name -->
                            <h3 class="font-bold text-lg text-gray-800 mt-1 mb-1 group-hover:text-green-600 transition-colors">
                                {{ $product->name }}
                            </h3>
                            
                            <!-- Supermarket -->
                            <p class="text-sm text-gray-500 mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                </svg>
                                {{ $product->user->supermarket?->name ?? $product->user->name }}
                            </p>
                            
                            <!-- Rating -->
                            @if($product->reviews && $product->reviews->count() > 0)
                            <div class="flex items-center mb-3">
                                @php $avgRating = $product->reviews->avg('rating'); @endphp
                                <div class="flex items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= round($avgRating))
                                            <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                        @endif
                                    @endfor
                                </div>
                                <span class="text-sm text-gray-500 ml-2">({{ $product->reviews->count() }})</span>
                            </div>
                            @endif
                            
                            <!-- Price & Add to Cart -->
                            <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                                <div>
                                    <span class="text-2xl font-bold text-green-600">₦{{ number_format($product->price, 2) }}</span>
                                    @if($product->stock > 0)
                                        <span class="text-xs text-green-500 ml-1">({{ $product->stock }} left)</span>
                                    @endif
                                </div>
                                <button onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, '{{ $product->image ?? '' }}')" 
                                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2
                                    {{ $product->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                    {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Add
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
                @else
                <!-- No Products -->
                <div class="bg-white rounded-xl shadow-md p-12 text-center">
                    <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">{{ $approvedSupermarkets->count() === 0 ? 'No Approved Supermarkets Yet' : 'No Products Found' }}</h3>
                    <p class="text-gray-500 mb-4">
                        @if($approvedSupermarkets->count() === 0)
                            No approved supermarkets are available right now. Please check back later!
                        @else
                            We couldn't find any products matching your criteria.
                        @endif
                    </p>
                    <a href="{{ route('store') }}" class="inline-block bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                        Clear Filters
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- CART MODAL -->
    <div id="cartModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 max-h-[80vh] overflow-hidden">
            <div class="p-4 border-b border-gray-200 flex items-center justify-between bg-green-600 text-white">
                <h3 class="font-bold text-lg">Shopping Cart</h3>
                <button onclick="toggleCartModal()" class="text-white hover:text-green-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div id="cartItems" class="p-4 max-h-64 overflow-y-auto">
                <p class="text-gray-500 text-center py-4">Your cart is empty</p>
            </div>
            <div class="p-4 border-t border-gray-200">
                <div class="flex items-center justify-between mb-4">
                    <span class="font-semibold text-gray-700">Total:</span>
                    <span id="cartTotal" class="text-2xl font-bold text-green-600">₦0.00</span>
                </div>
                <button onclick="proceedToCheckout()" class="w-full bg-green-500 hover:bg-green-600 text-white py-3 rounded-lg font-semibold transition-colors">
                    Proceed to Checkout
                </button>
            </div>
        </div>
    </div>

</div>

@endsection

@section('scripts')
<script>
    // Cart Management
    let cart = JSON.parse(localStorage.getItem('foodstack_cart') || '[]');

    function updateCartDisplay() {
        const cartItems = document.getElementById('cartItems');
        const cartTotal = document.getElementById('cartTotal');
        const cartBadge = document.getElementById('cartBadge');
        
        const count = cart.reduce((s, i) => s + (i.qty || 0), 0);
        cartBadge.textContent = count;

        if (cart.length === 0) {
            cartItems.innerHTML = '<p class="text-gray-500 text-center py-4">Your cart is empty</p>';
            cartTotal.textContent = '₦0.00';
            return;
        }

        let total = 0;
        let html = '';
        cart.forEach((item, index) => {
            const itemTotal = (item.price || 0) * (item.qty || 0);
            total += itemTotal;
            html += `
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gray-200 rounded-lg overflow-hidden">
                            ${item.image ? `<img src="/storage/${item.image}" class="w-full h-full object-cover">` : '<div class="w-full h-full flex items-center justify-center text-gray-400"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></div>'}
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">${item.name}</p>
                            <p class="text-sm text-gray-500">₦${Number(item.price).toFixed(2)} each</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button onclick="updateQuantity(${index}, -1)" class="w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-lg flex items-center justify-center">-</button>
                        <span class="w-8 text-center">${item.qty || 0}</span>
                        <button onclick="updateQuantity(${index}, 1)" class="w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-lg flex items-center justify-center">+</button>
                        <button onclick="removeFromCart(${index})" class="ml-2 text-red-500 hover:text-red-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            `;
        });
        
        cartItems.innerHTML = html;
        cartTotal.textContent = '₦' + total.toFixed(2);
    }

    function addToCart(id, name, price, image) {
        const existing = cart.find(item => item.id === id);
        if (existing) {
            existing.qty = (existing.qty || 0) + 1;
        } else {
            cart.push({ id, name, price, image, qty: 1 });
        }
        localStorage.setItem('foodstack_cart', JSON.stringify(cart));
        updateCartDisplay();
        
        // Show feedback
        const btn = event.target;
        const originalText = btn.innerHTML;
        btn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Added!';
        btn.classList.add('bg-green-600');
        setTimeout(() => {
            btn.innerHTML = originalText;
            btn.classList.remove('bg-green-600');
        }, 1500);
    }

    function updateQuantity(index, change) {
        if (cart[index]) {
            cart[index].qty = (cart[index].qty || 0) + change;
            if (cart[index].qty <= 0) {
                cart.splice(index, 1);
            }
            localStorage.setItem('foodstack_cart', JSON.stringify(cart));
            updateCartDisplay();
        }
    }

    function removeFromCart(index) {
        cart.splice(index, 1);
        localStorage.setItem('foodstack_cart', JSON.stringify(cart));
        updateCartDisplay();
    }

    function toggleCartModal() {
        const modal = document.getElementById('cartModal');
        modal.classList.toggle('hidden');
    }

    function proceedToCheckout() {
        if (cart.length === 0) {
            alert('Your cart is empty!');
            return;
        }
        // Store cart in session for checkout
        localStorage.setItem('foodstack_cart_checkout', JSON.stringify(cart));
        window.location.href = '{{ route("user.index") }}?checkout=1';
    }

    // Initialize cart display
    document.addEventListener('DOMContentLoaded', updateCartDisplay);
</script>
@endsection
