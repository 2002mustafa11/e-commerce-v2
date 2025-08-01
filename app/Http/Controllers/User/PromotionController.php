<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\PromotionService;

class PromotionController extends Controller
{
    protected PromotionService $promotionService;

    public function __construct(PromotionService $promotionService)
    {
        $this->promotionService = $promotionService;
    }

    public function index()
    {
        $promotions = $this->promotionService->getActive();
        return view('user.promotions.index', compact('promotions'));
    }


    public function show($id)
    {
        $promotion = $this->promotionService->find($id);
    
        if (!$this->promotionService->isActive($promotion)) {
            abort(404, 'العرض غير متاح حالياً');
        }
    
        return view('user.promotions.show', compact('promotion'));
    }
    
}
