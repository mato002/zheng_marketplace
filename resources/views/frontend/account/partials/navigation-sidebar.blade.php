@php($user = auth()->user())

<aside class="hidden lg:block w-64 xl:w-72 flex-shrink-0">
    <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sticky top-24">
        <div class="flex items-center gap-3 pb-5 mb-5 border-b border-border">
            <x-user-avatar :user="$user" size="md" />
            <div class="min-w-0">
                <p class="font-semibold text-dark truncate">{{ $user->name }}</p>
                <p class="text-xs text-secondary-text truncate">{{ $user->email }}</p>
            </div>
        </div>

        <nav class="space-y-1" aria-label="{{ __('site.account.title') }}">
            @foreach($accountNavLinks as $link)
                <a
                    href="{{ $link['route'] }}"
                    @if(! ($link['turbo'] ?? true)) data-turbo="false" @endif
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ $link['active'] ? 'bg-primary/10 text-primary' : 'text-secondary-text hover:bg-gray-50 hover:text-dark' }}"
                >
                    <span class="truncate">{{ $link['label'] }}</span>
                    @if(! empty($link['badge']))
                        <span class="ml-auto text-[10px] font-bold bg-primary text-white rounded-full min-w-[1.25rem] h-5 px-1.5 flex items-center justify-center">
                            {{ $link['badge'] > 9 ? '9+' : $link['badge'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="mt-4 pt-4 border-t border-border">
            @include('frontend.account.partials.logout-button')
        </div>
    </div>
</aside>
