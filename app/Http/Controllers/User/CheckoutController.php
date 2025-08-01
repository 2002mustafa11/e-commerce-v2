<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use Cart;
use Gloudemans\Shoppingcart\Facades\Cart;
use App\Services\PaymobPaymentService;

use App\Services\OrderService;
use App\Services\DiscountService;

class CheckoutController extends Controller
{

    protected $orderService;
    protected $paymobService;
    protected $discountService;

    public function __construct(OrderService $orderService, PaymobPaymentService $paymobService,DiscountService $discountService)
    {
        $this->orderService = $orderService;
        $this->paymobService = $paymobService;
        $this->discountService = $discountService;
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
            'payment_method' => 'required|string',
            'discountCode' => 'nullable|string',
        ]);

        $payment_method =$request->payment_method;
        $address = $request->address;
        $discountCode = $request->discountCode;
        // $payment_method = 'paymob';
        // $address = 'street';
        try {
            $cartItems = Cart::content();
            if ($cartItems->isEmpty()) {
                return redirect()->route('0.index')->with('error', 'سلة التسوق فارغة.');
            }
            $total = Cart::total();
            if ($discountCode) {
                $total = $this->Discount($discountCode,$total);
            }
            $totalInCents = (int)($total * 100); // Convert to cents (100 EGP = 10000 cents)
            if ($payment_method === 'paymob') {
                $authToken = $this->paymobService->getAuthToken();
                $orderId = $this->paymobService->createOrder($authToken, $totalInCents);

                $billingData = [
                    'first_name' => auth()->user()->name ?? 'name',
                    'last_name' => 'Client',
                    'email' => auth()->user()->email ?? 'test@example.com',
                    'phone_number' => auth()->user()->phone ?? '0123456789',
                    'apartment' => 'NA',
                    'floor' => 'NA',
                    'street' => $address,
                    'building' => 'NA',
                    'city' => 'Cairo',
                    'country' => 'EG',
                    'state' => 'Cairo',
                ];

                $paymentKey = $this->paymobService->generatePaymentKey($authToken, $orderId, $totalInCents, $billingData);
                $iframeUrl = $this->paymobService->getIframeUrl($paymentKey);

                return redirect()->away($iframeUrl);
            }

            // dd($request->only('address', 'payment_method'));
            $this->orderService->createFromCart($request->only('address', 'payment_method'));
            Cart::destroy();

            return $this->thankYou();
            // return redirect()->route('checkout.thankyou')->with('success', 'تم تنفيذ الطلب بنجاح.');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    public function Discount($discountCode,$total){
        $discount = $this->discountService->validateDiscountCode($discountCode);
        if (!$discount || !$discount->isActive()) {
            return ['status' => false, 'message' => 'كود الخصم غير صالح أو منتهي الصلاحية'];
        }

        if ($discount->type == 'percentage') {
            $discountValue = $total * ($discount->value / 100);
        } else {
            $discountValue = min($discount->value, $total);
        }

        $this->discountService->incrementUsage($discount->id);
        return $total - $discountValue;
    }
    public function showCheckout()
    {
        $cartItems = Cart::content();
        $total = Cart::total();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'سلة التسوق فارغة.');
        }

        return view('store.checkout', compact('cartItems', 'total'));
    }


    public function thankYou()
    {
        return view('store.thankyou')->with('success', 'تم تنفيذ الطلب بنجاح.');
    }
}
