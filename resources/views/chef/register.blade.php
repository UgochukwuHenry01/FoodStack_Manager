<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Register as Chef') }}
        </h2>
    </x-slot>

    <div class="py-12 pt-24">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('chef.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Basic Information -->
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="name" value="Full Name" />
                                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required />
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="restaurant_name" value="Restaurant / Brand" />
                                    <x-text-input id="restaurant_name" name="restaurant_name" type="text" class="mt-1 block w-full" :value="old('restaurant_name')" required />
                                    <x-input-error :messages="$errors->get('restaurant_name')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="location" value="Location" />
                                    <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" :value="old('location')" required />
                                    <x-input-error :messages="$errors->get('location')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="phone" value="Phone" />
                                    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone')" required />
                                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="specialty" value="Specialty Cuisine" />
                                    <x-text-input id="specialty" name="specialty" type="text" class="mt-1 block w-full" :value="old('specialty')" />
                                    <x-input-error :messages="$errors->get('specialty')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="years_experience" value="Years of Experience" />
                                    <x-text-input id="years_experience" name="years_experience" type="number" class="mt-1 block w-full" :value="old('years_experience')" />
                                    <x-input-error :messages="$errors->get('years_experience')" class="mt-2" />
                                </div>
                            </div>

                            <div class="mt-4">
                                <x-input-label for="bio" value="Short Bio" />
                                <textarea id="bio" name="bio" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="4">{{ old('bio') }}</textarea>
                                <x-input-error :messages="$errors->get('bio')" class="mt-2" />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="avatar" value="Avatar (Photo)" />
                                <input id="avatar" name="avatar" type="file" accept="image/*" class="mt-1 block w-full" />
                                <x-input-error :messages="$errors->get('avatar')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Pricing -->
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Pricing (Optional)</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="hourly_rate" value="Hourly Rate" />
                                    <x-text-input id="hourly_rate" name="hourly_rate" type="number" step="0.01" class="mt-1 block w-full" :value="old('hourly_rate')" />
                                    <x-input-error :messages="$errors->get('hourly_rate')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="per_meal_rate" value="Per-Meal Rate" />
                                    <x-text-input id="per_meal_rate" name="per_meal_rate" type="number" step="0.01" class="mt-1 block w-full" :value="old('per_meal_rate')" />
                                    <x-input-error :messages="$errors->get('per_meal_rate')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Certifications -->
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Certifications (Optional)</h3>
                            <div id="certifications-container">
                                <div class="certification-item border border-gray-200 rounded p-4 mb-4">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label value="Title" />
                                            <x-text-input name="certifications[0][title]" type="text" class="mt-1 block w-full" />
                                        </div>
                                        <div>
                                            <x-input-label value="File" />
                                            <input name="certifications[0][file]" type="file" accept="application/pdf,image/*" class="mt-1 block w-full" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="add-certification" class="bg-gray-500 text-white px-4 py-2 rounded">Add Another Certification</button>
                        </div>

                        <!-- Portfolio -->
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Portfolio Images (Optional)</h3>
                            <div id="portfolio-container">
                                <div class="portfolio-item border border-gray-200 rounded p-4 mb-4">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label value="Image" />
                                            <input name="portfolio[0][image]" type="file" accept="image/*" class="mt-1 block w-full" />
                                        </div>
                                        <div>
                                            <x-input-label value="Caption" />
                                            <x-text-input name="portfolio[0][caption]" type="text" class="mt-1 block w-full" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="add-portfolio" class="bg-gray-500 text-white px-4 py-2 rounded">Add Another Image</button>
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button>
                                {{ __('Register as Chef') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let certIndex = 1;
        let portfolioIndex = 1;

        document.getElementById('add-certification').addEventListener('click', function() {
            const container = document.getElementById('certifications-container');
            const newItem = document.createElement('div');
            newItem.className = 'certification-item border border-gray-200 rounded p-4 mb-4';
            newItem.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium text-sm text-gray-700">Title</label>
                        <input name="certifications[${certIndex}][title]" type="text" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" />
                    </div>
                    <div>
                        <label class="block font-medium text-sm text-gray-700">File</label>
                        <input name="certifications[${certIndex}][file]" type="file" accept="application/pdf,image/*" class="mt-1 block w-full" />
                    </div>
                </div>
            `;
            container.appendChild(newItem);
            certIndex++;
        });

        document.getElementById('add-portfolio').addEventListener('click', function() {
            const container = document.getElementById('portfolio-container');
            const newItem = document.createElement('div');
            newItem.className = 'portfolio-item border border-gray-200 rounded p-4 mb-4';
            newItem.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium text-sm text-gray-700">Image</label>
                        <input name="portfolio[${portfolioIndex}][image]" type="file" accept="image/*" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <label class="block font-medium text-sm text-gray-700">Caption</label>
                        <input name="portfolio[${portfolioIndex}][caption]" type="text" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" />
                    </div>
                </div>
            `;
            container.appendChild(newItem);
            portfolioIndex++;
        });
    </script>
</x-app-layout>

