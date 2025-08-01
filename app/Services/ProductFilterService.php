<?php
// app/Services/ProductFilterService.php

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

class ProductFilterService
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function apply(): Builder
    {
        return Product::query()
            ->with(['images', 'activePromotion'])
            ->when($this->filters['category_id'] ?? null, fn($q, $value) => $q->where('category_id', $value))
            ->when($this->filters['brand_id'] ?? null, fn($q, $value) => $q->where('brand_id', $value))
            ->when($this->filters['price_min'] ?? null, fn($q, $value) => $q->where('price', '>=', $value))
            ->when($this->filters['price_max'] ?? null, fn($q, $value) => $q->where('price', '<=', $value))
            ->when($this->filters['has_promotion'] ?? null, fn($q) => $q->whereHas('promotions', fn($q) => $q->active()))
            ->when($this->filters['search'] ?? null, fn($q, $term) =>$q->where('name', 'like', '%' . $term . '%'))
            ->when($this->filters['color_id'] ?? null, fn($q, $id) =>$q->whereHas('colorSizes.color', fn($q) => $q->where('id', $id)))

            ->when($this->filters['sort'] ?? null, function ($q, $sort) {
                return match ($sort) {
                    'price_asc' => $q->orderBy('price', 'asc'),
                    'price_desc' => $q->orderBy('price', 'desc'),
                    'rating' => $q->withAvg('reviews', 'rating')->orderByDesc('reviews_avg_rating'),
                    default => $q->orderBy('created_at', 'desc'),
                };
            });
    }

    public function getResults($paginate = true, $perPage = 12)
    {
        $query = $this->apply();

        return $paginate ? $query->paginate($perPage) : $query->get();
    }
}
