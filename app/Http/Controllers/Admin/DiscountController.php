<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDiscountRequest;
use App\Http\Requests\UpdateDiscountRequest;
use App\Services\DiscountService;

class DiscountController extends Controller
{
    protected $discountService;

    public function __construct(DiscountService $discountService)
    {
        $this->discountService = $discountService;
    }

    public function index()
    {
        $discounts = $this->discountService->getAllDiscounts();
        return view('admin.discounts.index', compact('discounts'));
    }

    public function create()
    {
        return view('admin.discounts.create');
    }

    public function store(StoreDiscountRequest $request)
    {
        $discount = $this->discountService->createDiscount($request);

        return redirect()
            ->route('admin.discounts.index')
            ->with('success', 'تم إنشاء كود الخصم بنجاح');
    }

    // public function show($id)
    // {
    //     $discount = $this->discountService->findById($id);
    //     return view('admin.discounts.show', compact('discount'));
    // }

    public function edit($id)
    {
        $discount = $this->discountService->findById($id);
        return view('admin.discounts.edit', compact('discount'));
    }

    public function update(UpdateDiscountRequest $request, $id)
    {
        $discount = $this->discountService->updateDiscount($request, $id);

        return redirect()
            ->route('admin.discounts.index')
            ->with('success', 'تم تحديث كود الخصم بنجاح');
    }

    public function destroy($id)
    {
        $this->discountService->deleteDiscount($id);

        return redirect()
            ->route('admin.discounts.index')
            ->with('success', 'تم حذف كود الخصم بنجاح');
    }
}