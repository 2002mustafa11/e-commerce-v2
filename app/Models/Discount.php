<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Discount extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'max_usage',
        'used_count',
        'starts_at',
        'expires_at',
    ];

    public function scopeActive(Builder $query)
    {
        return $query->where(function ($query) {
            $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
        })->where(function ($query) {
            $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
        })->whereRaw('used_count < max_usage');
    }

    public function isActive()
    {
        return $this->active()->exists();
    }

    public function getTypeNameAttribute()
    {
        return [
            'percentage' => 'نسبة مئوية',
            'fixed' => 'قيمة ثابتة'
        ][$this->type] ?? $this->type;
    }

}
