<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\Order;
use App\Models\User;

class OrderStatusNotification extends Notification
{
    use Queueable;

    public function __construct(public Order $order, public User $actor , public string $message)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'message' => $this->message,


            //actor info
            'actor_id'     => $this->actor->id,
            'actor_name'   => $this->actor->name,
            'image'  => $this->actor->image, // or
        ];
    }
}
