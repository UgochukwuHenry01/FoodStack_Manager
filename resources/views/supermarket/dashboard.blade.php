<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Supermarket Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 pt-24">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Error Message -->
            @if (session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Supermarket Profile Header -->
                    <div class="flex items-start gap-6 mb-8">
                        <!-- Logo -->
                        <div class="flex-shrink-0">
                            @if ($supermarket->logo)
                                <img src="{{ Storage::url($supermarket->logo) }}" alt="{{ $supermarket->name }} Logo" class="w-24 h-24 rounded-full object-cover">
                            @else
                                <div class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-500 text-3xl">{{ substr($supermarket->name, 0, 1) }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Supermarket Info -->
                        <div class="flex-1">
                            <div class="flex items-center gap-3">
                                <h3 class="text-2xl font-bold text-gray-900">{{ $supermarket->name }}</h3>
                                @if ($supermarket->is_approved)
                                    <span class="px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">
                                        Approved
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded-full">
                                        Pending Approval
                                    </span>
                                @endif
                            </div>
                            <p class="text-gray-600 mt-1">{{ $supermarket->address }}</p>
                            <p class="text-gray-600">{{ $supermarket->phone }}</p>
                            @if ($supermarket->email)
                                <p class="text-gray-600">{{ $supermarket->email }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Description -->
                    @if ($supermarket->description)
                        <div class="mb-6">
                            <h4 class="text-lg font-medium text-gray-900 mb-2">Description</h4>
                            <p class="text-gray-600">{{ $supermarket->description }}</p>
                        </div>
                    @endif

                    <!-- Cover Image -->
                    @if ($supermarket->cover_image)
                        <div class="mb-6">
                            <h4 class="text-lg font-medium text-gray-900 mb-2">Cover Image</h4>
                            <img src="{{ Storage::url($supermarket->cover_image) }}" alt="{{ $supermarket->name }} Cover" class="w-full h-48 object-cover rounded-lg">
                        </div>
                    @endif

                    <!-- Quick Actions -->
                    <div class="mt-8 border-t pt-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <a href="{{ route('user.products.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                                Add New Product
                            </a>
                            <a href="{{ route('user.products.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h12a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6z" />
                                </svg>
                                View My Products
                            </a>
                            @if ($supermarket->is_approved)
                                <a href="{{ route('supermarket.show', $supermarket->id) }}" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                    </svg>
                                    View Public Profile
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="mt-8 border-t pt-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-lg font-medium text-gray-900">Recent Orders</h4>
                            <span class="text-sm text-gray-500">{{ $orders->count() }} total</span>
                        </div>
                        @if ($orders->isEmpty())
                            <p class="text-sm text-gray-500">Orders for your products will appear here after payment.</p>
                        @else
                            <div class="space-y-3">
                                @foreach ($orders as $order)
                                    <div class="flex flex-col gap-3 rounded-lg border border-gray-200 p-4 md:flex-row md:items-center md:justify-between">
                                        <div>
                                            <p class="font-semibold text-gray-900">#{{ $order->id }} · {{ $order->product->name ?? 'Product' }}</p>
                                            <p class="text-sm text-gray-500">{{ $order->user->name ?? 'Customer' }} · {{ $order->quantity }} item(s) · ₦{{ number_format($order->total_price, 2) }}</p>
                                        </div>
                                        <form method="POST" action="{{ route('supermarket.orders.status', $order) }}" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <label class="sr-only" for="status-{{ $order->id }}">Order status</label>
                                            <select id="status-{{ $order->id }}" name="status" class="rounded-md border-gray-300 text-sm">
                                                @foreach (['paid' => 'Paid', 'shipped' => 'Shipped', 'delivered' => 'Delivered'] as $value => $label)
                                                    <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <button class="rounded-md bg-gray-900 px-3 py-2 text-xs font-semibold text-white hover:bg-gray-700">Update</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Approval Notice -->
                    @if (!$supermarket->is_approved)
                        <div class="mt-6 bg-yellow-50 border-l-4 border-yellow-400 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-yellow-700">
                                        Your supermarket is currently pending approval. You can add products, but they won't be visible to customers until your supermarket is approved.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
