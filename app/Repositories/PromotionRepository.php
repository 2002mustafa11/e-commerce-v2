<?php

namespace App\Repositories;

use App\Models\Promotion;

class PromotionRepository
{
    public function all()
    {
        return Promotion::with('products')->latest()->get();
    }

    public function getActive()
    {
        return Promotion::where(function ($query) {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->get();
    }

    public function find(int $id): Promotion
    {
        return Promotion::with([
            'products.images',
            'products.colorSizes.color',
            'products.colorSizes.size',
        ])->findOrFail($id);
    }

    public function create(array $data): Promotion
    {
        return Promotion::create($data);
    }

    public function update(Promotion $promotion, array $data): Promotion
    {
        $promotion->update($data);
        return $promotion;
    }

    public function delete(Promotion $promotion): void
    {
        $promotion->delete();
    }
    public function syncProducts(Promotion $promotion, array $productIds): void
    {
        // Product::where('promotion_id', $promotion->id)->update(['promotion_id' => null]);

        // ثم اربط المنتجات الجديدة
        \App\Models\Product::whereIn('id', $productIds)->update(['promotion_id' => $promotion->id]);
    }
    // public function syncProducts(Promotion $promotion, array $productIds): void
    // {
    //     $promotion->products()->sync($productIds);
    // }
}
