<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadPortfolioRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'caption' => 'nullable|string|max:500',
        ];
    }
}
