<?php

namespace App\Repositories;

use App\Models\Discount;
use Illuminate\Pagination\LengthAwarePaginator;

class DiscountRepository
{
    public function getAll(int $perPage = 15): LengthAwarePaginator
    {
        return Discount::latest()->paginate($perPage);
    }

    public function findById(int $id): Discount
    {
        return Discount::findOrFail($id);
    }

    public function create(array $data): Discount
    {
        return Discount::create($data);
    }

    public function update(int $id, array $data): Discount
    {
        $discount = $this->findById($id);
        $discount->update($data);
        return $discount;
    }

    public function delete(int $id): bool
    {
        return Discount::destroy($id);
    }

    public function getActiveDiscounts()
    {
        return Discount::active()->get();
    }

    public function findByCode(string $code): ?Discount
    {
        return Discount::where('code', $code)->first();
    }
}