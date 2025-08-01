<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        
            return [
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric',
                'category_id' => 'required|exists:categories,id',
                'brand_id' => 'nullable|exists:brands,id',
        
                // الألوان والمقاسات
                'variations' => 'required|array',
                'variations.*.color_id' => 'required|exists:colors,id',
                'variations.*.size_id' => 'required|exists:sizes,id',
                'variations.*.stock' => 'required|integer|min:0',
        
                // الصور
                'images.*' => 'image|max:2048',
            ];
        
        
    
    }
}
