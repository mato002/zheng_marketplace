@props([
    'service',
    'class' => 'w-12 h-12 object-contain mx-auto',
])

@php
    $fallback = 'https://cdn-icons-png.flaticon.com/512/8172/8172776.png';
    $src = $service->domain
        ? 'https://api.companyenrich.com/logo/' . ltrim($service->domain, '/')
        : $fallback;
@endphp

<img
    src="{{ $src }}"
    alt="{{ $service->title }} logo"
    {{ $attributes->merge(['class' => $class]) }}
    onerror="this.onerror=null; this.src='{{ $fallback }}';"
>
