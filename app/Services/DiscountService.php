<?php

namespace App\Services;

use App\Repositories\DiscountRepository;
use App\Http\Requests\StoreDiscountRequest;
use App\Http\Requests\UpdateDiscountRequest;
use App\Models\Discount;

class DiscountService
{
    protected $discountRepo;

    public function __construct(DiscountRepository $discountRepo)
    {
        $this->discountRepo = $discountRepo;
    }

    public function getAllDiscounts(int $perPage = 15)
    {
        return $this->discountRepo->getAll($perPage);
    }
    public function findById(int $id){
        return $this->discountRepo->findById($id);
    }
    public function createDiscount(StoreDiscountRequest $request): Discount
    {
        $data = $request->validated();
        return $this->discountRepo->create($data);
    }

    public function updateDiscount(UpdateDiscountRequest $request, int $id): Discount
    {
        $data = $request->validated();
        return $this->discountRepo->update($id, $data);
    }

    public function deleteDiscount(int $id): bool
    {
        return $this->discountRepo->delete($id);
    }

    public function validateDiscountCode(string $code): ?Discount
    {
        return $this->discountRepo->findByCode($code);
    }

    public function incrementUsage(int $id): bool
    {
        $discount = $this->discountRepo->findById($id);

        if ($discount->used_count >= $discount->max_usage) {
            return false;
        }

        $discount->increment('used_count');
        return true;
    }
}