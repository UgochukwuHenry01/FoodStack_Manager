@extends('layouts.app')

@section('content')
    <!-- HERO BANNER - NIGERIAN MARKET UPDATES -->
    <div class="relative overflow-hidden bg-green-950 text-white">
        <div class="max-w-7xl mx-auto px-6 py-16">
            <div class="text-center">
                <p class="text-sm uppercase tracking-widest text-green-300 mb-3">Market intelligence</p>
                <h1 class="text-4xl md:text-6xl font-bold mb-4">Nigerian Market Price Updates</h1>
                <p class="text-xl md:text-2xl mb-8 text-green-100">Track food prices from markets across Nigeria.</p>
                <div class="flex justify-center space-x-4">
                    <span class="bg-green-100 text-green-800 px-4 py-2 rounded-full font-semibold">Live updates</span>
                    <span class="bg-white text-green-800 px-4 py-2 rounded-full font-semibold">Market insights</span>
                </div>
            </div>
        </div>
    </div>

    <!-- SEARCH + FILTER FOR MARKET DATA -->
    <div class="max-w-6xl mx-auto mt-10 px-6">
        <form method="GET" action="{{ route('foodprice') }}" class="bg-white border border-green-100 p-6 rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300">
            <h2 class="text-2xl font-bold text-green-950 mb-6 text-center">Explore Market Prices</h2>
            <div class="grid md:grid-cols-4 gap-4">
                <!-- Search -->
                <div class="relative">
                    <input name="q" type="text" placeholder="Search food item..." value="{{ request('q') }}"
                        class="w-full p-3 pl-10 border border-gray-300 text-gray-700 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200">
                    <svg class="absolute left-3 top-3.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <!-- Category -->
                <select name="category" class="w-full p-3 border border-gray-300 text-gray-700 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <!-- Market Location -->
                <select name="market" class="w-full p-3 border border-gray-300 text-gray-700 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200">
                    <option value="">All Markets</option>
                    @foreach($markets as $mkt)
                        <option value="{{ $mkt }}" {{ request('market') == $mkt ? 'selected' : '' }}>{{ $mkt }}</option>
                    @endforeach
                </select>
                <!-- Sort -->
                <select name="sort" class="w-full p-3 border border-gray-300 text-gray-700 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200">
                    <option value="">Sort by</option>
                    <option value="low" {{ request('sort')=='low' ? 'selected' : '' }}>Low to High</option>
                    <option value="high" {{ request('sort')=='high' ? 'selected' : '' }}>High to Low</option>
                    <option value="recent" {{ request('sort')=='recent' ? 'selected' : '' }}>Recent Updates</option>
                </select>
            </div>
            <div class="text-right mt-4">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">Apply</button>
            </div>
        </form>
    </div>

    <!-- MARKET HIGHLIGHTS SECTION -->
    <div class="max-w-7xl mx-auto mt-12 px-6">
        <h3 class="text-3xl font-bold text-green-950 mb-8 text-center">Market Highlights</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white border border-green-100 p-6 rounded-2xl shadow-sm text-center">
                <h4 class="text-xl font-bold mb-2 text-green-900">Top Risers</h4>
                <p class="text-green-800/70">Products with the latest upward movement</p>
                <div class="mt-4 text-2xl font-bold text-green-700">Live data</div>
                <div class="text-sm mt-2 text-gray-500">Based on recent updates</div>
            </div>
            <div class="bg-green-700 p-6 rounded-2xl shadow-sm text-white text-center">
                <h4 class="text-xl font-bold mb-2">Top Fallers</h4>
                <p class="text-green-100">Products with the latest downward movement</p>
                <div class="mt-4 text-2xl font-bold">Live data</div>
                <div class="text-sm mt-2 text-green-100">Based on recent updates</div>
            </div>
            <div class="bg-green-50 border border-green-200 p-6 rounded-2xl shadow-sm text-center">
                <h4 class="text-xl font-bold mb-2 text-green-900">Price Trends</h4>
                <p class="text-green-800/70">Recent movement across listed products</p>
                <div class="mt-4 text-2xl font-bold text-green-700">Live data</div>
                <div class="text-sm mt-2 text-gray-500">Updated from market posts</div>
            </div>
        </div>
    </div>

    <!-- MARKET PRICE CARDS -->
    <div class="max-w-7xl mx-auto mt-12 px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($foods as $food)
            <div class="bg-white border border-green-100 p-6 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300">
                @php
                    // compute change
                    $latest = $food->latestPostPrice;
                    $previous = $food->postPrices()->latest()->skip(1)->first();
                    $change = null;
                    if ($latest && $previous) {
                        $change = $latest->price - $previous->price;
                    }
                    $trendPrices = $food->postPrices()->latest()->take(7)->pluck('price')->reverse();
                @endphp
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-1">{{ $food->name }}</h3>
                        <div class="flex items-center text-sm text-gray-600">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            {{ $food->market ?? 'Lagos Market' }}
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="flex items-center">
                            @if($change > 0)
                                <svg class="w-5 h-5 text-red-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                                <span class="text-sm font-semibold text-red-500">+₦{{ number_format($change) }}</span>
                            @elseif($change < 0)
                                <svg class="w-5 h-5 text-green-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                                </svg>
                                <span class="text-sm font-semibold text-green-500">₦{{ number_format(abs($change)) }}</span>
                            @else
                                <span class="text-sm text-gray-500">No change</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="text-2xl font-bold text-green-600 mb-1">₦{{ number_format($food->currentPrice()) }}</p>
                    <p class="text-sm text-gray-500">per {{ $latest?->unit ?? 'kg' }}</p>
                </div>

                <!-- Simple Price Chart -->
                <div class="mb-4">
                    <div class="flex items-end space-x-1 h-12">
                        @foreach($trendPrices as $p)
                            <div class="bg-green-400 w-3 rounded-t" style="height: {{ ($p / max($trendPrices->max(),1)) * 100 }}%"></div>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-500 mt-1">7-day trend</p>
                </div>

                <div class="flex items-center justify-between text-sm text-gray-600 mb-4">
                    <span>Updated: {{ optional($latest)->created_at?->format('H:i') ?? 'N/A' }}</span>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-yellow-400 fill-current mr-1" viewBox="0 0 20 20">
                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                        </svg>
                        <span>{{ optional($latest)->rating ?? '—' }}</span>
                    </div>
                </div>

                <div class="flex space-x-2">
                    <a href="{{ route('postprice.index') }}?food={{ $food->id }}" class="flex-1 bg-green-700 text-white py-2 px-4 rounded-lg hover:bg-green-900 transition-colors duration-200 font-semibold text-sm text-center">
                        View Trend
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center text-gray-500 py-16">
                <svg class="mx-auto h-24 w-24 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <p class="text-xl font-semibold">No market data found.</p>
                <p class="text-gray-400 mt-2">Try adjusting your search or filters.</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $foods->links() }}
        </div>
    </div>

    <!-- MARKET ALERTS SUBSCRIPTION -->
    <div class="max-w-4xl mx-auto mt-16 px-6">
        <div class="bg-green-950 p-8 rounded-2xl text-white text-center">
            <h3 class="text-2xl font-bold mb-4">Stay informed on market prices</h3>
            <p class="text-lg text-green-100 mb-6">Use the filters above to compare current food prices by category and market.</p>
            <a href="{{ route('postprice.index') }}" class="inline-block bg-white text-green-800 px-6 py-3 rounded-lg font-bold hover:bg-green-50 transition-colors duration-200">
                Share a price update
            </a>
        </div>
    </div>

    <!-- BOTTOM CTA WITH ANIMATION -->
    <div class="text-center mt-16 mb-20">
        <a href="{{ route('postprice.index') }}"
           class="inline-block px-10 py-5 bg-green-700 text-white font-bold text-lg rounded-full hover:bg-green-900 transition-all duration-300 shadow-lg hover:shadow-xl">
           Post Today's Market Price
        </a>
    </div>

@endsection
