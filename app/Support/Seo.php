<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Seo
{
    public static function siteName(): string
    {
        return (string) Setting::get('site_name', 'Zheng Marketplace');
    }

    public static function defaultDescription(): string
    {
        return (string) Setting::get(
            'seo_description',
            'Browse verified crypto accounts, KYC verification, exchange accounts, digital banking, and global digital business services.'
        );
    }

    public static function keywords(): string
    {
        return (string) Setting::get(
            'seo_keywords',
            'verified crypto accounts, KYC verification, exchange accounts, crypto services, digital banking, merchant accounts'
        );
    }

    public static function pageTitle(?string $title = null): string
    {
        $site = self::siteName();

        if (! $title || $title === 'Home') {
            return $site;
        }

        if (Str::endsWith(Str::lower($title), Str::lower($site))) {
            return $title;
        }

        return $title.' | '.$site;
    }

    public static function description(?string $override = null): string
    {
        $text = $override ?: self::defaultDescription();

        return Str::limit(strip_tags($text), 160, '');
    }

    public static function canonical(): string
    {
        $url = url()->current();
        $page = request()->integer('page');

        return $page > 1 ? $url.'?page='.$page : $url;
    }

    /**
     * Absolute URL for social sharing images (Open Graph / Twitter).
     */
    public static function ogImage(?string $override = null): string
    {
        return self::shareImageMeta($override)['url'];
    }

    /**
     * @return array{url: string, alt: string, width: ?int, height: ?int, mime: ?string}
     */
    public static function shareImageMeta(?string $override = null, ?string $pageTitle = null): array
    {
        $candidates = array_filter([
            $override,
            Setting::assetUrl('seo_og_image'),
            Setting::logoUrl(),
        ], fn ($value) => filled($value));

        foreach ($candidates as $candidate) {
            $url = self::absoluteUrl($candidate);
            $dimensions = self::imageDimensions($candidate);

            return [
                'url' => $url,
                'alt' => self::shareImageAlt($pageTitle),
                'width' => $dimensions['width'] ?? 1200,
                'height' => $dimensions['height'] ?? 630,
                'mime' => $dimensions['mime'] ?? null,
            ];
        }

        return [
            'url' => route('share.image'),
            'alt' => self::shareImageAlt($pageTitle),
            'width' => 1200,
            'height' => 630,
            'mime' => 'image/svg+xml',
        ];
    }

    public static function shareImageAlt(?string $pageTitle = null): string
    {
        if ($pageTitle) {
            return self::pageTitle($pageTitle);
        }

        return self::siteName().' — '.self::description();
    }

    public static function organizationLogoUrl(): ?string
    {
        $logo = Setting::logoUrl();

        return $logo ? self::absoluteUrl($logo) : null;
    }

    public static function absoluteUrl(string $url): string
    {
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        return url($url);
    }

    /**
     * @return array{width: ?int, height: ?int, mime: ?string}
     */
    private static function imageDimensions(string $pathOrUrl): array
    {
        if (str_starts_with($pathOrUrl, 'http://') || str_starts_with($pathOrUrl, 'https://')) {
            return ['width' => null, 'height' => null, 'mime' => null];
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($pathOrUrl)) {
            return ['width' => null, 'height' => null, 'mime' => null];
        }

        $size = @getimagesize($disk->path($pathOrUrl));

        if (! is_array($size)) {
            return ['width' => null, 'height' => null, 'mime' => null];
        }

        return [
            'width' => $size[0] ?? null,
            'height' => $size[1] ?? null,
            'mime' => $size['mime'] ?? null,
        ];
    }

    public static function robotsDefault(): string
    {
        return 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    }
}
