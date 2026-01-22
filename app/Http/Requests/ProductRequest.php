<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product');
        
        return [
            // Required fields
            'name' => 'required|array',
            'name.en' => 'required|string|max:255',
            'name.id' => 'nullable|string|max:255',
            'name.zh' => 'nullable|string|max:255',
            
            // Product identifiers
            'hs_code' => 'nullable|string|max:50',
            'cas_number' => 'nullable|string|max:50',
            
            // Image upload
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            
            // Multi-language description
            'description' => 'nullable|array',
            'description.en' => 'nullable|string',
            'description.id' => 'nullable|string',
            'description.zh' => 'nullable|string',
            
            // Multi-language application
            'application' => 'nullable|array',
            'application.en' => 'nullable|string',
            'application.id' => 'nullable|string',
            'application.zh' => 'nullable|string',
            
            // SEO Meta fields
            'meta_title' => 'nullable|array',
            'meta_title.en' => 'nullable|string|max:255',
            'meta_title.id' => 'nullable|string|max:255',
            'meta_title.zh' => 'nullable|string|max:255',
            
            'meta_keyword' => 'nullable|array',
            'meta_keyword.en' => 'nullable|string|max:500',
            'meta_keyword.id' => 'nullable|string|max:500',
            'meta_keyword.zh' => 'nullable|string|max:500',
            
            'meta_description' => 'nullable|array',
            'meta_description.en' => 'nullable|string|max:500',
            'meta_description.id' => 'nullable|string|max:500',
            'meta_description.zh' => 'nullable|string|max:500',
            
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Product name is required',
            'name.en.required' => 'English product name is required',
            'image.image' => 'File must be an image',
            'image.max' => 'Image size must not exceed 2MB',
        ];
    }
}
