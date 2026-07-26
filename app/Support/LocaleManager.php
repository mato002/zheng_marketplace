<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class LocaleManager
{
    public static function supported(): array
    {
        return config('locales.supported', []);
    }

    public static function isSupported(string $locale): bool
    {
        return array_key_exists($locale, static::supported());
    }

    public static function resolve(Request $request): string
    {
        $locale = $request->session()->get('locale')
            ?? $request->cookie('locale')
            ?? static::detectFromBrowser($request)
            ?? config('locales.default', config('app.locale', 'en'));

        if (! static::isSupported($locale)) {
            $locale = config('locales.default', 'en');
        }

        return $locale;
    }

    public static function detectFromBrowser(Request $request): ?string
    {
        $preferred = $request->getPreferredLanguage(array_keys(static::supported()));

        return $preferred && static::isSupported($preferred) ? $preferred : null;
    }

    public static function apply(string $locale): void
    {
        if (! static::isSupported($locale)) {
            return;
        }

        app()->setLocale($locale);
    }

    public static function currentMeta(): array
    {
        $locale = app()->getLocale();

        return Arr::get(static::supported(), $locale, static::supported()['en'] ?? [
            'name' => 'English',
            'native' => 'English',
            'dir' => 'ltr',
        ]);
    }
}
