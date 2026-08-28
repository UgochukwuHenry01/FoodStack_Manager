<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // authenticated users with a registered supermarket can create products
        // (they'll be hidden from public until supermarket is approved)
        return auth()->check() && auth()->user()->supermarket;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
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
