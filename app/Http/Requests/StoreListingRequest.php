<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isProvider();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'category_id' => 'required|integer|exists:categories,id',
            'pricing_type' => 'required|in:hourly,fixed',
            'price' => 'required|numeric|min:0|max:999999.99',
            'city' => 'required|string|max:255',
            'suburb' => 'required|string|max:255',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|max:5120', // 5MB per image
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Listing title is required.',
            'description.required' => 'Description is required.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category does not exist.',
            'pricing_type.required' => 'Pricing type is required.',
            'price.required' => 'Price is required.',
            'price.numeric' => 'Price must be a number.',
            'city.required' => 'City is required.',
            'suburb.required' => 'Suburb/locality is required.',
            'images.max' => 'You can upload a maximum of 10 images.',
            'images.*.image' => 'All files must be images.',
            'images.*.max' => 'Each image must not exceed 5MB.',
        ];
    }
}
