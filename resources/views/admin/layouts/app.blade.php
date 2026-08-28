@extends('layouts.app')

@section('content')
<div class="flex pt-20">
    <aside class="w-64 bg-white border-r min-h-screen p-4">
        <h3 class="text-lg font-bold mb-4">Admin</h3>
        <nav class="space-y-2">
            <a href="{{ route('admin.chefs.index') }}" class="block text-gray-700 hover:text-black">Chef Approvals</a>
            <a href="{{ route('admin.supermarkets.index') }}" class="block text-gray-700 hover:text-black">Supermarket Approvals</a>
            <a href="{{ route('admin.orders') }}" class="block text-gray-700 hover:text-black">Orders</a>
            <a href="{{ route('admin.users.index') }}" class="block text-gray-700 hover:text-black">Users</a>
            <a href="{{ route('admin.notifications') }}" class="block text-gray-700 hover:text-black">Payment Notifications</a>
            <a href="{{ route('admin.products') }}" class="block text-gray-700 hover:text-black">Available Products</a>
            <a href="{{ route('admin.profile') }}" class="block text-gray-700 hover:text-black">Profiles</a>
            <a href="{{ route('admin.settings') }}" class="block text-gray-700 hover:text-black">Settings</a>
            <a href="{{ route('admin.postprice.index') }}" class="block text-gray-700 hover:text-black">Post Price</a>
            <a href="{{ route('admin.foodprice.index') }}" class="block text-gray-700 hover:text-black">Price Tracker</a>
            <a href="{{ route('admin.deliciousbites') }}" class="block text-gray-700 hover:text-black">Delicious Bites</a>
            <a href="{{ route('admin.bites.index') }}" class="block text-gray-700 hover:text-black">Bites</a>
        </nav>
    </aside>

    <main class="flex-1 p-6 bg-gray-50 min-h-screen">
        @yield('admin-content')
    </main>
</div>
@endsection
