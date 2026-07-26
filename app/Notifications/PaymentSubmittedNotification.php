<?php

namespace App\Notifications;

use App\Channels\TelegramChannel;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    public function via(object $notifiable): array
    {
        return [TelegramChannel::class];
    }

    public function toTelegram(object $notifiable): string
    {
        $order = $this->order->loadMissing(['service', 'items']);
        $network = $order->networkMeta();
        $explorer = $order->explorerUrl();

        $lines = [
            '💰 <b>USDT Payment Submitted</b>',
            '',
            'Order: <b>' . e($order->order_number) . '</b>',
            'Items: ' . e($order->summaryTitle()),
            'Amount: <b>' . number_format((float) $order->payment_amount_usdt, 2) . ' USDT</b>',
            'Network: ' . e($network['label'] ?? $order->payment_network),
            'Customer: ' . e($order->customerName()) . ' (' . e($order->customerEmail()) . ')',
        ];

        if ($order->guest_telegram) {
            $lines[] = 'Telegram: ' . e($order->guest_telegram);
        }

        $lines[] = 'TX: <code>' . e($order->tx_hash) . '</code>';

        if ($explorer) {
            $lines[] = 'Explorer: ' . $explorer;
        }

        $lines[] = '';
        $lines[] = 'Review in admin → Orders';

        return implode("\n", $lines);
    }
}
