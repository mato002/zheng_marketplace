@props([
    'variant' => 'buttons',
    'class' => '',
])

@php
    $channels = collect(\App\Support\ContactChannels::configured())
        ->where('enabled', true)
        ->values();

    $colors = [
        'telegram' => '#0088cc',
        'wechat' => '#07C160',
        'whatsapp' => '#25D366',
        'facebook' => '#1877F2',
        'instagram' => '#E4405F',
        'x' => '#111827',
        'linkedin' => '#0A66C2',
        'tiktok' => '#111827',
        'signal' => '#3A76F0',
        'discord' => '#5865F2',
        'skype' => '#00AFF0',
        'email' => '#F9561F',
        'phone' => '#334155',
        'other' => '#64748B',
    ];
    $iconSlugs = \App\Support\ContactChannels::ICON_SLUGS;
@endphp

@if($channels->isNotEmpty())
    <div {{ $attributes->merge(['class' => $class]) }}>
        @foreach($channels as $channel)
            @php
                $color = $colors[$channel['platform']] ?? $colors['other'];
                $initial = strtoupper(mb_substr($channel['label'], 0, 1));
                $iconSlug = $iconSlugs[$channel['platform']] ?? null;
            @endphp

            @if($channel['url'])
                <a
                    href="{{ $channel['url'] }}"
                    target="{{ str_starts_with($channel['url'], 'http') ? '_blank' : '_self' }}"
                    rel="noopener"
                    data-turbo="false"
                    @if($variant === 'icons')
                        class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold hover:opacity-85 transition"
                        style="background-color: {{ $color }}"
                        title="{{ $channel['label'] }}"
                    @elseif($variant === 'links')
                        class="text-gray-500 hover:text-white transition"
                    @else
                        class="flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-medium text-white hover:opacity-90 transition shadow-sm"
                        style="background-color: {{ $color }}"
                    @endif
                >
                    @if($variant !== 'links')
                        @if($iconSlug)
                            <img src="https://cdn.simpleicons.org/{{ $iconSlug }}/ffffff" alt="" class="w-4 h-4 object-contain" loading="lazy">
                        @elseif($channel['platform'] === 'email')
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-16 11h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        @elseif($channel['platform'] === 'phone')
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.684l1.5 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.5a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        @else
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-white/20 text-[10px] font-bold">{{ $initial }}</span>
                        @endif
                    @endif
                    @if($variant !== 'icons')
                        {{ $channel['label'] }}
                    @endif
                </a>
            @else
                <button
                    type="button"
                    x-data='{ copied: false, value: @json($channel["value"]) }'
                    @click="navigator.clipboard.writeText(value); copied = true; setTimeout(() => copied = false, 1800)"
                    @if($variant === 'icons')
                        class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold hover:opacity-85 transition"
                        style="background-color: {{ $color }}"
                        title="Copy {{ $channel['label'] }}: {{ $channel['value'] }}"
                    @elseif($variant === 'links')
                        class="text-gray-500 hover:text-white transition"
                        title="Copy {{ $channel['value'] }}"
                    @else
                        class="flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-medium text-white hover:opacity-90 transition shadow-sm"
                        style="background-color: {{ $color }}"
                        title="Copy {{ $channel['value'] }}"
                    @endif
                >
                    @if($variant !== 'links')
                        <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-white/20 text-[10px] font-bold">{{ $initial }}</span>
                    @endif
                    @if($variant === 'icons')
                        @if($iconSlug)
                            <img src="https://cdn.simpleicons.org/{{ $iconSlug }}/ffffff" alt="" class="w-4 h-4 object-contain" loading="lazy">
                        @elseif($channel['platform'] === 'email')
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-16 11h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 002 2v10a2 2 0 002 2z"></path></svg>
                        @elseif($channel['platform'] === 'phone')
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.684l1.5 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.5a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        @else
                            {{ $initial }}
                        @endif
                        <span class="sr-only">{{ $channel['label'] }}</span>
                    @else
                        @if($iconSlug)
                            <img src="https://cdn.simpleicons.org/{{ $iconSlug }}/ffffff" alt="" class="w-4 h-4 object-contain" loading="lazy">
                        @elseif($channel['platform'] === 'email')
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-16 11h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        @elseif($channel['platform'] === 'phone')
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.684l1.5 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.5a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        @endif
                        <span x-show="!copied">{{ $channel['label'] }}</span>
                        <span x-show="copied" x-cloak>Copied!</span>
                        @if($variant === 'buttons')
                            <span class="text-white/75 text-xs truncate">{{ $channel['value'] }}</span>
                        @endif
                    @endif
                </button>
            @endif
        @endforeach
    </div>
@endif
