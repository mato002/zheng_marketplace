@props([
    'user' => null,
    'size' => 'md',
])

@php
    $user ??= auth()->user();
    $sizes = [
        'sm' => 'w-8 h-8 text-xs',
        'md' => 'w-10 h-10 text-sm',
        'lg' => 'w-16 h-16 text-xl',
        'xl' => 'w-24 h-24 text-3xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $avatarUrl = $user?->avatarUrl();
    $initial = $user?->avatarInitial() ?? '?';
@endphp

@if($avatarUrl)
    <img
        src="{{ $avatarUrl }}"
        alt="{{ $user->name }}"
        {{ $attributes->class([$sizeClass, 'rounded-full object-cover border border-border shrink-0']) }}
    >
@else
    <span {{ $attributes->class([$sizeClass, 'rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold uppercase shrink-0']) }}>
        {{ $initial }}
    </span>
@endif
