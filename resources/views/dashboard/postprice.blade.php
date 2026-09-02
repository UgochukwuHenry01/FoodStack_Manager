@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 pt-20">

    {{-- HEADER --}}
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <!-- Mobile sidebar toggle -->
                <button id="sidebarToggle" aria-expanded="false" aria-controls="sidebar" role="button" class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:bg-gray-100" aria-label="Toggle sidebar">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-2xl font-bold text-blue-600">MarketCore Blog</h1>
            </div>
            <div class="hidden md:flex items-center space-x-4">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800">Dashboard</a>
            </div>
        </div>
    </header>

    <div class="max-w-6xl mx-auto px-4 py-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 transform -translate-x-full md:relative md:translate-x-0 md:col-span-1 transition-transform duration-200 bg-transparent">
                <div class="sticky top-28 space-y-4 md:static md:bg-transparent">
                    <!-- backdrop for mobile -->
                    <div id="sidebarBackdrop" class="hidden md:hidden fixed inset-0 bg-black bg-opacity-40 z-30"></div>
                    <div class="bg-white p-4 rounded-lg shadow">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold">{{ substr(auth()->user()->name, 0, 1) }}</div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500">Member</p>
                            </div>
                        </div>
                    </div>

                    <nav class="bg-white p-3 rounded-lg shadow space-y-1">
                        <a href="{{ route('postprice.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded hover:bg-gray-50">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l9-4 9 4"></path></svg>
                            <span class="text-sm font-medium text-gray-700">All Posts</span>
                        </a>

                        <a href="{{ route('postprice.create') }}" class="flex items-center space-x-3 px-3 py-2 rounded hover:bg-gray-50">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span class="text-sm font-medium text-gray-700">Create Post</span>
                        </a>

                        <a href="{{ route('postprice.index', ['mine' => 1]) }}" class="flex items-center space-x-3 px-3 py-2 rounded hover:bg-gray-50">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.61 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-sm font-medium text-gray-700">My Posts</span>
                        </a>

                        <a href="{{ route('foodprice') }}" class="flex items-center space-x-3 px-3 py-2 rounded hover:bg-gray-50">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3-1.343-3-3S10.343 2 12 2s3 1.343 3 3-1.343 3-3 3zM6 22c0-3.314 2.686-6 6-6s6 2.686 6 6"/></svg>
                            <span class="text-sm font-medium text-gray-700">Trending Foods</span>
                        </a>

                        <a href="#" class="flex items-center space-x-3 px-3 py-2 rounded hover:bg-gray-50">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span class="text-sm font-medium text-gray-700">Saved</span>
                        </a>

                        <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-3 py-2 rounded hover:bg-gray-50">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.61 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-sm font-medium text-gray-700">Settings</span>
                        </a>
                    </nav>

                    <div class="bg-white p-4 rounded-lg shadow">
                        <h4 class="text-sm font-semibold text-gray-800 mb-2">Quick Stats</h4>
                        <div class="text-xs text-gray-500">Posts: {{ $posts->total() ?? $posts->count() ?? 0 }}</div>
                    </div>
                </div>
            </aside>

            <main class="md:col-span-3">

            <div class="flex items-center justify-end mb-6">
                <a href="{{ route('postprice.create') }}" class="inline-flex items-center space-x-2 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white px-4 py-2 rounded-lg shadow-md transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span class="font-semibold">Create Post</span>
                </a>
            </div>

        {{-- SUCCESS / ERROR --}}
        @if(session('success'))
            <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded mb-6">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="p-4 bg-red-100 border border-red-400 text-red-700 rounded mb-6">{{ session('error') }}</div>
        @endif

        {{-- POSTS FEED --}}
        <div class="space-y-6">
            @forelse($posts as $post)
            <div class="bg-white rounded-lg shadow-md p-6">

                {{-- POST HEADER --}}
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold">
                            {{ substr($post->user->name ?? 'U', 0, 1) }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">{{ $post->user->name ?? 'Unknown' }}</p>
                            <p class="text-sm text-gray-500"><time datetime="{{ $post->created_at->toIso8601String() }}">{{ $post->created_at->diffForHumans() }}</time></p>
                        </div>
                    </div>

                    {{-- EDIT/DELETE for owner --}}
                    <div class="flex space-x-2">
                        @if(auth()->id() == $post->user_id || (auth()->check() && auth()->user()->can('update', $post)))
                        <a href="{{ route('postprice.edit', $post->id) }}" class="text-blue-600 hover:text-blue-800 text-sm">Edit</a>
                        @endif

                        @if(auth()->id() == $post->user_id || (auth()->check() && auth()->user()->can('delete', $post)))
                        <form action="{{ route('postprice.destroy', $post->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                        </form>
                        @endif
                    </div>
                </div>

                {{-- POST CONTENT --}}
                <div class="mb-4">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">
                        {{ $post->food->name ?? 'Food' }} – ₦{{ number_format($post->price) }}
                    </h3>
                    @if($post->description)
                    <p class="text-gray-700 leading-relaxed">{{ $post->description }}</p>
                    @endif
                </div>

                {{-- IMAGES --}}
                @php $images = json_decode($post->images ?: '[]', true) ?: []; @endphp
                @if(count($images))
                <div class="mb-4">
                    <div class="grid grid-cols-1 gap-4">
                        @foreach($images as $img)
                            @php $url = \Illuminate\Support\Facades\Storage::url($img); @endphp
                            <img src="{{ $url }}" alt="{{ $post->food->name ?? 'Post image' }}" loading="lazy" class="rounded-lg w-full h-96 object-cover" />
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- INTERACTION BUTTONS --}}
                <div class="border-t pt-4">
                    <div class="flex items-center justify-between">
                        <button aria-label="Like" class="flex items-center space-x-2 text-gray-600 hover:text-blue-600 transition duration-200">
                            <span class="text-lg" aria-hidden="true">👍</span>
                            <span>Like</span>
                        </button>
                        <button aria-label="Comment" class="flex items-center space-x-2 text-gray-600 hover:text-green-600 transition duration-200">
                            <span class="text-lg" aria-hidden="true">💬</span>
                            <span>Comment</span>
                        </button>
                        <button aria-label="Share" class="flex items-center space-x-2 text-gray-600 hover:text-purple-600 transition duration-200">
                            <span class="text-lg" aria-hidden="true">🔁</span>
                            <span>Share</span>
                        </button>
                        <button aria-label="Dislike" class="flex items-center space-x-2 text-gray-600 hover:text-purple-600 transition duration-200">
                            <span class="text-lg" aria-hidden="true">👎</span>
                            <span>Dislike</span>
                        </button>
                    </div>
                </div>

            </div>
            @empty
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <div class="text-gray-400 mb-4">
                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No posts yet</h3>
                <p class="text-gray-600">Be the first to share a food price update!</p>
            </div>
            @endforelse
        </div>
        <div class="mt-6">
            {{ $posts->links() }}
        </div> 

            </main>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');

    function openSidebar(){
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        if (toggle) toggle.setAttribute('aria-expanded', 'true');
    }
    function closeSidebar(){
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        if (toggle) toggle.setAttribute('aria-expanded', 'false');
    }

    if(toggle){
        toggle.addEventListener('click', function(e){
            if(sidebar.classList.contains('-translate-x-full')){
                openSidebar();
            } else {
                closeSidebar();
            }
        });
    }

    if(backdrop){
        backdrop.addEventListener('click', closeSidebar);
    }

    // Close sidebar on Esc
    document.addEventListener('keydown', function(e){
        if(e.key === 'Escape') closeSidebar();
    });
});
</script>
@endsection
