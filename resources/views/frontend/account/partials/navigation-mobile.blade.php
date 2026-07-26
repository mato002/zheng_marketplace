@php
    $mobileLinkClasses = fn (bool $active) => $active
        ? 'bg-primary text-white border-primary shadow-sm'
        : 'bg-white text-secondary-text border-border hover:border-primary/30 hover:text-dark';
@endphp

<nav class="lg:hidden border-t border-border bg-white sticky top-16 sm:top-20 z-40" aria-label="{{ __('site.account.title') }}">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex gap-2 overflow-x-auto hide-scrollbar py-3 -mx-1 px-1">
            @foreach($accountNavLinks as $link)
                <a
                    href="{{ $link['route'] }}"
                    @if(! ($link['turbo'] ?? true)) data-turbo="false" @endif
                    class="relative inline-flex shrink-0 items-center gap-1.5 rounded-full border px-3.5 py-2 text-xs font-semibold whitespace-nowrap transition {{ $mobileLinkClasses($link['active']) }}"
                >
                    {{ $link['label'] }}
                    @if(! empty($link['badge']))
                        <span class="min-w-[1.125rem] h-[1.125rem] px-1 rounded-full bg-danger text-white text-[10px] font-bold inline-flex items-center justify-center">
                            {{ $link['badge'] > 9 ? '9+' : $link['badge'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</nav>
