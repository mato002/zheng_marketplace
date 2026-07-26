<?php

namespace App\Models;

use App\Support\StoredUpload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value'];

    /**
     * Get a setting value by key, with default fallback
     */
    public static function get($key, $default = null)
    {
        return Cache::rememberForever('setting_' . $key, function () use ($key, $default) {
            $setting = self::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Set a setting value
     */
    public static function set($key, $value)
    {
        $setting = self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::forget('setting_' . $key);

        return $setting;
    }

    /**
     * Boolean setting helper ("1", "true", "yes" → true).
     */
    public static function bool(string $key, bool $default = false): bool
    {
        $value = self::get($key);

        if ($value === null || $value === '') {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Public URL for an uploaded branding asset stored under settings/*.
     */
    public static function assetUrl(string $key): ?string
    {
        $path = self::get($key);

        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return StoredUpload::publicUrl($path);
    }

    public static function logoUrl(): ?string
    {
        return self::assetUrl('site_logo');
    }

    public static function faviconUrl(): ?string
    {
        return self::assetUrl('site_favicon');
    }

    public static function faviconMimeType(): string
    {
        $path = parse_url((string) self::get('site_favicon'), PHP_URL_PATH) ?: '';

        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            default => 'image/x-icon',
        };
    }
}
