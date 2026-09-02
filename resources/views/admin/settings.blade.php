@extends('admin.layouts.app')

@section('admin-content')
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Settings</h1>

        <div class="bg-white rounded shadow p-4">
            <form method="POST" action="#">
                @csrf

                <div class="mb-4">
                    <label for="site_name" class="block text-sm font-medium text-gray-700">Site Name</label>
                    <input id="site_name" type="text" name="site_name" value="MarketCore Manager" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>

                <div class="mb-4">
                    <label for="contact_email" class="block text-sm font-medium text-gray-700">Contact Email</label>
                    <input id="contact_email" type="email" name="contact_email" value="admin@marketcore.com" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>

                <div class="flex items-center justify-end">
                    <x-primary-button>Save Settings</x-primary-button>
                </div>
            </form>
        </div>
    </div>
@endsection
