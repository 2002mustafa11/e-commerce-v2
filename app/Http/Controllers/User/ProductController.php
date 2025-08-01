<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Illuminate\Http\Request;

use App\Services\ProductService;
class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function shop(Request $request){

        $filters = $request->only(['category_id', 'brand_id', 'color_id', 'size_id']);
        $products = $this->productService->filter($filters);
        // dd($filters,$products);
        $extras = $this->productService->getFormExtras(); // categories, brands, colors, sizes
        return view('store.shop', compact('products','extras'));
    }
    public function show($slug)
    {
        // dd();
            // $product = $this->productService->getByIdWithRelations('mntg-2');
            $product = $this->productService->getByIdWithRelations($slug);
        return view('store.detail', compact('product'));
    }
}
