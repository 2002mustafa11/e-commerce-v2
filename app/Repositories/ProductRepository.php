<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\Color;
use App\Models\Size;
use App\Models\Brand;
use App\Models\Category;

class ProductRepository
{
    public function getAll()
    {
        return Product::with([
                // 'colorSizes.color',
                // 'colorSizes.size',
                'images',
                // 'reviews.user',
                // 'activePromotion'
            ])
            ->orderByDesc('id')
            // ->withAvg('reviews', 'rating')
            ->paginate(15);
            // ->map(fn($product) => tap($product, fn($p) => $p->final_price = $p->final_price));

    }
    public function getTopRated($limit = 8)
    {
        return Product::select(['id', 'name', 'price', 'slug', 'category_id', 'brand_id'])
        ->with(['images' , 'activePromotion'])
        ->withAvg('reviews', 'rating')
        ->orderByDesc('reviews_avg_rating')
        ->take($limit)
        ->get();
        // ->map(fn($product) => tap($product, fn($p) => $p->final_price = $p->final_price));

    }
    public function getWithActivePromotions($limit = 8)
    {
        return Product::
        with(['images' , 'activePromotion'])
         ->whereHas('promotions', fn($q) => $q->active())
        ->take($limit)
        ->get();
        // ->map(fn($product) => tap($product, fn($p) => $p->final_price = $p->final_price));

    }

    public function filter(array $filters)
    {
        return Product::with(['images','activePromotion'])
        ->when($filters['name'] ?? null, fn($q, $name) => $q->where('name', $name))
        ->when($filters['category_id'] ?? null, fn($q, $categoryId) => $q->where('category_id', $categoryId))
        ->when($filters['brand_id'] ?? null, fn($q, $brandId) => $q->where('brand_id', $brandId))
        ->when($filters['color_id'] ?? null, function ($q, $colorId) {
            $q->whereHas('colors', fn($q) => $q->where('color_id', $colorId));
        })
        ->when($filters['size_id'] ?? null, function ($q, $sizeId) {
            $q->whereHas('sizes', fn($q) => $q->where('size_id', $sizeId));
        })
        ->when(isset($filters['color_id'], $filters['size_id']), function ($q) use ($filters) {
            $q->whereHas('colorSizes', function ($q) use ($filters) {
                $q->where('color_id', $filters['color_id'])
                  ->where('size_id', $filters['size_id']);
            });
        })
        ->paginate(15);
    }

    public function getById($id)
    {
        return Product::with('activePromotion')->findOrFail($id);
    }
    public function getByIdWithRelations($id)
    {
        $product = Product::select(['id', 'name', 'price', 'slug', 'category_id', 'brand_id','promotion_id','description'])
            ->with([
                'images',
                'activePromotion',
                'colorSizes.color:id,name,hex',
                'colorSizes.size:id,name',
                // 'colors.productColorSizes',
                'reviews.user:id,name,email',

            ])
            ->withAvg('reviews', 'rating')
            ->where('slug', $id)
            ->orWhere('id', $id)
            ->firstOrFail();
            // dd($product);
            return $product;
    }

    public function getFormExtras()
    {
        return [
            'categories' => Category::all(),
            'brands' => Brand::all(),
            'colors' => Color::all(),
            'sizes' => Size::all(),
        ];
    }

    public function create(array $data)
    {
        return Product::create($data);
    }

    public function update($id, array $data)
    {
        $product = $this->getById($id);
        $product->update($data);
        return $product;
    }

    public function delete($id)
    {
        $product = $this->getById($id);
        return $product->delete();
    }

    public function attachColorSize(Product $product, array $variation)
    {
        return $product->colorSizes()->create([
            'color_id' => $variation['color_id'],
            'size_id' => $variation['size_id'],
            'stock_quantity' => $variation['stock'] ?? 0,
        ]);
    }

    public function syncColorSizes(Product $product, array $variations)
    {
        $product->colorSizes()->delete();
        foreach ($variations as $variation) {
            $this->attachColorSize($product, $variation);
        }
    }

    public function addImage(Product $product, string $path)
    {
        return $product->images()->create(['url' => $path]);
    }

    public function getWithReviews($id)
    {
        return Product::with(['reviews.user'])->findOrFail($id);
    }

}
