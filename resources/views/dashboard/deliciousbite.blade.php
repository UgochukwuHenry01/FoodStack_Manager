@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 text-gray-100 pt-20">
    <div class="max-w-7xl mx-auto px-4 py-10">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-red-500">Delicious Bites</h1>
                <p class="text-gray-300 mt-1">Order ready-made meals. Fast delivery. Premium taste.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('dashboard') }}" class="hidden md:inline-block text-gray-300 hover:text-white">Dashboard</a>
                <button id="cartToggle" class="inline-flex items-center space-x-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4"/></svg>
                    <span>Cart (<span id="cartCount">0</span>)</span>
                </button>
            </div>
        </div>

        <!-- food list-->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($foods as $f)
                <div class="bg-gradient-to-br from-black to-gray-800 rounded-2xl shadow-2xl overflow-hidden border border-gray-800">
                    <div class="h-56 bg-gray-700 flex items-center justify-center overflow-hidden">
                        @if(!empty($f->images) && is_array($f->images) && count($f->images))
                            <img src="{{ Storage::url($f->images[0]) }}" alt="{{ $f->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-gray-400">No image</div>
                        @endif
                    </div>

                    <div class="p-5">
                        <h4 class="text-xl font-semibold text-white">{{ $f->name }}</h4>
                        <p class="text-sm text-gray-400 mt-2">
                            {{ $f->description ?? 'Delicious and ready to eat.' }}
                        </p>

                        <div class="mt-5 flex items-center justify-between">
                            <span class="text-red-500 font-bold text-xl">
                                ₦{{ number_format($f->price) }}
                            </span>

                            <div class="flex items-center space-x-2">
                                <input type="number" min="1" value="1"
                                       class="w-16 p-2 rounded bg-gray-800 text-white qty-input"
                                       data-food-id="{{ $f->id }}">

                                <button class="add-to-cart bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-full"
                                        data-food-id="{{ $f->id }}"
                                        data-name="{{ $f->name }}"
                                        data-price="{{ $f->price }}"
                                        data-image="{{ !empty($f->images) && is_array($f->images) && count($f->images) ? Storage::url($f->images[0]) : '' }}">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-black p-4 rounded-lg text-gray-400">
                    No available meals yet.
                </div>
            @endforelse
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- make main area full width on md+ so cards can be wider -->
            <div class="md:col-span-3">
                @if(isset($chefs) && $chefs->isNotEmpty())
                    @foreach($chefs as $chef)
                        <div class="mb-8">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 rounded-full overflow-hidden bg-gray-800">
                                        @if($chef->avatar)
                                            <img src="{{ Storage::url($chef->avatar) }}" alt="{{ $chef->restaurant_name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="text-gray-500 flex items-center justify-center h-full">No</div>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-white">{{ $chef->restaurant_name }}</h3>
                                        <div class="text-sm text-gray-400">{{ $chef->location }}</div>
                                    </div>
                                </div>
                                <a href="{{ route('chefs.show', $chef->id) }}" class="text-sm text-red-500 hover:underline">View profile</a>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                                @forelse($chef->foods as $f)
                                    <div class="bg-gradient-to-br from-black to-gray-800 rounded-2xl shadow-2xl overflow-hidden border border-gray-800 transform hover:scale-105 transition duration-300 ease-out">
                                        <div class="h-56 bg-gray-700 flex items-center justify-center overflow-hidden">
                                            @if(!empty($f->images) && is_array($f->images) && count($f->images))
                                                <img src="{{ Storage::url($f->images[0]) }}" alt="{{ $f->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="text-gray-400">No image</div>
                                            @endif
                                        </div>
                                        <div class="p-5">
                                            <div class="text-xs text-gray-400 mb-1">By <span class="text-sm text-gray-200 font-medium">{{ $chef->restaurant_name }}</span></div>
                                            <h4 class="text-xl font-semibold text-white">{{ $f->name }}</h4>
                                            <p class="text-sm text-gray-400 mt-2">{{ $f->description ?? 'Delicious & ready to eat.' }}</p>

                                            <div class="mt-5 flex items-center justify-between">
                                                <div>
                                                    <div class="text-red-500 font-bold text-xl">₦{{ number_format($f->price) }}</div>
                                                </div>
                                                <div class="flex items-center space-x-3">
                                                    <input type="number" min="1" value="1" class="w-20 p-2 rounded bg-gray-800 text-white border border-gray-700 qty-input" data-food-id="{{ $f->id }}" data-chef-id="{{ $chef->id }}">
                                                    <button class="add-to-cart inline-flex items-center space-x-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-full shadow-md" 
                                                            data-food-id="{{ $f->id }}" data-chef-id="{{ $chef->id }}" data-chef-name="{{ $chef->restaurant_name }}" data-name="{{ $f->name }}" data-price="{{ $f->price }}" data-image="{{ !empty($f->images) && is_array($f->images) && count($f->images) ? Storage::url($f->images[0]) : '' }}">
                                                        <span class="text-sm font-semibold">Add to Cart</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-span-full bg-black rounded-xl p-4 text-gray-400">No available meals from this chef.</div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="bg-black p-4 rounded-lg border border-gray-800 text-gray-400">No available chefs yet. Check back later.</div>
                @endif
            </div>

            <aside class="md:col-span-1">
                <div class="bg-black rounded-xl p-4 shadow-lg border border-gray-800">
                    <h4 class="text-lg font-semibold text-red-500">Order Summary</h4>
                    <div id="cartItems" class="mt-4 space-y-3 text-gray-200">
                        <p class="text-sm text-gray-500">No items yet. Add delicious bites to your cart.</p>
                    </div>

                    <div class="mt-4 border-t border-gray-800 pt-4">
                        <div class="flex items-center justify-between text-gray-300">
                            <span class="font-semibold">Total</span>
                            <span id="cartTotal">₦0</span>
                        </div>
                        <button id="checkoutBtn" class="mt-4 w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg">Checkout</button>
                    </div>
                </div>

                <div class="mt-6 text-sm text-gray-400">
                    <p>Secure payments. Freshly packed. Delivered to your door.</p>
                </div>
            </aside>
        </div>

        <!-- Simple checkout modal -->
        <div id="checkoutModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 hidden">
            <div class="bg-white rounded-lg w-full max-w-lg p-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-gray-900">Checkout</h3>
                    <button id="closeModal" class="text-gray-500 hover:text-gray-700">✕</button>
                </div>

                <form id="checkoutForm" class="mt-4 space-y-4">
                    <div>
                        <label class="text-sm text-gray-700">Full name</label>
                        <input name="name" required class="w-full mt-1 p-2 border rounded bg-gray-50">
                    </div>
                    <div>
                        <label class="text-sm text-gray-700">Phone</label>
                        <input name="phone" required class="w-full mt-1 p-2 border rounded bg-gray-50">
                    </div>
                    <div>
                        <label class="text-sm text-gray-700">Address</label>
                        <textarea name="address" required class="w-full mt-1 p-2 border rounded bg-gray-50"></textarea>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="font-semibold">Total</span>
                        <span id="modalTotal">₦0</span>
                    </div>

                    <div class="flex items-center space-x-2">
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Place Order</button>
                        <button type="button" id="cancelBtn" class="text-gray-600">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const cart = JSON.parse(localStorage.getItem('delish_cart') || '[]');
    const cartCount = document.getElementById('cartCount');
    const cartItemsEl = document.getElementById('cartItems');
    const cartTotalEl = document.getElementById('cartTotal');
    const cartToggle = document.getElementById('cartToggle');
    const checkoutBtn = document.getElementById('checkoutBtn');
    const checkoutModal = document.getElementById('checkoutModal');
    const closeModal = document.getElementById('closeModal');
    const cancelBtn = document.getElementById('cancelBtn');
    const modalTotal = document.getElementById('modalTotal');

    function save(){
        localStorage.setItem('delish_cart', JSON.stringify(cart));
        render();
    }

    function addToCart(item){
        const found = cart.find(i => i.id == item.id);
        if(found){
            found.qty += item.qty;
        } else {
            cart.push(item);
        }
        save();
    }

    function removeFromCart(id){
        const idx = cart.findIndex(i => i.id == id);
        if(idx>-1){ cart.splice(idx,1); save(); }
    }

    function updateQty(id, qty){
        const it = cart.find(i=>i.id==id);
        if(it){ it.qty = qty; if(it.qty<1) removeFromCart(id); save(); }
    }

    function formatNaira(v){ return '₦' + Number(v).toLocaleString(); }

    function render(){
        const totalCount = cart.reduce((s,i)=>s+i.qty,0);
        cartCount.textContent = totalCount;
        // update global counts in layout if present
        const g = document.getElementById('globalCartCount');
        const m = document.getElementById('mobileCartCount');
        if(g) g.textContent = totalCount;
        if(m) m.textContent = totalCount;
        if(cart.length===0){
            cartItemsEl.innerHTML = '<p class="text-sm text-gray-500">No items yet. Add delicious bites to your cart.</p>';
            cartTotalEl.textContent = '₦0';
            modalTotal.textContent = '₦0';
            return;
        }
        cartItemsEl.innerHTML = '';
        let total = 0;
        cart.forEach(it=>{
            total += it.price * it.qty;
            const row = document.createElement('div');
            row.className = 'flex items-center justify-between bg-gray-800 p-2 rounded';
            row.innerHTML = `
                <div class=\"flex items-center space-x-3\"> 
                    <div class=\"w-10 h-10 bg-gray-700 rounded overflow-hidden\">${it.image?`<img src="${it.image}" class=\"w-full h-full object-cover\">`:'<div class="text-gray-500 p-2">No</div>'}</div>
                    <div>
                        <div class=\"text-sm font-medium text-gray-200\">${it.name}</div>
                        <div class=\"text-xs text-gray-400\">${formatNaira(it.price)}</div>
                    </div>
                </div>
                <div class=\"flex items-center space-x-2\">
                    <input type=\"number\" min=1 value=\"${it.qty}\" class=\"w-12 p-1 rounded bg-gray-900 text-white qty-inline\" data-id=\"${it.id}\"> 
                    <button class=\"text-red-500 remove-item\" data-id=\"${it.id}\">Remove</button>
                </div>
            `;
            cartItemsEl.appendChild(row);
        });
        cartTotalEl.textContent = formatNaira(total);
        modalTotal.textContent = formatNaira(total);

        // attach events
        document.querySelectorAll('.remove-item').forEach(btn=>btn.addEventListener('click', e=>{
            removeFromCart(e.target.dataset.id);
        }));
        document.querySelectorAll('.qty-inline').forEach(inp=>{
            inp.addEventListener('change', e=>{
                updateQty(e.target.dataset.id, parseInt(e.target.value) || 1);
            });
        });
    }

    // initial render
    render();

   // Replace the existing "// add to cart buttons" block with:
    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', function () {
            const foodId = this.dataset.foodId;
            const name = this.dataset.name;
            const price = parseFloat(this.dataset.price);
            const image = this.dataset.image || null;
            const qtyInput = document.querySelector(
                '.qty-input[data-food-id="' + foodId + '"]'
            );
            const qty = Math.max(1, parseInt(qtyInput?.value || 1));

            addToCart({
                id: foodId,
                name,
                price,
                qty,
                image
            });
        });
    });

    // cart toggle - scroll to cart on small screens
    if(cartToggle){ cartToggle.addEventListener('click', ()=>{ window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' }); }); }

    checkoutBtn.addEventListener('click', ()=>{ if(cart.length===0){ alert('Your cart is empty'); return;} checkoutModal.classList.remove('hidden'); });
    closeModal.addEventListener('click', ()=>checkoutModal.classList.add('hidden'));
    cancelBtn.addEventListener('click', ()=>checkoutModal.classList.add('hidden'));

    // form submit - send to server to initialize Paystack and redirect
    document.getElementById('checkoutForm').addEventListener('submit', async function(e){
        e.preventDefault();
        const name = this.name.value;
        const phone = this.phone.value;
        const address = this.address.value;

        if(!name || !phone || !address){
            alert('Please fill in your name, phone and address');
            return;
        }

        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        try{
            const res = await fetch("{{ route('user.products.pay') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ name, phone, address, cart })
            });

            const data = await res.json();
            if(res.ok && data.authorization_url){
                // redirect user to Paystack checkout page
                window.location.href = data.authorization_url;
                return;
            }

            const msg = data.message || 'Unable to start payment.';
            alert(msg);
        }catch(err){
            console.error(err);
            alert('Payment initiation failed. Please try again.');
        }
    });
});
</script>
@endsection
