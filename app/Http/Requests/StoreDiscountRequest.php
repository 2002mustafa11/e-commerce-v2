<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiscountRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'code' => 'required|string|max:50|unique:discounts,code',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'max_usage' => 'required|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after_or_equal:starts_at'
        ];
    }

    public function attributes()
    {
        return [
            'code' => 'كود الخصم',
            'type' => 'نوع الخصم',
            'value' => 'قيمة الخصم',
            'max_usage' => 'الحد الأقصى للاستخدام',
            'starts_at' => 'تاريخ البدء',
            'expires_at' => 'تاريخ الانتهاء'
        ];
    }
}