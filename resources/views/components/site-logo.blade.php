@props([
    'variant' => 'default', // default | light
    'imgClass' => 'h-8 w-8 sm:h-9 sm:w-9 flex-shrink-0 rounded object-cover',
])

@php
    $siteName = \App\Models\Setting::get('site_name', 'Zheng Marketplace');
    $logoUrl = \App\Models\Setting::logoUrl();

    $defaultTextClass = $variant === 'light' ? 'text-white' : 'text-navy';
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-2 font-heading font-extrabold tracking-tight', $defaultTextClass]) }}>
    @if($logoUrl)
        <img src="{{ $logoUrl }}" alt="" class="{{ $imgClass }}">
    @endif
    <span class="leading-none">
        {{ $siteName }}
    </span>
</span>
