<header class="sticky top-0 z-10 bg-white/95 backdrop-blur border-b border-border">
    <div class="flex items-center gap-3 sm:gap-4 px-4 sm:px-6 py-3 min-h-[4rem]">
        {{-- Left: menu + page heading --}}
        <div class="flex items-center gap-3 min-w-0 flex-1">
            <button type="button" @click="sidebarOpen = !sidebarOpen" class="text-secondary-text hover:text-primary focus:outline-none lg:hidden shrink-0" aria-label="Open menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>

            <div class="min-w-0 flex-1 admin-header-heading [&_h2]:text-base [&_h2]:sm:text-xl [&_h2]:leading-tight">
                @isset($header)
                    {{ $header }}
                @else
                    <div class="text-sm font-medium text-secondary-text truncate">Admin</div>
                @endisset
            </div>
        </div>

        {{-- Right: alerts, storefront, account --}}
        <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
            @php
                $paymentsDue = $adminHeaderStats['payments'] ?? 0;
                $openTickets = $adminHeaderStats['tickets'] ?? 0;
                $newLeads = $adminHeaderStats['leads'] ?? 0;
                $attentionTotal = $paymentsDue + $openTickets + $newLeads;
            @endphp

            {{-- Attention dropdown --}}
            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" @click="open = !open" class="relative p-2 rounded-lg text-secondary-text hover:text-primary-text hover:bg-secondary-bg transition" title="Needs attention">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    @if($attentionTotal > 0)
                        <span class="absolute top-1 right-1 min-w-[1rem] h-4 px-1 rounded-full bg-primary text-white text-[10px] font-bold flex items-center justify-center leading-none">
                            {{ $attentionTotal > 9 ? '9+' : $attentionTotal }}
                        </span>
                    @endif
                </button>

                <div x-show="open" x-cloak x-transition
                     class="absolute right-0 mt-2 w-72 bg-white rounded-xl shadow-lg border border-border overflow-hidden z-50">
                    <div class="px-4 py-3 border-b border-border bg-gray-50/80">
                        <p class="text-sm font-semibold text-primary-text">Needs attention</p>
                        <p class="text-xs text-secondary-text mt-0.5">Quick links to pending work</p>
                    </div>
                    <div class="py-1">
                        <a href="{{ route('admin.orders.index', ['payment_status' => 'submitted']) }}" data-turbo-frame="admin-content" @click="open = false"
                           class="flex items-center justify-between px-4 py-2.5 text-sm hover:bg-secondary-bg transition">
                            <span class="text-primary-text">Payments to confirm</span>
                            <span class="text-xs font-bold {{ $paymentsDue > 0 ? 'text-primary' : 'text-secondary-text' }}">{{ $paymentsDue }}</span>
                        </a>
                        <a href="{{ route('admin.tickets.index') }}" data-turbo-frame="admin-content" @click="open = false"
                           class="flex items-center justify-between px-4 py-2.5 text-sm hover:bg-secondary-bg transition">
                            <span class="text-primary-text">Open tickets</span>
                            <span class="text-xs font-bold {{ $openTickets > 0 ? 'text-warning' : 'text-secondary-text' }}">{{ $openTickets }}</span>
                        </a>
                        <a href="{{ route('admin.leads.index') }}" data-turbo-frame="admin-content" @click="open = false"
                           class="flex items-center justify-between px-4 py-2.5 text-sm hover:bg-secondary-bg transition">
                            <span class="text-primary-text">New leads</span>
                            <span class="text-xs font-bold {{ $newLeads > 0 ? 'text-success' : 'text-secondary-text' }}">{{ $newLeads }}</span>
                        </a>
                        <a href="{{ route('admin.moderation.index') }}" data-turbo-frame="admin-content" @click="open = false"
                           class="flex items-center justify-between px-4 py-2.5 text-sm hover:bg-secondary-bg transition border-t border-border">
                            <span class="text-primary-text">Moderation queue</span>
                            <span class="text-xs text-secondary-text">Review →</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Desktop quick links --}}
            <a href="{{ route('admin.orders.index') }}" data-turbo-frame="admin-content"
               class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium text-secondary-text hover:text-primary-text hover:bg-secondary-bg transition"
               title="Orders">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Orders
            </a>
            <a href="{{ route('admin.settings.index') }}" data-turbo-frame="admin-content"
               class="hidden lg:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium text-secondary-text hover:text-primary-text hover:bg-secondary-bg transition"
               title="Settings">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Settings
            </a>

            <a href="{{ url('/') }}" data-turbo="false" target="_blank" rel="noopener"
               class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium border border-border text-secondary-text hover:text-primary hover:border-primary/40 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                Storefront
            </a>

            <div class="h-6 w-px bg-border hidden sm:block"></div>

            <div class="relative">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" class="flex items-center gap-2 text-sm font-medium text-secondary-text hover:text-primary-text focus:outline-none transition">
                            <x-user-avatar :user="Auth::user()" size="sm" />
                            <span class="hidden sm:block max-w-[8rem] truncate">{{ Auth::user()->name }}</span>
                            <svg class="fill-current h-4 w-4 hidden sm:block" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                    <div class="px-4 py-2 border-b border-border flex items-center gap-3">
                            <x-user-avatar :user="Auth::user()" size="sm" />
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-primary-text truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-secondary-text truncate">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                        <x-dropdown-link :href="route('admin.profile.edit')" data-turbo-frame="admin-content">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('admin.settings.index')" data-turbo-frame="admin-content">
                            {{ __('Settings') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}" data-turbo="false">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</header>
