<?php

namespace App\Notifications;

use App\Models\BuyRequest;
use App\Channels\TelegramChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BuyRequestSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(public BuyRequest $buyRequest) {}

    public function via(object $notifiable): array
    {
        return [TelegramChannel::class];
    }

    public function toTelegram(object $notifiable): string
    {
        $request = $this->buyRequest->loadMissing(['user', 'category', 'country']);
        $lines = [
            '📋 New buy request pending review',
            'Title: '.e($request->title),
            'By: '.e($request->user?->name ?? 'Unknown').' ('.e($request->user?->email ?? 'n/a').')',
            'Category: '.e($request->category?->name ?? '—'),
            'Budget: '.e($request->budget ?: 'Not specified'),
            'Review: '.route('admin.moderation.index'),
        ];

        return implode("\n", $lines);
    }
}
