@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 via-green-50 to-gray-50 pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Floating Cart Button -->
        <a href="{{ route('cart.index') }}" id="floatingCartBtn" class="hidden md:flex fixed z-50 bottom-8 right-8 bg-green-600 hover:bg-green-700 text-white rounded-full shadow-lg items-center px-5 py-3 text-lg font-bold transition-all duration-300" style="min-width:56px; min-height:56px;">
            <svg class="w-7 h-7 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.35 2.7A2 2 0 008.48 19h7.04a2 2 0 001.83-1.3L17 13M7 13h10"></path>
            </svg>
            <span>Cart</span>
            <span id="cartCount" class="ml-2 bg-white text-green-700 text-xs rounded-full px-2 py-0.5 font-bold">0</span>
        </a>
        
        <!-- Header -->
        <div class="mb-8 text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold text-green-700 mb-2">Shop Fresh Groceries</h1>
            <p class="text-lg md:text-xl text-gray-600">Browse products from verified supermarkets. Compare, shop, and enjoy fast delivery!</p>
        </div>

        @if($products->count() > 0 || $approvedSupermarkets->count() > 0)
        
        <!-- Approved Supermarkets Section -->
        @if($approvedSupermarkets->count() > 0)
        <div class="mb-10">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                Trusted Supermarkets
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($approvedSupermarkets as $approvedMarket)
                <a href="{{ route('supermarket.products', $approvedMarket->id) }}" class="bg-white border-2 border-gray-100 hover:border-green-400 rounded-xl p-4 text-center transition-all duration-300 hover:shadow-lg group">
                    @if($approvedMarket->logo)
                        <img src="{{ Storage::url($approvedMarket->logo) }}" alt="{{ $approvedMarket->name }}" class="w-16 h-16 mx-auto rounded-full object-cover mb-2 group-hover:scale-110 transition-transform">
                    @else
                        <div class="w-16 h-16 mx-auto rounded-full bg-green-100 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                            <span class="text-2xl font-bold text-green-600">{{ substr($approvedMarket->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <h3 class="font-semibold text-gray-800 text-sm group-hover:text-green-600 transition-colors truncate">{{ $approvedMarket->name }}</h3>
                    <p class="text-xs text-gray-500 mt-1 truncate">{{ $approvedMarket->address ?? 'View Products' }}</p>
                    <span class="inline-block mt-2 text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">
                        <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        Verified
                    </span>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Filter & Products Section -->
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters -->
            <div class="lg:w-72 flex-shrink-0">
                <div class="bg-white rounded-2xl shadow-md p-6 sticky top-28">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-lg text-gray-800">Filters</h3>
                        @if(array_filter(request()->query(), fn($value) => $value !== null && $value !== '') || request()->route()?->getName() === 'supermarket.products')
                        <a href="{{ route('store') }}" class="text-sm text-green-600 hover:text-green-700">Clear All</a>
                        @endif
                    </div>
                    
                    <form action="{{ route('store') }}" method="GET" class="space-y-5">
                        <!-- Search -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <div class="relative">
                                <input type="text" name="search" value="{{ request()->query('search') }}" placeholder="Search products..." 
                                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Categories -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Categories</label>
                            <div class="space-y-2 max-h-48 overflow-y-auto">
                                @forelse($categories as $category)
                                <label class="flex items-center">
                                    <input type="radio" name="category" value="{{ $category }}" {{ request()->query('category') == $category ? 'checked' : '' }} class="text-green-600 focus:ring-green-500">
                                    <span class="ml-2 text-sm text-gray-600">{{ $category }}</span>
                                </label>
                                @empty
                                <p class="text-sm text-gray-400">No categories available</p>
                                @endforelse
                            </div>
                            @if($categories->count() > 0)
                            <label class="flex items-center mt-2">
                                <input type="radio" name="category" value="" {{ !request()->query('category') ? 'checked' : '' }} class="text-green-600 focus:ring-green-500">
                                <span class="ml-2 text-sm text-gray-600">All Categories</span>
                            </label>
                            @endif
                        </div>

                        <!-- Supermarkets -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Supermarket</label>
                            <select name="supermarket" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                <option value="">All Supermarkets</option>
                                @forelse($approvedSupermarkets as $approvedMarket)
                                <option value="{{ $approvedMarket->id }}" {{ (request()->query('supermarket') == $approvedMarket->id || (isset($supermarket) && $supermarket->id == $approvedMarket->id)) ? 'selected' : '' }}>
                                    {{ $approvedMarket->name }}
                                </option>
                                @empty
                                @endforelse
                            </select>
                        </div>

                        <!-- Price Range -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Price Range (₦)</label>
                            <div class="flex items-center gap-2">
                                <input type="number" name="min_price" value="{{ request()->query('min_price') }}" placeholder="Min" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm">
                                <span class="text-gray-400">-</span>
                                <input type="number" name="max_price" value="{{ request()->query('max_price') }}" placeholder="Max" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm">
                            </div>
                        </div>

                        <!-- Sort -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                            <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                <option value="">Default</option>
                                <option value="newest" {{ request()->query('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                                <option value="price_low" {{ request()->query('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_high" {{ request()->query('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="name_asc" {{ request()->query('sort') == 'name_asc' ? 'selected' : '' }}>Name: A to Z</option>
                                <option value="name_desc" {{ request()->query('sort') == 'name_desc' ? 'selected' : '' }}>Name: Z to A</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg font-semibold transition-colors">
                            Apply Filters
                        </button>
                    </form>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="flex-1">
                <!-- Active Filters Display -->
                @if(array_filter(request()->query(), fn($value) => $value !== null && $value !== ''))
                <div class="mb-4 flex flex-wrap gap-2">
                    @if(request()->query('search'))
                    <span class="inline-flex items-center bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                        Search: "{{ request()->query('search') }}"
                        <a href="{{ route('store', array_merge(request()->query->all(), ['search' => ''])) }}" class="ml-2 hover:text-green-900">×</a>
                    </span>
                    @endif
                    @if(request()->query('category'))
                    <span class="inline-flex items-center bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                        Category: {{ request()->query('category') }}
                        <a href="{{ route('store', array_merge(request()->query->all(), ['category' => ''])) }}" class="ml-2 hover:text-blue-900">×</a>
                    </span>
                    @endif
                    @if(request()->query('supermarket'))
                    <span class="inline-flex items-center bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">
                        Supermarket
                        <a href="{{ route('store', array_merge(request()->query->all(), ['supermarket' => ''])) }}" class="ml-2 hover:text-purple-900">×</a>
                    </span>
                    @endif
                    @if(request()->query('min_price') || request()->query('max_price'))
                    <span class="inline-flex items-center bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm">
                        ₦{{ request()->query('min_price', 0) }} - ₦{{ request()->query('max_price', '∞') }}
                        <a href="{{ route('store', array_merge(request()->query->all(), ['min_price' => '', 'max_price' => ''])) }}" class="ml-2 hover:text-orange-900">×</a>
                    </span>
                    @endif
                </div>
                @endif

                <!-- Results Count -->
                <p class="text-gray-500 mb-4">{{ $products->total() }} products found</p>

                @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($products as $product)
                    <div class="flex flex-col bg-white border border-gray-200 rounded-2xl shadow-md hover:shadow-2xl hover:border-green-400 transition-all duration-300 group min-h-[28rem] h-full">
                        <div class="h-48 bg-gray-100 relative overflow-hidden rounded-t-2xl flex items-center justify-center">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                            @if($product->stock > 0)
                                <span class="absolute top-3 right-3 bg-green-100 text-green-700 text-xs font-semibold px-2 py-1 rounded-full">In Stock</span>
                            @else
                                <span class="absolute top-3 right-3 bg-red-100 text-red-700 text-xs font-semibold px-2 py-1 rounded-full">Out of Stock</span>
                            @endif
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <a href="{{ route('products.show', $product->id) }}" class="bg-white text-green-700 px-4 py-2 rounded-lg font-semibold shadow hover:bg-green-50 transition z-20">
                                    View Details
                                </a>
                            </div>
                        </div>
                        <div class="flex flex-col flex-1 p-5">
                            @if($product->category)
                            <span class="inline-block text-xs text-green-700 font-semibold bg-green-50 rounded px-2 py-1 mb-2 w-fit">{{ $product->category }}</span>
                            @endif
                            <h3 class="font-bold text-lg text-gray-800 mb-1 group-hover:text-green-600 transition-colors truncate">{{ $product->name }}</h3>
                            <p class="text-sm text-gray-500 mb-2 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                </svg>
                                {{ $product->user->supermarket?->name ?? $product->user->name }}
                            </p>
                            @if($product->reviews && $product->reviews->count() > 0)
                            <div class="flex items-center mb-2">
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
                                <span class="text-xs text-gray-500 ml-2">({{ $product->reviews->count() }})</span>
                            </div>
                            @endif
                            <div class="flex items-center justify-between pt-2 border-t border-gray-100 mt-auto">
                                <div>
                                    <span class="text-xl font-bold text-green-700">₦{{ number_format($product->price, 2) }}</span>
                                    @if($product->stock > 0)
                                        <span class="text-xs text-green-600 ml-1">({{ $product->stock }} left)</span>
                                    @endif
                                </div>
                                <button onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ $product->image ?? '' }}', {{ $product->stock }})"
                                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold shadow transition-colors flex items-center gap-2 {{ $product->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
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
                
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
                @else
                <div class="bg-white rounded-xl shadow-md p-12 text-center">
                    <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">No Products Found</h3>
                    <p class="text-gray-500 mb-4">We couldn't find any products matching your criteria.</p>
                    <a href="{{ route('store') }}" class="inline-block bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                        Clear Filters
                    </a>
                </div>
                @endif
            </div>
        </div>
        @else
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Products Yet</h3>
            <p class="text-gray-500 mb-4">We don't have any products available at the moment. Check back soon!</p>
            @if($approvedSupermarkets->count() > 0)
            <p class="text-green-600 font-medium">Visit our approved supermarkets to see their products!</p>
            @endif
        </div>
        @endif
    </div>
</div>

<!-- Toast Notification Container -->
<div id="toast-container" class="fixed top-24 right-4 z-50 flex flex-col gap-2"></div>

<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
    // Cart localStorage key
    const CART_KEY = 'cart';

    @if (request('payment') === 'success')
        localStorage.removeItem('cart');
        localStorage.removeItem('foodstack_cart');
        localStorage.removeItem('foodstack_cart_checkout');
    @endif

    // Check if user is logged in
    const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};

    // Update cart count display
    function updateCartCount() {
        try {
            const cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
            const count = cart.reduce((s, i) => s + (i.qty || 0), 0);
            
            // Update floating cart count
            const cartCountEl = document.getElementById('cartCount');
            if (cartCountEl) {
                cartCountEl.textContent = count;
            }
            
            // Update global cart count in navbar
            const globalCartCount = document.getElementById('globalCartCount');
            if (globalCartCount) {
                globalCartCount.textContent = count;
            }
            
            // Update mobile cart count
            const mobileCartCount = document.getElementById('mobileCartCount');
            if (mobileCartCount) {
                mobileCartCount.textContent = count;
            }
            if (typeof setGlobalCartCount === 'function') {
                setGlobalCartCount(count);
            }
        } catch (e) {
            console.warn('Cart read failed', e);
        }
    }

    // Show toast notification
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        
        const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
        
        toast.className = bgColor + ' text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 transform transition-all duration-300 translate-x-full opacity-0';
        toast.innerHTML = `
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                ${type === 'success' 
                    ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>'
                    : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>'
                }
            </svg>
            <span>${message}</span>
        `;
        
        container.appendChild(toast);
        
        // Animate in
        setTimeout(() => {
            toast.classList.remove('translate-x-full', 'opacity-0');
        }, 10);
        
        // Remove after 3 seconds
        setTimeout(() => {
            toast.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    // Add to cart function - works for both guests and logged-in users
    function addToCart(productId, productName, productPrice, productImage, availableStock) {
        // Check stock first
        if (!availableStock || availableStock <= 0) {
            showToast('Product is out of stock!', 'error');
            return;
        }

        try {
            // Get existing cart from localStorage
            let cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
            
            // Check if product already exists in cart
            const existingIndex = cart.findIndex(item => item.id === productId);
            
            if (existingIndex > -1) {
                // Update quantity if exists
                const newQty = cart[existingIndex].qty + 1;
                
                if (newQty > availableStock) {
                    showToast('Only ' + availableStock + ' items available in stock!', 'error');
                    return;
                }
                
                cart[existingIndex].qty = newQty;
            } else {
                // Add new item
                cart.push({
                    id: productId,
                    name: productName,
                    price: productPrice,
                    image: productImage,
                    qty: 1
                });
            }
            
            // Save to localStorage
            localStorage.setItem(CART_KEY, JSON.stringify(cart));
            
            // Update cart count
            updateCartCount();
            
            // If user is logged in, also sync to database
            if (isLoggedIn) {
                syncCartToDatabase(productId, 1);
            } else {
                // Show success message for guest
                showToast(productName + ' added to cart!');
            }
            
        } catch (e) {
            console.error('Error adding to cart:', e);
            showToast('Failed to add to cart. Please try again.', 'error');
        }
    }

    // Sync cart to database for logged-in users
    function syncCartToDatabase(productId, quantity) {
        fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: quantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Product added to cart!');
                // Update cart count from server response
                if (data.cart_count !== undefined) {
                    if (typeof setGlobalCartCount === 'function') {
                        setGlobalCartCount(data.cart_count);
                    }
                }
            } else {
                showToast(data.message || 'Failed to add to cart', 'error');
            }
        })
        .catch(error => {
            console.error('Error syncing to database:', error);
            // Still show success since item is in localStorage
            showToast('Product added to cart!');
        });
    }

    // Initialize cart count on page load
    document.addEventListener('DOMContentLoaded', updateCartCount);
    
    // Listen for storage changes from other tabs
    window.addEventListener('storage', function(e) {
        if (e.key === CART_KEY) {
            updateCartCount();
        }
    });
</script>
@endsection
