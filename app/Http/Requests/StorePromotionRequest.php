<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'image' => 'required|string|max:255',
            'type' => 'required|in:percentage,fixed,bogo,free_shipping,gift',
            'value' => 'nullable|numeric',
            'min_quantity' => 'nullable|integer',
            'free_shipping' => 'boolean',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after_or_equal:starts_at',
            'products' => 'required|array',
            'products.*' => 'exists:products,id',
        ];
    }
}
