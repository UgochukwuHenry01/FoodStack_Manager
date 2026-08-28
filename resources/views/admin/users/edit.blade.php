@extends('admin.layouts.app')

@section('admin-content')
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Edit User: {{ $user->name }}</h1>

        <div class="bg-white rounded shadow p-4 max-w-lg">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end">
                    <a href="{{ route('admin.users') }}" class="mr-4 text-gray-600 hover:text-gray-800">Cancel</a>
                    <x-primary-button>Update User</x-primary-button>
                </div>
            </form>
        </div>
    </div>
@endsection
