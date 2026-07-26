@props(['active' => false])

@php
$classes = ($active ?? false)
    ? 'admin-nav-link flex items-center px-4 py-3 mx-0 rounded-lg text-sm font-heading font-medium text-white bg-primary transition duration-300'
    : 'admin-nav-link flex items-center px-4 py-3 mx-0 rounded-lg text-sm font-heading font-medium text-white/75 hover:text-white hover:bg-primary transition duration-300';
@endphp

<a {{ $attributes->merge(['class' => $classes, 'data-turbo-frame' => 'admin-content']) }}>
    {{ $slot }}
</a>
