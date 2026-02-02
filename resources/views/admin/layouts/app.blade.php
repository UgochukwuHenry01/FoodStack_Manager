@extends('layouts.app')

@section('content')
<div class="flex pt-20">
    <aside class="w-64 bg-white border-r min-h-screen p-4">
        <h3 class="text-lg font-bold mb-4">Admin</h3>
        <nav class="space-y-2">
            <a href="{{ route('admin.chefs.index') }}" class="block text-gray-700 hover:text-black">Chef Approvals</a>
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
