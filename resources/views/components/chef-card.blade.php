<div class="bg-gray-800 rounded-lg overflow-hidden">
    <img src="{{ $chef->avatar ? asset('storage/'.$chef->avatar) : asset('images/chef-placeholder.svg') }}" alt="{{ $chef->name }}" class="w-full h-40 object-cover">
    <div class="p-4">
        <h4 class="text-white font-semibold">{{ $chef->name }}</h4>
        <p class="text-sm text-gray-400">{{ $chef->restaurant_name ?? $chef->specialty }}</p>
        <a href="{{ route('chefs.show', $chef) }}" class="mt-3 inline-block text-sm bg-red-600 text-white px-3 py-2 rounded hover:bg-red-500">View Profile</a>
    </div>
</div>