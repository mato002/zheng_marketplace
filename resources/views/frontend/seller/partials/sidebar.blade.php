<aside class="w-full lg:w-64 flex-shrink-0">
    <div class="bg-white rounded-2xl border border-border shadow-sm p-4 sm:p-5">
        <div class="flex items-center gap-3 mb-5 pb-5 border-b border-border">
            <x-user-avatar :user="auth()->user()" size="md" />
            <div class="min-w-0">
                <p class="font-medium text-dark truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-secondary-text truncate">{{ __('site.seller.portal') }}</p>
            </div>
        </div>
        <nav class="space-y-1">
            <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('seller.dashboard') ? 'bg-primary/10 text-primary' : 'text-secondary-text hover:bg-gray-50 hover:text-dark' }}">
                {{ __('site.seller.dashboard') }}
            </a>
            <a href="{{ route('seller.services.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('seller.services.*') ? 'bg-primary/10 text-primary' : 'text-secondary-text hover:bg-gray-50 hover:text-dark' }}">
                {{ __('site.seller.my_services') }}
            </a>
            <a href="{{ route('seller.services.create') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium text-secondary-text hover:bg-gray-50 hover:text-dark transition">Create listing</a>
            <a href="{{ route('account.messages.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium text-secondary-text hover:bg-gray-50 hover:text-dark transition">Messages</a>
            <a href="{{ route('seller.orders.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('seller.orders.*') ? 'bg-primary/10 text-primary' : 'text-secondary-text hover:bg-gray-50 hover:text-dark' }}">
                {{ __('site.seller.my_orders') }}
            </a>
            <a href="{{ route('seller.payouts.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('seller.payouts.*') ? 'bg-primary/10 text-primary' : 'text-secondary-text hover:bg-gray-50 hover:text-dark' }}">Payouts</a>
            <a href="{{ route('account.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium text-secondary-text hover:bg-gray-50 hover:text-dark transition">
                {{ __('site.seller.back_to_account') }}
            </a>
        </nav>
    </div>
</aside>
