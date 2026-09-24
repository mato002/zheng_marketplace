@props(['class' => ''])

@auth
    @php
        $unreadCount = auth()->user()->notifications()->whereNull('read_at')->count();
        $recentNotifications = auth()->user()->notifications()->latest()->take(5)->get();
    @endphp

    <div {{ $attributes->merge(['class' => $class]) }} x-data="{ open: false }" @click.outside="open = false">
        <button type="button" @click="open = !open" class="relative p-2 text-secondary-text hover:text-primary transition rounded-lg hover:bg-primary/5" title="{{ __('Notifications') }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            @if($unreadCount > 0)
                <span class="absolute top-1 right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-primary text-white text-[10px] font-bold flex items-center justify-center leading-none">
                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                </span>
            @endif
        </button>

        <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
             class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-border overflow-hidden z-50" style="display: none;">
            <div class="px-4 py-3 border-b border-border bg-gray-50/80 flex justify-between items-center">
                <p class="text-sm font-semibold text-primary-text">{{ __('Notifications') }}</p>
                @if($unreadCount > 0)
                    <a href="{{ route('account.notifications.read-all') }}" class="text-xs text-primary hover:underline">{{ __('Mark all read') }}</a>
                @endif
            </div>
            
            <div class="max-h-80 overflow-y-auto">
                @if($recentNotifications->count() > 0)
                    @foreach($recentNotifications as $notification)
                        <div class="px-4 py-3 border-b border-border hover:bg-secondary-bg transition {{ $notification->read_at ? 'opacity-60' : 'bg-primary/5' }}">
                            <p class="text-sm text-primary-text mb-1">{{ $notification->data['title'] ?? 'Notification' }}</p>
                            <p class="text-xs text-secondary-text line-clamp-2">{{ $notification->data['message'] ?? $notification->data }}</p>
                            <p class="text-[10px] text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                            @if(!$notification->read_at)
                                <form action="{{ route('account.notifications.read', $notification->id) }}" method="POST" class="mt-2">
                                    @csrf
                                    <button type="submit" class="text-xs text-primary hover:underline">{{ __('Mark read') }}</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                @else
                    <div class="px-4 py-8 text-center">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <p class="text-sm text-secondary-text">{{ __('No notifications yet') }}</p>
                    </div>
                @endif
            </div>

            @if($recentNotifications->count() > 0)
                <div class="px-4 py-3 border-t border-border bg-gray-50/80">
                    <a href="{{ route('account.notifications') }}" class="block text-center text-sm text-primary hover:underline">
                        {{ __('View all notifications') }}
                    </a>
                </div>
            @endif
        </div>
    </div>
@endauth
