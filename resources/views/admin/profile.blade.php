@extends('admin.layouts.app')

@section('admin-content')
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Admin Profile</h1>

        <div class="bg-white rounded shadow p-4">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end">
                    <x-primary-button>Save</x-primary-button>
                </div>
            </form>
        </div>
    </div>
@endsection
