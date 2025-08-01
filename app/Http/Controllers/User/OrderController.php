<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $orderService;


    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * عرض جميع طلبات المستخدم
     */
    public function index()
    {
        $orders = $this->orderService->getUserOrders(auth()->id());
        // dd($orders);
        return view('store.orders.index', compact('orders'));
    }

    /**
     * عرض تفاصيل طلب معين
     */
    public function show($id)
    {
        $order = $this->orderService->getUserOrderDetails(auth()->id(), $id);
        // dd($order);

        return view('store.orders.show', compact('order'));
    }

    // /**
    //  * تتبع حالة الطلب
    //  */
    // public function track($id)
    // {
    //     $tracking = $this->orderService->trackOrder(auth()->id(), $id);
    //     return view('user.orders.track', compact('tracking'));
    // }

    public function cancel($id)
    {
        $result = $this->orderService->updateStatus($id, 'cancel');
        return redirect()->back()->with(
            $result['status'] ? 'success' : 'error',
            $result['message']
        );
    }
}