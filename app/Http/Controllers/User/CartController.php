<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Gloudemans\Shoppingcart\Facades\Cart;
use App\Models\Product;
use App\Http\Controllers\Controller;

use function Illuminate\Log\log;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::content();
        return view('store.cart', compact('cartItems'));
    }

    // إضافة منتج للسلة
    public function add(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:120',
            'color' => 'required|exists:colors,name',
            'size' => 'required|exists:sizes,name'
        ]);
    // dd($request);
    $product = Product::findOrFail($productId);

        $existingItem = Cart::search(function ($cartItem) use ($productId, $request) {
            return $cartItem->id == $productId &&
                   $cartItem->options->color == $request->color &&
                   $cartItem->options->size == $request->size;
        });

        if ($existingItem->isNotEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'هذا المنتج موجود بالفعل في سلة التسوق'
            ], 400);
        }


        Cart::add([
            'id' => $product->id,
            'name' => $product->name,
            'qty' => $request->quantity,
            // 'price' => $product->price,
            'price' => $request->final_price,
            'weight' => 0,
            'options' => [
                'image' => $product->images->first()->url ?? 'default-product.jpg',
                'color' => $request->color,
                'size' => $request->size,
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تمت إضافة المنتج إلى السلة بنجاح',
            'cartCount' => Cart::count()
        ]);
    }

    public function update(Request $request, $rowId)
    {
        $request->validate([
            'qty' => 'required|numeric|min:1|max:100'
        ]);

        Cart::update($rowId, $request->qty);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الكمية بنجاح'
        ]);
    }

    public function remove($rowId)
    {
        Cart::remove($rowId);
        return back()->with('success', 'تم حذف المنتج من السلة');
    }

    public function destroy()
    {
        Cart::destroy();
        return back()->with('success', 'تم تفريغ سلة التسوق');
    }
}