@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-green-50 pt-24 pb-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-green-950">My Orders</h1>
                <p class="mt-2 text-green-800/70">Track your purchases and view order details.</p>
            </div>

            @if ($orders->isEmpty())
                <div class="rounded-2xl border border-green-100 bg-white p-12 text-center shadow-sm">
                    <h2 class="text-xl font-semibold text-gray-800">No orders yet</h2>
                    <p class="mt-2 text-gray-500">Your completed purchases will appear here.</p>
                    <a href="{{ route('store') }}" class="mt-6 inline-block rounded-lg bg-green-600 px-5 py-3 font-semibold text-white hover:bg-green-700">Browse Store</a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($orders as $order)
                        <a href="{{ route('user.orders.show', $order) }}" class="block rounded-xl border border-green-100 bg-white p-5 shadow-sm transition hover:border-green-300 hover:shadow-md">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm text-gray-500">Order #{{ $order->id }} · {{ $order->created_at->format('M j, Y') }}</p>
                                    <h2 class="mt-1 font-semibold text-gray-900">{{ $order->product->name ?? 'Product unavailable' }}</h2>
                                    <p class="mt-1 text-sm text-gray-500">{{ $order->quantity }} item(s) · ₦{{ number_format($order->total_price, 2) }}</p>
                                </div>
                                <span class="w-fit rounded-full bg-green-100 px-3 py-1 text-sm font-semibold capitalize text-green-800">{{ $order->status }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="mt-6">{{ $orders->links() }}</div>
            @endif
        </div>
    </div>
@endsection
