<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\PaymobPaymentService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Gloudemans\Shoppingcart\Facades\Cart;

class PaymentController extends Controller
{
    protected $paymobService;
    protected $orderService;

    public function __construct(PaymobPaymentService $paymobService, OrderService $orderService)
    {
        $this->paymobService = $paymobService;
        $this->orderService = $orderService;
    }

    public function paymobCallback(Request $request)
    {
        $data = $request->all();

        Log::info('Paymob Callback Received:', $data);

        try {
            // التحقق من صحة البيانات الواردة من Paymob
            if (!$this->paymobService->verifyCallback($data)) {
                Log::error('Paymob callback verification failed', $data);
                return response()->json([
                    'status' => 'error',
                    'message' => 'فشل التحقق من صحة البيانات'
                ], 400);
            }

            // التحقق من نجاح العملية
            if (!($data['success'] ?? false)) {
                Log::error('Paymob payment failed', $data);
                return response()->json([
                    'status' => 'error',
                    'message' => 'فشل عملية الدفع'
                ], 400);
            }

            // الحصول على محتويات عربة التسوق
            $cartItems = Cart::content();
            $cartTotal = Cart::total();

            if ($cartItems->isEmpty()) {
                throw new \Exception('سلة التسوق فارغة');
            }

            // ($userId, $data['address'], $data['payment_method'], $cartItems)
        $order = $this->orderService->createFromCart([
                'payment_method' => 'paymob',
                'payment_status' => 'completed',
                'address' => 'egypt',
                'transaction_id' => $data['obj']['id'] ?? null,
                'payment_data' => json_encode($data)
            ]);

            // تفريغ سلة التسوق بعد إنشاء الطلب
            Cart::destroy();

            Log::info('Order created successfully from cart', [
                'order_id' => $order->id,
                'transaction_id' => $data['obj']['id'] ?? null
            ]);

            // return response()->json([
            //     'status' => 'success',
            //     'message' => 'تم تأكيد الدفع وإنشاء الطلب بنجاح',
            //     'order_id' => $order->id,
            //     'redirect_url' => route('checkout.thankyou', ['order' => $order->id])
            // ]);
            return $this->thankYou($order->id);
        } catch (\Exception $e) {
            Log::error('Error processing payment callback: ' . $e->getMessage(), [
                'exception' => $e,
                'callback_data' => $data
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'حدث خطأ أثناء معالجة الدفع: ' . $e->getMessage()
            ], 500);
        }
    }
    public function thankYou($orderid)
    {
        return view('store.thankyou')->with('success', 'تم تنفيذ الطلب بنجاح.',$orderid);
    }
}