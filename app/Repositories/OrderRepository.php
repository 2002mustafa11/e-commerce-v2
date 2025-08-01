<?php
namespace App\Repositories;

use App\Models\Order;
use App\Repositories\Interfaces\OrderRepositoryInterface;

    use App\Models\OrderItem;
    use Illuminate\Support\Facades\DB;
class OrderRepository implements OrderRepositoryInterface
{
    public function getAll()
    {
        return Order::with(['user', 'items.product'])->latest()->get();
    }

    public function createFromCart(int $userId, string $address, string $paymentMethod, $cartItems)
    {
        return DB::transaction(function () use ($userId, $address, $paymentMethod, $cartItems) {
            $order = Order::create([
                'user_id' => $userId,
                'address' => $address,
                'payment_method' => $paymentMethod,
                'total' => $cartItems->sum(fn($item) => $item->price * $item->qty),
                'status' => 'pending',
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->id,
                    'quantity' => $item->qty,
                    'price' => $item->price,
                    'color_id' =>  1,
                    'size_id' =>  1,
                    'color' => $item->options->color ?? null,
                    'size' => $item->options->size ?? null,
                ]);
            }
            // dd($order);
            return $order;
        });
    }

    public function getUserOrdersWithDetails($userId)
    {
        return Order::where('user_id', $userId)
            ->with(['items.product'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getUserOrderWithDetails($userId, $orderId): Order
    {
        return Order::where('user_id', $userId)
            ->with([
                'items.product',
                // 'items.warehouse',
                // 'payment',
                // 'shipping',
                // 'invoices'
            ])
            ->findOrFail($orderId);
    }

    public function getById($id)
    {
        return Order::with(['user', 'items.product'])->findOrFail($id);
    }

    public function updateStatus($id, $status)
    {
        $order = Order::findOrFail($id);
        $order->status = $status;
        $order->save();
        return $order;
    }
}
