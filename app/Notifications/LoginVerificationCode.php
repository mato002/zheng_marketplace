<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginVerificationCode extends Notification
{
    use Queueable;

    public function __construct(
        public readonly string $code,
        public readonly int $expiresInMinutes = 10,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $siteName = \App\Models\Setting::get('site_name', config('app.name', 'Zheng Marketplace'));

        return (new MailMessage)
            ->subject("Your {$siteName} login code")
            ->greeting('Hello '.$notifiable->name.',')
            ->line('Use this verification code to finish signing in:')
            ->line('**'.$this->code.'**')
            ->line("This code expires in {$this->expiresInMinutes} minutes.")
            ->line('If you did not try to sign in, you can ignore this email — your account is still secure.')
            ->salutation('— '.$siteName);
    }
}
