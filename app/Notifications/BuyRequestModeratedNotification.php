<?php

namespace App\Notifications;

use App\Models\BuyRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BuyRequestModeratedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public BuyRequest $buyRequest,
        public bool $approved,
        public ?string $note = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $request = $this->buyRequest;
        $siteName = \App\Models\Setting::get('site_name', config('app.name', 'Zheng Marketplace'));

        if ($this->approved) {
            return (new MailMessage)
                ->subject('Buy request approved — '.$request->title)
                ->line('Your buy request **'.$request->title.'** is now live on the marketplace.')
                ->action('View request', route('buy-requests.show', $request))
                ->salutation('— '.$siteName);
        }

        $mail = (new MailMessage)
            ->subject('Buy request not approved — '.$request->title)
            ->line('Your buy request **'.$request->title.'** was not approved.');

        if ($this->note) {
            $mail->line('Note: '.$this->note);
        }

        return $mail->salutation('— '.$siteName);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => $this->approved ? 'buy_request_approved' : 'buy_request_rejected',
            'title' => $this->buyRequest->title,
            'message' => $this->approved
                ? 'Your buy request "'.$this->buyRequest->title.'" was approved.'
                : 'Your buy request "'.$this->buyRequest->title.'" was not approved.',
            'url' => $this->approved
                ? route('buy-requests.show', $this->buyRequest)
                : route('buy-requests.create'),
        ];
    }
}
