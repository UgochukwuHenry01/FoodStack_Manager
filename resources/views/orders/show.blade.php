@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-green-50 pt-24 pb-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('user.orders') }}" class="text-sm font-semibold text-green-700 hover:text-green-900">&larr; Back to orders</a>

            <div class="mt-5 rounded-2xl border border-green-100 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex flex-col gap-4 border-b border-gray-200 pb-6 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Order #{{ $order->id }}</p>
                        <h1 class="mt-1 text-2xl font-bold text-green-950">{{ $order->product->name ?? 'Product unavailable' }}</h1>
                        <p class="mt-2 text-sm text-gray-500">Placed {{ $order->created_at->format('F j, Y g:i A') }}</p>
                    </div>
                    <span class="w-fit rounded-full bg-green-100 px-3 py-1 text-sm font-semibold capitalize text-green-800">{{ $order->status }}</span>
                </div>

                <dl class="mt-6 grid gap-5 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm text-gray-500">Quantity</dt>
                        <dd class="mt-1 font-semibold text-gray-900">{{ $order->quantity }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Total paid</dt>
                        <dd class="mt-1 font-semibold text-green-700">₦{{ number_format($order->total_price, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Supermarket</dt>
                        <dd class="mt-1 font-semibold text-gray-900">{{ $order->product->user->name ?? 'Unavailable' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Payment reference</dt>
                        <dd class="mt-1 break-all font-mono text-sm text-gray-900">{{ $order->reference ?? 'Not available' }}</dd>
                    </div>
                </dl>

                <div class="mt-8 border-t border-gray-200 pt-6">
                    <h2 class="font-semibold text-gray-900">Order progress</h2>
                    <div class="mt-4 grid grid-cols-4 gap-2 text-center text-xs text-gray-500">
                        @foreach (['pending' => 'Placed', 'paid' => 'Paid', 'shipped' => 'Shipped', 'delivered' => 'Delivered'] as $value => $label)
                            @php($active = array_search($order->status, array_keys(['pending' => true, 'paid' => true, 'shipped' => true, 'delivered' => true])) >= array_search($value, array_keys(['pending' => true, 'paid' => true, 'shipped' => true, 'delivered' => true])))
                            <div>
                                <div class="mx-auto h-3 w-3 rounded-full {{ $active ? 'bg-green-600' : 'bg-gray-300' }}"></div>
                                <p class="mt-2">{{ $label }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
