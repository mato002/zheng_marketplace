@props([
    'service',
    'rounded' => 'rounded-t-xl sm:rounded-t-2xl',
])

@php
    $featuredUrl = \App\Support\StoredUpload::publicUrl($service->featured_image);
    $fallback = 'https://cdn-icons-png.flaticon.com/512/8172/8172776.png';
    $logoUrl = $service->domain
        ? 'https://api.companyenrich.com/logo/' . ltrim($service->domain, '/')
        : $fallback;
    $imageUrl = $featuredUrl ?: $logoUrl;
@endphp

<div {{ $attributes->merge(['class' => "relative aspect-[4/3] w-full overflow-hidden bg-gray-100 border-b border-border/50 {$rounded}"]) }}>
    <img
        src="{{ $imageUrl }}"
        alt="{{ $service->title }}"
        class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
        loading="lazy"
        onerror="this.onerror=null; this.src='{{ $fallback }}';"
    >
    {{ $slot }}
</div>
