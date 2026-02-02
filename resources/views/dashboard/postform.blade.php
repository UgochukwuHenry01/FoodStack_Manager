@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 pt-20">

    <div class="max-w-3xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Create Post</h2>
            <a href="{{ route('postprice.index') }}" class="text-sm text-blue-600 hover:underline">Back to Posts</a>
        </div>

        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center space-x-4 mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-lg">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div>
                    <p class="text-gray-600">Share a food price update with images and details.</p>
                </div>
            </div>

            <form action="{{ route('postprice.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Select Food</label>
                        <select name="food_id" class="w-full border border-gray-200 rounded-lg p-3 focus:ring-2 focus:ring-indigo-300" required>
                            <option value="">-- Select Food --</option>
                            @foreach($foods as $food)
                                <option value="{{ $food->id }}">{{ $food->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Current Price (₦)</label>
                        <input type="number" name="price" class="w-full border border-gray-200 rounded-lg p-3 focus:ring-2 focus:ring-indigo-300" placeholder="Enter price" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" class="w-full border border-gray-200 rounded-lg p-3 focus:ring-2 focus:ring-indigo-300" rows="4" placeholder="Add context or details (optional)"></textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Upload Images (max 4)</label>
                    <input id="imagesInput" type="file" name="images[]" class="w-full" multiple accept="image/*">
                    <p id="imagesHelp" class="text-xs text-gray-500 mt-1">You may upload up to 4 images. Max 5MB per image.</p>
                    <p id="imagesError" class="text-sm text-red-600 mt-2 hidden"></p>
                </div>

                <div class="flex items-center space-x-3">
                    <button type="submit" class="inline-flex items-center space-x-2 bg-gradient-to-r from-indigo-600 to-blue-500 hover:from-indigo-700 hover:to-blue-600 text-white px-5 py-2 rounded-lg shadow"> 
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="font-semibold">Post Update</span>
                    </button>

                    <a href="{{ route('postprice.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const input = document.getElementById('imagesInput');
    const errorEl = document.getElementById('imagesError');
    const form = input && input.closest('form');
    const MAX_FILES = 4;
    const MAX_SIZE_KB = 5120; // 5MB

    function validateFiles(files){
        errorEl.classList.add('hidden');
        errorEl.textContent = '';

        if(files.length > MAX_FILES){
            errorEl.textContent = `You can upload up to ${MAX_FILES} images.`;
            errorEl.classList.remove('hidden');
            return false;
        }

        for(let i=0;i<files.length;i++){
            const sizeKB = Math.round(files[i].size / 1024);
            if(sizeKB > MAX_SIZE_KB){
                errorEl.textContent = `${files[i].name} is too large (${sizeKB} KB). Max is ${MAX_SIZE_KB} KB.`;
                errorEl.classList.remove('hidden');
                return false;
            }
        }
        return true;
    }

    if(input && form){
        input.addEventListener('change', function(e){
            validateFiles(e.target.files);
        });

        form.addEventListener('submit', function(e){
            if(!validateFiles(input.files)){
                e.preventDefault();
            }
        });
    }
});
</script>
@endsection