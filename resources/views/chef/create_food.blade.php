@extends('layouts.app')

@section('content')
<div class="min-h-screen pt-24 bg-gray-100">
    <div class="max-w-3xl mx-auto p-6 bg-white rounded shadow">
        <h2 class="text-2xl font-bold mb-4">Add Food for {{ $chef->restaurant_name }}</h2>

        <form action="{{ route('chef.food.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input name="name" class="mt-1 w-full border rounded p-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Price</label>
                    <input name="price" type="number" class="mt-1 w-full border rounded p-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Images (multiple)</label>
                    <input type="file" name="images[]" multiple class="mt-1">
                </div>
                <div class="flex items-center space-x-3">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="available" value="1" checked class="form-checkbox">
                        <span class="ml-2 text-sm text-gray-700">Available</span>
                    </label>
                </div>
                <div>
                    <button class="bg-red-600 text-white px-4 py-2 rounded">Add Food</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
