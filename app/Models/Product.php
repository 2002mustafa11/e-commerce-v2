<?php


namespace App\Models;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'category_id',
        'brand_id',
        'promotion_id '
    ];
    // protected $appends = ['final_price'];
    // public $final_price;

    protected static function booted()
    {
        static::creating(function ($product) {
            $product->slug = Str::slug($product->name);
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function colorSizes()
    {
        return $this->hasMany(ProductColorSize::class);
    }
    public function colors()
    {
        return $this->hasManyThrough(Color::class, ProductColorSize::class, 'product_id', 'id', 'id', 'color_id');
    }
    public function sizes()
    {
        return $this->hasManyThrough(Size::class, ProductColorSize::class, 'product_id', 'id', 'id', 'size_id');
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }


    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function isFavoritedBy($userId)
    {
        return $this->favorites()->where('user_id', $userId)->exists();
    }
    public function promotions()
    {
        return $this->belongsTo(Promotion::class, 'promotion_id');
    }

public function activePromotion()
{
    return $this->belongsTo(Promotion::class, 'promotion_id')
        ->where(function ($query) {
            $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
        })
        ->where(function ($query) {
            $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
        });
}
protected function finalPrice(): Attribute
    {
        // dd($this->activePromotion());
        return Attribute::make(
            get: function () {
                $promotion = $this->activePromotion;
                // ->first();
// dd();
                if ($promotion) {
                    // dd($promotion);
                    return match ($promotion->type) {
                        'percentage' => $this->price - ($this->price * ($promotion->value / 100)),
                        'fixed'     => max(0, $this->price - $promotion->value),
                        default     => $this->price,
                    };
                }

                return $this->price;
            }
        );
    }

// دالة تستخدم للحصول على العرض النشط الفعلي (واحد فقط)
public function activePromotionInstance()
{
    return $this->activePromotion()->first();
}

}