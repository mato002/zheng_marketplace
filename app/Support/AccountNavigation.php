<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Collection;

class AccountNavigation
{
    /**
     * @return Collection<int, array{
     *     label: string,
     *     route: string,
     *     active: bool,
     *     turbo: bool,
     *     badge?: int
     * }>
     */
    public static function links(?User $user = null): Collection
    {
        $user ??= auth()->user();

        $links = collect([
            [
                'label' => __('site.account.dashboard'),
                'route' => route('account.dashboard'),
                'active' => request()->routeIs('account.dashboard'),
                'turbo' => true,
            ],
            [
                'label' => __('site.account.my_orders'),
                'route' => route('account.orders.index'),
                'active' => request()->routeIs('account.orders.*'),
                'turbo' => true,
            ],
            [
                'label' => 'Messages',
                'route' => route('account.messages.index'),
                'active' => request()->routeIs('account.messages.*'),
                'turbo' => true,
                'badge' => \App\Models\Message::whereHas('conversation', fn ($query) => $query->where('buyer_id', $user->id)->orWhere('seller_id', $user->id))
                    ->where('sender_id', '!=', $user->id)->where('is_read', false)->count(),
            ],
            [
                'label' => __('site.account.wishlist'),
                'route' => route('account.wishlist'),
                'active' => request()->routeIs('account.wishlist'),
                'turbo' => true,
            ],
            [
                'label' => __('site.account.tickets'),
                'route' => route('account.tickets.index'),
                'active' => request()->routeIs('account.tickets.*'),
                'turbo' => true,
            ],
            [
                'label' => __('site.account.notifications'),
                'route' => route('account.notifications'),
                'active' => request()->routeIs('account.notifications'),
                'turbo' => true,
                'badge' => $user->unreadNotifications()->count(),
            ],
            [
                'label' => __('site.account.profile'),
                'route' => route('profile.edit'),
                'active' => request()->routeIs('profile.*'),
                'turbo' => false,
            ],
        ]);

        if ($user->isAdmin()) {
            $links->push([
                'label' => __('site.account.admin_panel'),
                'route' => route('admin.dashboard'),
                'active' => false,
                'turbo' => false,
            ]);
        } elseif ($user->isSeller()) {
            $links->push([
                'label' => __('site.seller.title'),
                'route' => route('seller.dashboard'),
                'active' => request()->routeIs('seller.*'),
                'turbo' => true,
            ]);
        }

        return $links;
    }
}
