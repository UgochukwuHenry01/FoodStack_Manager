@extends('layouts.app')

@section('content')
<div class="min-h-screen pt-24 bg-gray-100">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 px-4">
        <div class="md:col-span-1 bg-white p-4 rounded shadow">
            <div class="flex items-center space-x-3">
                <div class="w-16 h-16 rounded-full overflow-hidden bg-gray-200">
                    @if($chef->avatar)
                        <img src="{{ Storage::url($chef->avatar) }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div>
                    <h3 class="font-bold">{{ $chef->restaurant_name }}</h3>
                    <p class="text-sm text-gray-600">{{ $chef->location }}</p>
                    <p class="text-sm text-gray-600">{{ $chef->phone }}</p>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('chef.food.create') }}" class="block bg-red-600 text-white text-center py-2 rounded">Add Food</a>
            </div>
        </div>

        <div class="md:col-span-2">
            <div class="bg-white p-4 rounded shadow">
                <h3 class="font-bold text-lg mb-4">Your Foods</h3>
                @if(session('success'))
                    <div class="p-3 bg-green-50 text-green-700 rounded mb-4">{{ session('success') }}</div>
                @endif

                @if($foods->isEmpty())
                    <div class="text-gray-500">No foods yet. Add your first dish.</div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($foods as $f)
                        <div class="border rounded p-3 flex">
                            <div class="w-24 h-24 bg-gray-100 rounded overflow-hidden">
                                @if(!empty($f->images))
                                    <img src="{{ Storage::url($f->images[0]) }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="ml-3 flex-1">
                                <h4 class="font-semibold">{{ $f->name }}</h4>
                                <p class="text-sm text-gray-600">₦{{ number_format($f->price) }}</p>
                                <p class="text-xs text-gray-500">{{ $f->available ? 'Available' : 'Unavailable' }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
