<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Str;

class ContactChannels
{
    public const ICON_SLUGS = [
        'telegram' => 'telegram',
        'wechat' => 'wechat',
        'whatsapp' => 'whatsapp',
        'facebook' => 'facebook',
        'instagram' => 'instagram',
        'x' => 'x',
        'linkedin' => 'linkedin',
        'tiktok' => 'tiktok',
        'signal' => 'signal',
        'discord' => 'discord',
        'skype' => 'skype',
    ];

    public const PLATFORMS = [
        'telegram' => 'Telegram',
        'wechat' => 'WeChat',
        'whatsapp' => 'WhatsApp',
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'x' => 'X / Twitter',
        'linkedin' => 'LinkedIn',
        'tiktok' => 'TikTok',
        'signal' => 'Signal',
        'discord' => 'Discord',
        'skype' => 'Skype',
        'email' => 'Email',
        'phone' => 'Phone',
        'other' => 'Other',
    ];

    public static function configured(): array
    {
        $stored = Setting::get('contact_channels');

        if ($stored) {
            $decoded = json_decode($stored, true);

            if (is_array($decoded)) {
                return self::normalize($decoded);
            }
        }

        return self::legacyDefaults();
    }

    public static function normalize(array $channels): array
    {
        return collect($channels)
            ->filter(fn ($channel) => is_array($channel))
            ->map(function (array $channel) {
                $platform = array_key_exists($channel['platform'] ?? '', self::PLATFORMS)
                    ? $channel['platform']
                    : 'other';
                $value = trim((string) ($channel['value'] ?? ''));

                return [
                    'platform' => $platform,
                    'label' => trim((string) ($channel['label'] ?? '')) ?: self::PLATFORMS[$platform],
                    'value' => $value,
                    'enabled' => filter_var($channel['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'url' => self::url($platform, $value),
                ];
            })
            ->filter(fn (array $channel) => $channel['value'] !== '')
            ->values()
            ->all();
    }

    public static function url(string $platform, string $value): ?string
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        if (Str::startsWith($value, ['https://', 'http://', 'mailto:', 'tel:'])) {
            return $value;
        }

        $handle = ltrim($value, '@');

        return match ($platform) {
            'telegram' => 'https://t.me/'.$handle,
            'whatsapp' => 'https://wa.me/'.preg_replace('/\D+/', '', $value),
            'facebook' => 'https://facebook.com/'.$handle,
            'instagram' => 'https://instagram.com/'.$handle,
            'x' => 'https://x.com/'.$handle,
            'linkedin' => 'https://linkedin.com/in/'.$handle,
            'tiktok' => 'https://tiktok.com/@'.$handle,
            'skype' => 'skype:'.$handle.'?chat',
            'email' => 'mailto:'.$value,
            'phone' => 'tel:'.preg_replace('/[^\d+]/', '', $value),
            default => null,
        };
    }

    private static function legacyDefaults(): array
    {
        $channels = [];
        $telegram = Setting::get('telegram_url');
        $whatsapp = Setting::get('whatsapp_url');

        if ($telegram) {
            $channels[] = ['platform' => 'telegram', 'label' => 'Telegram', 'value' => $telegram, 'enabled' => true];
        }

        if ($whatsapp && $whatsapp !== '#') {
            $channels[] = ['platform' => 'whatsapp', 'label' => 'WhatsApp', 'value' => $whatsapp, 'enabled' => true];
        }

        return self::normalize($channels);
    }
}
