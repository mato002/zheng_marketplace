<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentConfirmedNotification extends Notification
{
    use Queueable;

    public function __construct(public Order $order) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['mail'];

        if ($notifiable instanceof \App\Models\User) {
            $channels[] = 'database';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->order->loadMissing(['service', 'items']);
        $siteName = \App\Models\Setting::get('site_name', config('app.name', 'Zheng Marketplace'));
        $accountUrl = $order->buyer_id
            ? route('account.orders.show', $order)
            : route('orders.lookup');

        $mail = (new MailMessage)
            ->subject("Payment confirmed — {$order->order_number}")
            ->greeting('Hello '.$order->customerName().',')
            ->line('Your USDT payment for order **'.$order->order_number.'** has been confirmed.')
            ->line('Amount: '.number_format((float) $order->payment_amount_usdt, 2).' USDT')
            ->line('Items: '.$order->summaryTitle());

        if ($order->downloadableItems()->isNotEmpty()) {
            $first = $order->downloadableItems()->first();
            $downloadItem = ($first instanceof \App\Models\OrderItem) ? $first : null;
            $mail->line('Your digital downloads are now unlocked.')
                ->action('Download files', $order->downloadUrl($downloadItem));
        } else {
            $mail->action('View order', $accountUrl);
        }

        return $mail->salutation('— '.$siteName);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'payment_confirmed',
            'order_number' => $this->order->order_number,
            'amount' => (float) $this->order->payment_amount_usdt,
            'message' => 'Payment confirmed for order '.$this->order->order_number.'. Downloads are unlocked.',
            'url' => $this->order->buyer_id
                ? route('account.orders.show', $this->order)
                : $this->order->payUrl(),
        ];
    }
}
