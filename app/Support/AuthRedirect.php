<?php

namespace App\Support;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class AuthRedirect
{
    public static function homeUrl(?User $user = null): string
    {
        $user ??= auth()->user();

        if ($user?->isAdmin()) {
            return route('admin.dashboard', absolute: false);
        }

        if ($user?->isSeller()) {
            return route('seller.dashboard', absolute: false);
        }

        return route('account.dashboard', absolute: false);
    }

    public static function home(?User $user = null): RedirectResponse
    {
        return redirect()->intended(static::homeUrl($user));
    }

    public static function intended(?User $user = null, ?string $query = null): RedirectResponse
    {
        $target = static::homeUrl($user);

        if ($query !== null && $query !== '') {
            $target .= str_starts_with($query, '?') ? $query : '?'.$query;
        }

        return redirect()->intended($target);
    }

    public static function claimGuestOrders(User $user): void
    {
        Order::query()
            ->whereNull('buyer_id')
            ->where('guest_email', $user->email)
            ->update(['buyer_id' => $user->id]);
    }
}
