<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('update', $this->route('listing'));
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string|max:5000',
            'category_id' => 'sometimes|required|integer|exists:categories,id',
            'pricing_type' => 'sometimes|required|in:hourly,fixed',
            'price' => 'sometimes|required|numeric|min:0|max:999999.99',
            'city' => 'sometimes|required|string|max:255',
            'suburb' => 'sometimes|required|string|max:255',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|max:5120',
        ];
    }
}
