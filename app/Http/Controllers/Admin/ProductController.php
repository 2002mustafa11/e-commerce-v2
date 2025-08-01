<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index(): View
    {
        $products = $this->productService->getAll();
        dd($products);
        return view('admin.products.index', compact('products'));
    }

    public function show($id): View
    {
        $product = $this->productService->getByIdWithRelations($id);
        return view('admin.products.show', compact('product'));
    }

    public function create(): View
    {
        $extras = $this->productService->getFormExtras(); // categories, brands, colors, sizes
        return view('admin.products.create', $extras);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $this->productService->createWithDetails($request->validated());
        return redirect()->route('admin.products.index')->with('success', 'تم إنشاء المنتج بنجاح');
    }

    public function edit($id): View
    {
        $product = $this->productService->getByIdWithRelations($id);
        $extras = $this->productService->getFormExtras();
        return view('admin.products.edit', compact('product') + $extras);
    }

    public function update(ProductRequest $request, $id): RedirectResponse
    {
        $this->productService->updateWithDetails($id, $request->validated());
        return redirect()->route('admin.products.index')->with('success', 'تم تحديث المنتج بنجاح');
    }
     
    public function reviews($id)
    {
        $product = $this->productService->getWithReviews($id);
        return view('admin.products.reviews', compact('product'));
    }

    public function destroy($id): RedirectResponse
    {
        $this->productService->delete($id);
        return redirect()->route('admin.products.index')->with('success', 'تم حذف المنتج');
    }
}
