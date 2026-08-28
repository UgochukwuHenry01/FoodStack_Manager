<div class="bg-gray-800 rounded-lg p-6 shadow-md">
    <div class="flex items-start space-x-4">
        <img src="{{ $avatar ?? asset('images/testimonial-placeholder.svg') }}" alt="{{ $name }} avatar" class="w-14 h-14 rounded-full object-cover">
        <div>
            <p class="text-gray-200">"{{ $quote }}"</p>
            <p class="mt-3 text-sm font-semibold text-white">{{ $name }}</p>
            <p class="text-xs text-gray-400">{{ $title }}</p>
        </div>
    </div>
</div>