<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize()
    {
        // only owner may update
        $product = $this->route('product');
        return auth()->check() && $product && $product->user_id === auth()->id();
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'category' => ['required', 'in:food,grocery'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:10240'],
            'stock' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
