@props([
    'showName' => true,
    'align' => 'right',
])

<div class="relative">
    <x-dropdown :align="$align" width="48">
        <x-slot name="trigger">
            <button type="button" class="flex items-center gap-2 text-sm font-medium text-secondary-text hover:text-primary focus:outline-none transition rounded-lg px-2 py-1.5 hover:bg-primary/5">
                <x-user-avatar :user="auth()->user()" size="sm" />
                @if($showName)
                    <span class="hidden sm:block max-w-[7rem] truncate">{{ auth()->user()->name }}</span>
                    <svg class="fill-current h-4 w-4 hidden sm:block" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                @endif
            </button>
        </x-slot>

        <x-slot name="content">
            <div class="px-4 py-2 border-b border-border flex items-center gap-3">
                <x-user-avatar :user="auth()->user()" size="sm" />
                <div class="min-w-0">
                    <p class="text-sm font-medium text-primary-text truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-secondary-text truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <x-dropdown-link :href="route('account.dashboard')" data-turbo="false">
                {{ __('site.nav.my_account') }}
            </x-dropdown-link>
            <x-dropdown-link :href="route('profile.edit')" data-turbo="false">
                {{ __('site.account.profile') }}
            </x-dropdown-link>
            <form method="POST" action="{{ route('logout') }}" data-turbo="false">
                @csrf
                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                    {{ __('Log Out') }}
                </x-dropdown-link>
            </form>
        </x-slot>
    </x-dropdown>
</div>
