<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use App\Models\Order;
use Illuminate\Broadcasting\PrivateChannel;
class InvoicePaid extends Notification implements ShouldBroadcast
{
    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('App.Models.User.' . $this->order->user_id)
        ];
    }
    public function via(object $notifiable): array
    {
        return [
            // 'mail',
        'broadcast'
    ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('تم دفع طلبك رقم ' . $this->order->id)
            ->action('عرض الطلب', url('/orders/'.$this->order->id))
            ->line('شكرًا لاستخدامك متجرنا!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'تم دفع الفاتورة',
            'message' => 'تم دفع الطلب رقم '.$this->order->id,
            'order_id' => $this->order->id,
            'amount' => $this->order->total ?? 0,
            'user_id' => $notifiable->id
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return (new BroadcastMessage([
            'message' => 'تم دفع الطلب رقم ' . $this->order->id,
            'order_id' => $this->order->id,
            'amount' => $this->order->total ?? 0,
            'user_id' => $notifiable->id,
            'status' => 'paid',
            'time' => now()->toDateTimeString(),
        ]))
        ->onConnection('database')
        ->onQueue('broadcasts');
    }

}
