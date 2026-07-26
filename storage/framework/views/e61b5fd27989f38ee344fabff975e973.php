<?php
    $user = auth()->user();
    $unreadNotifications = $user->unreadNotifications()->count();

    $accountNavLinks = [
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
            'badge' => $unreadNotifications,
        ],
        [
            'label' => __('site.account.profile'),
            'route' => route('profile.edit'),
            'active' => request()->routeIs('profile.*'),
            'turbo' => false,
        ],
    ];

    if ($user->isAdmin()) {
        $accountNavLinks[] = [
            'label' => __('site.account.admin_panel'),
            'route' => route('admin.dashboard'),
            'active' => false,
            'turbo' => false,
        ];
    } elseif ($user->isSeller()) {
        $accountNavLinks[] = [
            'label' => __('site.seller.title'),
            'route' => route('seller.dashboard'),
            'active' => request()->routeIs('seller.*'),
            'turbo' => true,
        ];
    }
?>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/frontend/account/partials/nav-links.blade.php ENDPATH**/ ?>