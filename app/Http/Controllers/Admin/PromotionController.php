<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\StorePromotionRequest;
use App\Http\Requests\UpdatePromotionRequest;
use App\Models\Product;
use App\Models\Promotion;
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
        $promotions = $this->promotionService->getAll();
        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        $products = Product::all();
        return view('admin.promotions.create', compact('products'));
    }

    public function store(StorePromotionRequest $request)
    {
        $this->promotionService->create($request->validated());
        return redirect()->route('promotions.index')->with('success', 'تم إنشاء العرض');
    }

    public function edit(Promotion $promotion)
    {
        $products = Product::all();
        return view('admin.promotions.edit', compact('promotion', 'products'));
    }

    public function update(UpdatePromotionRequest $request, Promotion $promotion)
    {
        $this->promotionService->update($promotion, $request->validated());
        return redirect()->route('promotions.index')->with('success', 'تم تحديث العرض');
    }

    public function destroy(Promotion $promotion)
    {
        $this->promotionService->delete($promotion);
        return redirect()->route('promotions.index')->with('success', 'تم حذف العرض');
    }
}

