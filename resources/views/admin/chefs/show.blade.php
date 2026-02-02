@extends('admin.layouts.app')

@section('admin-content')
<div class="container p-4">
    <h1 class="text-2xl font-bold mb-4">Chef {{ $chef->id }}</h1>

    <div class="mb-4">
        <strong>Name:</strong> {{ $chef->name }}
    </div>
    <div class="mb-4">
        <strong>Restaurant:</strong> {{ $chef->restaurant_name }}</div>
    <div class="mb-4">
        <strong>Bio:</strong>
        <p>{{ $chef->bio }}</p>
    </div>

    <form action="{{ route('admin.chefs.approve', $chef) }}" method="POST" class="inline-block mr-2">
        @csrf
        <button class="bg-green-600 text-white px-4 py-2">Approve</button>
    </form>

    <form action="{{ route('admin.chefs.reject', $chef) }}" method="POST" class="inline-block">
        @csrf
        <input type="text" name="reason" placeholder="Optional reason" class="border p-1" />
        <button class="bg-red-600 text-white px-4 py-2">Reject</button>
    </form>
</div>
@endsection
