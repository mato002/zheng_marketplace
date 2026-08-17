<?php

namespace App\Support;

use Illuminate\Http\RedirectResponse;

class AdminVisibility
{
    public static function isPublishedStatus(string $status): bool
    {
        return $status === 'active';
    }

    public static function toggleActiveStatus(string $status): string
    {
        return $status === 'active' ? 'archived' : 'active';
    }

    public static function flashToggleResult(string $label, bool $isNowPublished): RedirectResponse
    {
        return back()->with(
            'success',
            $isNowPublished
                ? "\"{$label}\" is now published on the website."
                : "\"{$label}\" is now hidden from the website."
        );
    }
}
