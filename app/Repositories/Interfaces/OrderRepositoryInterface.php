<?php
namespace App\Repositories\Interfaces;

interface OrderRepositoryInterface
{
    public function getAll();
    public function getById($id);
    public function updateStatus($id, $status);
    public function createFromCart(int $userId, string $address, string $paymentMethod, $cartItems);
    public function getUserOrderWithDetails($userId, $orderId);
    public function getUserOrdersWithDetails($userId);
}
