<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use App\Models\Setting;

class TelegramChannel
{
    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @param  \Illuminate\Notifications\Notification  $notification
     * @return void
     */
    public function send($notifiable, Notification $notification)
    {
        if (method_exists($notification, 'toTelegram')) {
            $message = $notification->toTelegram($notifiable);
            
            $botToken = Setting::get('telegram_bot_token');
            $chatId = Setting::get('telegram_chat_id');

            if ($botToken && $chatId && is_string($message)) {
                $url = "https://api.telegram.org/bot{$botToken}/sendMessage";
                
                try {
                    Http::post($url, [
                        'chat_id' => $chatId,
                        'text' => $message,
                        'parse_mode' => 'HTML',
                    ]);
                } catch (\Exception $e) {
                    // Fail silently or log error
                    \Log::error('Telegram notification failed: ' . $e->getMessage());
                }
            }
        }
    }
}
