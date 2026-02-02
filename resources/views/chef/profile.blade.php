@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 text-gray-100 pt-20">
    <div class="max-w-6xl mx-auto px-4 py-10">
        <div class="flex items-center space-x-6 mb-8">
            <div class="w-24 h-24 rounded-full overflow-hidden bg-gray-800">
                @if($chef->avatar)
                    <img src="{{ Storage::url($chef->avatar) }}" alt="{{ $chef->restaurant_name }}" class="w-full h-full object-cover">
                @else
                    <div class="flex items-center justify-center h-full text-gray-500">No avatar</div>
                @endif
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-red-500">{{ $chef->restaurant_name }}</h1>
                <p class="text-gray-300">{{ $chef->location }} • {{ $chef->phone }}</p>
            </div>
            <div class="ml-auto">
                <a href="{{ route('deliciousbites') }}" class="text-gray-300 hover:text-white">Back to Delicious Bites</a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @if($foods->isEmpty())
                <div class="col-span-full bg-black rounded-xl p-6 border border-gray-800 text-gray-400">This chef has no available meals at the moment.</div>
            @else
                @foreach($foods as $food)
                <div class="bg-gradient-to-br from-black to-gray-800 rounded-2xl shadow-2xl overflow-hidden border border-gray-800 transform hover:scale-105 transition duration-300 ease-out">
                    <div class="h-56 bg-gray-700 flex items-center justify-center overflow-hidden">
                        @if(!empty($food->images) && is_array($food->images) && count($food->images))
                            <img src="{{ Storage::url($food->images[0]) }}" alt="{{ $food->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-gray-400">No image</div>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="text-xl font-semibold text-white">{{ $food->name }}</h3>
                        <p class="text-sm text-gray-400 mt-2">{{ $food->description ?? 'Delicious & ready to eat.' }}</p>

                        <div class="mt-5 flex items-center justify-between">
                            <div>
                                <div class="text-red-500 font-bold text-xl">₦{{ number_format($food->price) }}</div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <input type="number" min="1" value="1" class="w-20 p-2 rounded bg-gray-800 text-white border border-gray-700 qty-input" data-id="chef-{{ $food->id }}">
                                <button class="add-to-cart inline-flex items-center space-x-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-full shadow-md" 
                                        data-id="chef-{{ $food->id }}" data-name="{{ $food->name }}" data-price="{{ $food->price }}" data-image="{{ !empty($food->images) && is_array($food->images) && count($food->images) ? Storage::url($food->images[0]) : '' }}">
                                    <span class="text-sm font-semibold">Add to Cart</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @endif
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
// reuse simple add-to-cart behavior as in deliciousbite
document.addEventListener('DOMContentLoaded', function(){
    const cart = JSON.parse(localStorage.getItem('delish_cart') || '[]');
    function save(){ localStorage.setItem('delish_cart', JSON.stringify(cart)); }
    function addToCart(item){
        const found = cart.find(i=>i.id===item.id);
        if(found) found.qty += item.qty; else cart.push(item);
        save(); alert('Added to cart');
    }
    document.querySelectorAll('.add-to-cart').forEach(btn=>btn.addEventListener('click', function(){
        const id = this.dataset.id;
        const name = this.dataset.name;
        const price = parseFloat(this.dataset.price);
        const image = this.dataset.image || null;
        const qtyInput = document.querySelector('.qty-input[data-id="'+id+'"]');
        const qty = Math.max(1, parseInt(qtyInput.value || 1));
        addToCart({ id, name, price, qty, image });
    }));
});
</script>
@endsection
