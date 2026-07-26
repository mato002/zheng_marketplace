<?php

namespace App\Support;

class AdminQuickCreate
{
    public const FIELD_TYPES = [
        'category_id' => 'category',
        'country_id' => 'country',
    ];

    public static function typeForField(string $field): ?string
    {
        return self::FIELD_TYPES[$field] ?? null;
    }

    public static function supportsField(string $field): bool
    {
        return isset(self::FIELD_TYPES[$field]);
    }
}
