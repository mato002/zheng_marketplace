@props([
    'service',
    'variant' => 'primary',
    'showBuyNow' => true,
])

@php
    $canPurchase = $service->price_type === 'fixed' && (float) $service->price > 0 && $service->status === 'active';
    $wishlisted = auth()->check()
        && \App\Models\Wishlist::where('user_id', auth()->id())->where('service_id', $service->id)->exists();
@endphp

<div {{ $attributes->merge(['class' => 'space-y-2']) }}>
@if($canPurchase)
    <div class="flex flex-col sm:flex-row gap-2">
        <form action="{{ route('cart.store', $service) }}" method="POST" class="flex-1" data-turbo="false">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center border border-primary text-primary bg-white py-2.5 sm:py-3.5 px-4 rounded-xl text-sm font-medium hover:bg-primary/5 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                {{ __('site.purchase.add_to_cart') }}
            </button>
        </form>
        @if($showBuyNow)
            <a href="{{ route('checkout.quick', $service) }}" class="flex-1 flex items-center justify-center bg-primary text-white py-2.5 sm:py-3.5 px-4 rounded-xl text-sm font-medium hover:bg-primary-hover transition shadow-brand">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ __('site.purchase.buy_now') }}
            </a>
        @endif
    </div>
@endif

@auth
    @if($wishlisted)
        <form method="POST" action="{{ route('account.wishlist.destroy', $service) }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl border border-border text-sm text-secondary-text hover:bg-gray-50 transition">
                {{ __('site.purchase.remove_wishlist') }}
            </button>
        </form>
    @else
        <form method="POST" action="{{ route('account.wishlist.store', $service) }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl border border-border text-sm text-secondary-text hover:bg-gray-50 transition">
                {{ __('site.purchase.add_wishlist') }}
            </button>
        </form>
    @endif
@else
    <a href="{{ route('login') }}" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl border border-border text-sm text-secondary-text hover:bg-gray-50 transition">
        {{ __('site.purchase.add_wishlist') }}
    </a>
@endauth
</div>
