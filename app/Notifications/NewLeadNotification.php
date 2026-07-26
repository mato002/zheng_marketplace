<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Channels\TelegramChannel;
use App\Models\Lead;

class NewLeadNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $lead;

    /**
     * Create a new notification instance.
     */
    public function __construct(Lead $lead)
    {
        $this->lead = $lead;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [TelegramChannel::class];
    }

    /**
     * Get the telegram representation of the notification.
     */
    public function toTelegram($notifiable)
    {
        return "🔔 <b>New Lead Received!</b>\n\n"
            . "<b>Name:</b> {$this->lead->customer_name}\n"
            . "<b>Contact Method:</b> " . ucfirst($this->lead->preferred_platform) . "\n"
            . "<b>Contact Detail:</b> {$this->lead->contact_handle}\n"
            . "<b>Message:</b>\n{$this->lead->message}\n\n"
            . "Check your admin dashboard to reply.";
    }
}
