@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-green-50 pt-24 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-green-950">Your Shopping Cart</h1>
                <p class="text-green-800/70 mt-2">Review your items before secure checkout.</p>
                </div>
                @if (Auth::check() && $carts->isNotEmpty())
                    <button type="button" onclick="clearCart()" class="inline-flex items-center justify-center gap-2 self-start rounded-lg border border-green-200 bg-white px-4 py-2 text-sm font-semibold text-green-800 shadow-sm hover:border-green-400 hover:bg-green-50 sm:self-auto">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Clear cart
                    </button>
                @endif
            </div>

            @if (!Auth::check())
                <!-- Guest User - Show localStorage Cart -->
                <div id="guest-cart">
                    <div id="guest-cart-items">
                        <!-- Cart items will be loaded from localStorage via JavaScript -->
                    </div>

                    <!-- Empty Cart State -->
                    <div id="guest-cart-empty" class="hidden">
                        <div class="bg-white border border-green-100 rounded-2xl shadow-lg p-12 text-center">
                            <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            <h3 class="text-xl font-semibold text-gray-700 mb-2">Your cart is empty</h3>
                            <p class="text-gray-500 mb-6">Looks like you haven't added any items to your cart yet.</p>
                            <a href="{{ route('store') }}"
                                class="inline-block bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                                Start Shopping
                            </a>
                        </div>
                    </div>
                </div>
            @elseif($carts->isEmpty())
                <!-- Logged in but empty -->
                <div class="bg-white border border-green-100 rounded-2xl shadow-lg p-12 text-center">
                    <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Your cart is empty</h3>
                    <p class="text-gray-500 mb-6">Looks like you haven't added any items to your cart yet.</p>
                    <a href="{{ route('store') }}"
                        class="inline-block bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                        Start Shopping
                    </a>
                </div>
            @else
                <!-- Logged in with items - Show database cart -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2">
                        <div class="bg-white border border-green-100 rounded-2xl shadow-lg overflow-hidden">
                            <div class="p-6 border-b border-green-100 bg-green-50/60">
                                <h2 class="text-lg font-semibold text-green-950">{{ $carts->sum('quantity') }} Item(s) in Cart</h2>
                            </div>

                            <div class="divide-y divide-gray-200">
                                @foreach ($carts as $cart)
                                    <div class="p-6 flex flex-col sm:flex-row gap-4" data-cart-id="{{ $cart->id }}">
                                        <!-- Product Image -->
                                        <div
                                            class="w-full sm:w-24 h-24 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                                            @if ($cart->product && $cart->product->image)
                                                <img src="{{ Storage::url($cart->product->image) }}"
                                                    alt="{{ $cart->product->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                    <svg class="w-10 h-10" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1"
                                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                        </path>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Product Details -->
                                        <div class="flex-1">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <h3 class="font-semibold text-gray-800">
                                                        {{ $cart->product->name ?? 'Product' }}</h3>
                                                    <p class="text-sm text-gray-500">
                                                        {{ $cart->product->user->name ?? 'Unknown Vendor' }}</p>
                                                    @if ($cart->product && $cart->product->stock > 0)
                                                        <span class="text-xs text-green-600">In Stock</span>
                                                    @else
                                                        <span class="text-xs text-red-600">Out of Stock</span>
                                                    @endif
                                                </div>
                                                <button onclick="removeFromCart({{ $cart->id }})"
                                                    class="text-gray-400 hover:text-red-500 transition-colors">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </div>

                                            <div class="flex items-center justify-between mt-4">
                                                <!-- Quantity Controls -->
                                                <div class="flex items-center border border-gray-300 rounded-lg">
                                                    <button onclick="updateQuantity({{ $cart->id }}, -1)"
                                                        class="px-3 py-2 text-gray-600 hover:text-green-600 hover:bg-gray-50 rounded-l-lg transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M20 12H4"></path>
                                                        </svg>
                                                    </button>
                                                    <input type="number" value="{{ $cart->quantity }}" min="1"
                                                        max="{{ $cart->product->stock ?? 99 }}"
                                                        class="w-12 text-center border-none focus:ring-0 text-sm font-medium cart-qty-input"
                                                        data-cart-id="{{ $cart->id }}"
                                                        onchange="setQuantity({{ $cart->id }}, this.value)">
                                                    <button onclick="updateQuantity({{ $cart->id }}, 1)"
                                                        class="px-3 py-2 text-gray-600 hover:text-green-600 hover:bg-gray-50 rounded-r-lg transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                        </svg>
                                                    </button>
                                                </div>

                                                <!-- Price -->
                                                <div class="text-right">
                                                    <p class="text-lg font-bold text-green-600">
                                                        ₦{{ number_format(($cart->product->price ?? 0) * $cart->quantity, 2) }}
                                                    </p>
                                                    <p class="text-sm text-gray-500">
                                                        ₦{{ number_format($cart->product->price ?? 0, 2) }} each</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="p-6 bg-green-50/60">
                                <a href="{{ route('store') }}"
                                    class="text-green-600 hover:text-green-700 font-medium flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
                                    </svg>
                                    Continue Shopping
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="bg-white border border-green-100 rounded-2xl shadow-lg p-6 sticky top-24">
                            <h2 class="text-lg font-semibold text-green-950 mb-4">Order Summary</h2>

                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between text-gray-600">
                                    <span>Subtotal ({{ $carts->sum('quantity') }} items)</span>
                                    <span>₦{{ number_format($carts->sum(function ($cart) {return ($cart->product->price ?? 0) * $cart->quantity;}),2) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Shipping</span>
                                    <span class="text-green-600">Free</span>
                                </div>
                                <div class="border-t border-gray-200 pt-3 flex justify-between text-lg font-bold">
                                    <span>Total</span>
                                    <span
                                        class="text-green-600">₦{{ number_format($carts->sum(function ($cart) {return ($cart->product->price ?? 0) * $cart->quantity;}),2) }}</span>
                                </div>
                            </div>

                            <a href="{{ route('user.index') }}?checkout=1"
                                class="block w-full bg-green-500 hover:bg-green-600 text-white text-center py-3 rounded-lg font-semibold transition-colors">
                                Proceed to Checkout
                            </a>

                            <!-- Security Badge -->
                            <div class="mt-4 flex items-center justify-center gap-2 text-gray-500 text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                                Secure Checkout with Paystack
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @csrf
@endsection

@section('scripts')
    <script>
        // Cart localStorage key
        const CART_KEY = 'cart';

        @if (request('payment') === 'success')
            localStorage.removeItem('cart');
            localStorage.removeItem('foodstack_cart');
            localStorage.removeItem('foodstack_cart_checkout');
        @endif

        // For guests, load cart from localStorage
        @if (!Auth::check())
            document.addEventListener('DOMContentLoaded', function() {
                loadGuestCart();
            });

            function loadGuestCart() {
                const container = document.getElementById('guest-cart-items');
                const emptyState = document.getElementById('guest-cart-empty');

                try {
                    const cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]');

                    if (cart.length === 0) {
                        container.classList.add('hidden');
                        emptyState.classList.remove('hidden');
                        return;
                    }

                    // Calculate totals
                    let subtotal = 0;
                    let totalItems = 0;

                    cart.forEach(item => {
                        subtotal += item.price * item.qty;
                        totalItems += item.qty;
                    });

                    // Build cart HTML
                    let html = `
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-xl shadow-md overflow-hidden">
                            <div class="p-6 border-b border-gray-200">
                                <h2 class="text-lg font-semibold text-gray-800">${totalItems} Item(s) in Cart</h2>
                            </div>
                            <div class="divide-y divide-gray-200">
                `;

                    cart.forEach((item, index) => {
                        const itemTotal = item.price * item.qty;
                        html += `
                    <div class="p-6 flex flex-col sm:flex-row gap-4" data-item-index="${index}">
                        <div class="w-full sm:w-24 h-24 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                            ${item.image 
                                ? `<img src="/storage/${item.image}" alt="${item.name}" class="w-full h-full object-cover">`
                                : `<div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>`
                            }
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-semibold text-gray-800">${item.name}</h3>
                                    <p class="text-sm text-gray-500">₦${item.price.toLocaleString()} each</p>
                                </div>
                                <button onclick="removeGuestItem(${index})" class="text-gray-400 hover:text-red-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                            <div class="flex items-center justify-between mt-4">
                                <div class="flex items-center border border-gray-300 rounded-lg">
                                    <button onclick="updateGuestQty(${index}, -1)" class="px-3 py-2 text-gray-600 hover:text-green-600 hover:bg-gray-50 rounded-l-lg transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                    </button>
                                    <input type="number" value="${item.qty}" min="1" class="w-12 text-center border-none focus:ring-0 text-sm font-medium" onchange="setGuestQty(${index}, this.value)">
                                    <button onclick="updateGuestQty(${index}, 1)" class="px-3 py-2 text-gray-600 hover:text-green-600 hover:bg-gray-50 rounded-r-lg transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                    </button>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-green-600">₦${itemTotal.toLocaleString()}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                    });

                    html += `
                            </div>
                            <div class="p-6 bg-gray-50">
                                <a href="{{ route('store') }}" class="text-green-600 hover:text-green-700 font-medium flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path></svg>
                                    Continue Shopping
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                            <h2 class="text-lg font-semibold text-gray-800 mb-4">Order Summary</h2>
                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between text-gray-600">
                                    <span>Subtotal (${totalItems} items)</span>
                                    <span>₦${subtotal.toLocaleString()}</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Shipping</span>
                                    <span class="text-green-600">Free</span>
                                </div>
                                <div class="border-t border-gray-200 pt-3 flex justify-between text-lg font-bold">
                                    <span>Total</span>
                                    <span class="text-green-600">₦${subtotal.toLocaleString()}</span>
                                </div>
                            </div>
                            <a href="{{ route('login') }}" class="block w-full bg-green-500 hover:bg-green-600 text-white text-center py-3 rounded-lg font-semibold transition-colors">
                                Login to Checkout
                            </a>
                            <div class="mt-4 flex items-center justify-center gap-2 text-gray-500 text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                Secure Checkout with Paystack
                            </div>
                        </div>
                    </div>
                </div>
            `;

                    container.innerHTML = html;
                    container.classList.remove('hidden');
                    emptyState.classList.add('hidden');

                } catch (e) {
                    console.error('Error loading cart:', e);
                    container.classList.add('hidden');
                    emptyState.classList.remove('hidden');
                }
            }

            function updateGuestQty(index, change) {
                let cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
                if (!cart[index]) return;
                cart[index].qty += change;
                if (cart[index].qty < 1) cart[index].qty = 1;
                localStorage.setItem(CART_KEY, JSON.stringify(cart));
                loadGuestCart();
                window.dispatchEvent(new Event('marketcore:cart-updated'));

            }

            function setGuestQty(index, quantity) {
                let cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
                cart[index].qty = Math.max(1, Number(quantity));
                localStorage.setItem(CART_KEY, JSON.stringify(cart));
                loadGuestCart();
                window.dispatchEvent(new Event('marketcore:cart-updated'));
            }

            function removeGuestItem(index) {
                let cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
                cart.splice(index, 1);
                localStorage.setItem(CART_KEY, JSON.stringify(cart));
                loadGuestCart();
                window.dispatchEvent(new Event('marketcore:cart-updated'));
            }
            @endif
            
            function updateQuantity(cartId, change) {
                const row = document.querySelector(`[data-cart-id="${cartId}"]`);
                const input = row?.querySelector('.cart-qty-input');
                if (!input) return;

                sendCartRequest(`/cart/${cartId}`, 'PUT', {
                    quantity: Math.max(1, Number(input.value) + change)
                }).then(() => window.location.reload());
            }

            function setQuantity(cartId, quantity) {
                sendCartRequest(`/cart/${cartId}`, 'PUT', {
                    quantity: Math.max(1, Number(quantity))
                }).then(() => window.location.reload());
            }

            function removeFromCart(cartId) {
                sendCartRequest(`/cart/${cartId}`, 'DELETE').then(() => window.location.reload());
            }

            function clearCart() {
                if (!window.confirm('Remove all items from your cart?')) return;
                sendCartRequest('{{ route('cart.clear') }}', 'DELETE').then(() => window.location.reload());
            }

            function sendCartRequest(url, method, payload = null) {
                const options = {
                    method,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                };

                if (payload) {
                    options.headers['Content-Type'] = 'application/json';
                    options.body = JSON.stringify(payload);
                }

                return fetch(url, options).then(async response => {
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok || data.success === false) {
                        throw new Error(data.message || 'Cart update failed.');
                    }
                    window.dispatchEvent(new Event('marketcore:cart-updated'));
                    return data;
                }).catch(error => {
                    alert(error.message);
                    throw error;
                });
            }
    </script>
@endsection
