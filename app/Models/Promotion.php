<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'title','image',
        'type',
        'value',
        'min_quantity',
        'free_shipping',
        'starts_at',
        'expires_at',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'free_shipping' => 'boolean',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // public function isActive(): bool
    // {
    //     $now = now();
    //     return ($this->starts_at === null || $this->starts_at <= $now)
    //         && ($this->expires_at === null || $this->expires_at >= $now);
    // }
    public function scopeActive($query)
    {
        return $query->where(function ($query) {
            $query->whereNull('starts_at')
                ->orWhere('starts_at', '<=', now());
        })->where(function ($query) {
            $query->whereNull('expires_at')
                 ->orWhere('expires_at', '>=', now());
        });
    }

}
