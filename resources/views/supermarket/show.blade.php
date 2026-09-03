@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 via-blue-50 to-gray-50">
    <!-- Cover Image -->
    @if ($supermarket->cover_image)
        <div class="relative h-80 overflow-hidden">
            <img src="{{ Storage::url($supermarket->cover_image) }}" alt="{{ $supermarket->name }} Cover" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
        </div>
    @else
        <div class="relative h-80 overflow-hidden bg-gradient-to-r from-blue-600 to-blue-800">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full -mr-48 -mt-48"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white rounded-full -ml-24 -mb-24"></div>
            </div>
        </div>
    @endif

    <!-- Supermarket Header Info -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 relative z-10">
        <div class="bg-white rounded-2xl shadow-2xl p-8 mb-8">
            <div class="flex flex-col md:flex-row gap-8 items-start">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    @if ($supermarket->logo)
                        <img src="{{ Storage::url($supermarket->logo) }}" alt="{{ $supermarket->name }} Logo" class="w-32 h-32 rounded-full object-cover shadow-lg border-4 border-white">
                    @else
                        <div class="w-32 h-32 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white shadow-lg border-4 border-white">
                            <span class="text-5xl font-bold">{{ substr($supermarket->name, 0, 1) }}</span>
                        </div>
                    @endif
                </div>

                <!-- Info -->
                <div class="flex-1">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
                        <div>
                            <h1 class="text-4xl font-bold text-gray-900">{{ $supermarket->name }}</h1>
                            @if ($supermarket->is_approved)
                                <span class="inline-block mt-2 px-4 py-1 bg-green-100 text-green-800 text-sm font-semibold rounded-full">
                                    ✓ Verified & Approved
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773c.346.72.988 1.935 2.542 3.489 1.554 1.554 2.769 2.196 3.489 2.542l.773-1.548a1 1 0 011.06-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                            </svg>
                            <div>
                                <p class="text-gray-600 text-sm">Phone</p>
                                <p class="text-gray-900 font-semibold">{{ $supermarket->phone }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                            </svg>
                            <div>
                                <p class="text-gray-600 text-sm">Email</p>
                                <p class="text-gray-900 font-semibold">{{ $supermarket->email ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                <p class="text-gray-600 text-sm">Address</p>
                                <p class="text-gray-900 font-semibold">{{ $supermarket->address }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    @if ($supermarket->description)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <p class="text-gray-700 leading-relaxed">{{ $supermarket->description }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Search & Filter Section -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
            <form action="{{ route('supermarket.show', $supermarket->id) }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <svg class="w-5 h-5 text-gray-400 absolute left-4 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products in this store..." 
                        class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <select name="sort" class="px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Sort By</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Recently Added</option>
                </select>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                    Search
                </button>
            </form>

            <!-- Category Filter -->
            @if($categories->count() > 0)
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('supermarket.show', $supermarket->id) }}" class="px-4 py-2 rounded-full text-sm font-medium {{ !request('category') ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        All Categories
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('supermarket.show', ['supermarket' => $supermarket->id, 'category' => $category]) }}" class="px-4 py-2 rounded-full text-sm font-medium {{ request('category') == $category ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            {{ $category }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Products Grid -->
        <div>
            @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    @foreach($products as $product)
                        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 group flex flex-col">
                            <!-- Product Image -->
                            <div class="h-48 bg-gray-200 relative overflow-hidden">
                                @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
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
                                <!-- Quick View Overlay -->
                                <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <a href="{{ route('products.show', $product->id) }}" class="bg-white text-blue-700 px-4 py-2 rounded-lg font-medium hover:bg-blue-50 transition">
                                        View Details
                                    </a>
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="p-4 flex flex-col flex-1">
                                <!-- Category -->
                                @if($product->category)
                                    <span class="text-xs text-blue-600 font-medium uppercase tracking-wide">{{ $product->category }}</span>
                                @endif

                                <!-- Product Name -->
                                <h3 class="font-bold text-lg text-gray-800 mt-1 mb-2 group-hover:text-blue-600 transition-colors line-clamp-2">
                                    {{ $product->name }}
                                </h3>

                                <!-- Description (truncated) -->
                                @if($product->description)
                                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $product->description }}</p>
                                @endif

                                <!-- Price Section -->
                                <div class="mt-auto">
                                    <div class="flex items-baseline gap-2 mb-4">
                                        <span class="text-2xl font-bold text-blue-600">₦{{ number_format($product->price, 2) }}</span>
                                    </div>

                                    <!-- Add to Cart Button -->
                                    <button onclick="addToCart({{ $product->id }}, '{{ $product->name }}')" 
                                        class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-2 rounded-lg transition-all duration-300 flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 6H6.28l-.31-1.243A1 1 0 005 3H3zM5 16a2 2 0 11-4 0 2 2 0 014 0zm7 0a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-12 flex justify-center">
                    {{ $products->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                    <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m0 0l8 4m-8-4v10l8 4m0-10l8 4m-8-4v10l8-4m0-4l8-4"></path>
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">No Products Yet</h3>
                    <p class="text-gray-600 mb-6">This supermarket hasn't added any products yet. Check back soon!</p>
                    <a href="{{ route('store') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                        Browse Other Stores
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function addToCart(productId, productName) {
    fetch('/cart', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: 1,
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`${productName} added to cart!`);
            // Optionally update cart count in navbar
            updateCartCount();
        } else {
            alert('Failed to add product to cart');
        }
    })
    .catch(error => console.error('Error:', error));
}

function updateCartCount() {
    fetch('/cart/count')
        .then(response => response.json())
        .then(data => {
            const badge = document.getElementById('cartBadge');
            if (badge) {
                badge.textContent = data.count;
            }
        });
}
</script>
@endsection
