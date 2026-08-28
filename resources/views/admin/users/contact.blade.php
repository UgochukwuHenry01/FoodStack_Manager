@extends('admin.layouts.app')

@section('admin-content')
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Contact User: {{ $user->name }}</h1>

        <div class="bg-white rounded shadow p-4 max-w-lg">
            <form method="POST" action="{{ route('admin.users.sendContact', $user) }}">
                @csrf

                <div class="mb-4">
                    <label for="subject" class="block text-sm font-medium text-gray-700">Subject</label>
                    <input id="subject" type="text" name="subject" value="{{ old('subject') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                    <textarea id="message" name="message" rows="6" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>{{ old('message') }}</textarea>
                    <x-input-error :messages="$errors->get('message')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end">
                    <a href="{{ route('admin.users') }}" class="mr-4 text-gray-600 hover:text-gray-800">Cancel</a>
                    <x-primary-button>Send Message</x-primary-button>
                </div>
            </form>
        </div>
    </div>
@endsection
