<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreChefProfileRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'name' => 'nullable|string|max:255',
            'restaurant_name' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:40',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'specialty' => 'nullable|string|max:255',
            'years_experience' => 'nullable|integer|min:0|max:100',
            'bio' => 'nullable|string|max:2000',
            'hourly_rate' => 'nullable|numeric|min:0',
            'per_meal_rate' => 'nullable|numeric|min:0',
        ];
    }
}
