@props(['variant' => 'sidebar'])

<form method="POST" action="{{ route('logout') }}" data-turbo="false" {{ $attributes->except('variant') }}>
    @csrf
    <button
        type="submit"
        @class([
            'inline-flex items-center gap-2 text-sm font-medium transition',
            'w-full px-3 py-2.5 rounded-xl text-danger hover:bg-danger/5' => $variant === 'sidebar',
            'px-3 py-2 rounded-lg text-danger hover:bg-danger/5 border border-danger/20 shrink-0' => $variant === 'compact',
        ])
    >
        @if($variant === 'sidebar')
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
        @endif
        {{ $variant === 'compact' ? __('Log Out') : __('Log Out') }}
    </button>
</form>
