@extends('admin.layouts.app')

@section('admin-content')
<div class="container p-4">
    <h1 class="text-2xl font-bold mb-4">Supermarket {{ $supermarket->id }}</h1>

    <div class="bg-white shadow-sm rounded-lg p-6">
        <div class="mb-4">
            <strong>Name:</strong> {{ $supermarket->name }}
        </div>
        <div class="mb-4">
            <strong>Address:</strong> {{ $supermarket->address }}
        </div>
        <div class="mb-4">
            <strong>Phone:</strong> {{ $supermarket->phone }}
        </div>
        <div class="mb-4">
            <strong>Email:</strong> {{ $supermarket->email ?? 'Not provided' }}
        </div>
        <div class="mb-4">
            <strong>Description:</strong>
            <p>{{ $supermarket->description ?? 'No description' }}</p>
        </div>
        @if($supermarket->logo)
        <div class="mb-4">
            <strong>Logo:</strong>
            <img src="{{ asset('storage/' . $supermarket->logo) }}" alt="{{ $supermarket->name }}" class="w-32 h-32 object-cover rounded">
        </div>
        @endif
        @if($supermarket->cover_image)
        <div class="mb-4">
            <strong>Cover Image:</strong>
            <img src="{{ asset('storage/' . $supermarket->cover_image) }}" alt="{{ $supermarket->name }}" class="w-full h-48 object-cover rounded">
        </div>
        @endif
        <div class="mb-4">
            <strong>Registered:</strong> {{ $supermarket->created_at->format('M d, Y') }}
        </div>
    </div>

    <div class="mt-6 flex gap-4">
        <form action="{{ route('admin.supermarkets.approve', $supermarket) }}" method="POST">
            @csrf
            <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Approve</button>
        </form>

        <form action="{{ route('admin.supermarkets.reject', $supermarket) }}" method="POST" class="flex gap-2">
            @csrf
            <input type="text" name="reason" placeholder="Reason for rejection" class="border border-gray-300 rounded px-3 py-2" required />
            <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Reject</button>
        </form>
    </div>
</div>
@endsection
