<?php

namespace App\Notifications;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderDeliveryNotification extends Notification
{
    use Queueable;

    public function __construct(public Order $order, public OrderItem $item) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your order is ready — '.$this->order->order_number)
            ->greeting('Hello '.$this->order->customerName().',')
            ->line('The seller has delivered your order item: '.$this->item->title.'.')
            ->line('Open the secure order page to review the delivery, download any attached file, and accept or raise an issue.')
            ->action('Review delivery', $this->order->payUrl());
    }
}
