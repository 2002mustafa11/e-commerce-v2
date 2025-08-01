<?php

namespace App\Services;

use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Support\Facades\Auth;
// use Cart;
use Gloudemans\Shoppingcart\Facades\Cart;
class OrderService
{
    protected $orderRepo;

    public function __construct(OrderRepositoryInterface $orderRepo)
    {
        $this->orderRepo = $orderRepo;
    }

    public function getAll()
    {
        return $this->orderRepo->getAll();
    }

    public function getUserOrders($userId)
    {
        return $this->orderRepo->getUserOrdersWithDetails($userId);
    }

    public function getUserOrderDetails($userId, $orderId)
    {
        return $this->orderRepo->getUserOrderWithDetails($userId, $orderId);
    }

    public function createFromCart(array $data)
    {

        $userId = Auth::id();
        $cartItems = Cart::content();

        if ($cartItems->isEmpty()) {
            throw new \Exception('السلة فارغة');
        }
        return $this->orderRepo->createFromCart($userId, $data['address'], $data['payment_method'], $cartItems);
    }

    public function getById($id)
    {
        return $this->orderRepo->getById($id);
    }

    public function updateStatus($id, $status)
    {
        return $this->orderRepo->updateStatus($id, $status);
    }



}
