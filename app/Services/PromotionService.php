<?php
namespace App\Services;

use App\Models\Promotion;
use App\Repositories\PromotionRepository;
use Illuminate\Support\Facades\DB;

class PromotionService
{
    protected PromotionRepository $promotionRepository;

    public function __construct(PromotionRepository $promotionRepository)
    {
        $this->promotionRepository = $promotionRepository;
    }

    public function getAll()
    {
        return $this->promotionRepository->all();
    }
    
    public function isActive(Promotion $promotion): bool
    {
        return (is_null($promotion->starts_at) || $promotion->starts_at <= now())
            && (is_null($promotion->expires_at) || $promotion->expires_at >= now());
    }
    
    public function getActive()
    {
        return $this->promotionRepository->getActive();
    }
    
    
    public function find($id){
        return $this->promotionRepository->find($id);
    }

    public function create(array $data): Promotion
    {
        return DB::transaction(function () use ($data) {
            $promotion = $this->promotionRepository->create($data);
            $this->promotionRepository->syncProducts($promotion, $data['products']);
            return $promotion;
        });
    }

    public function update(Promotion $promotion, array $data): Promotion
    {
        return DB::transaction(function () use ($promotion, $data) {
            $this->promotionRepository->update($promotion, $data);
            $this->promotionRepository->syncProducts($promotion, $data['products']);
            return $promotion;
        });
    }

    public function delete(Promotion $promotion): void
    {
        $this->promotionRepository->delete($promotion);
    }
}
