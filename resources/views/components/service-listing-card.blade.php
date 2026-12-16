@props([
    'service',
    'mediaRounded' => 'rounded-t-2xl',
])

@php
    $canPurchase = $service->price_type === 'fixed' && (float) $service->price > 0 && $service->status === 'active';
    $isWishlisted = auth()->check() && auth()->user()->wishlists()->where('service_id', $service->id)->exists();
    $averageRating = $service->reviews()->where('is_approved', true)->avg('rating') ?? 0;
    $reviewCount = $service->reviews()->where('is_approved', true)->count();
@endphp

<article {{ $attributes->merge(['class' => 'product-card flex flex-col h-full group relative']) }} x-data="{ isWishlisted: {{ $isWishlisted ? 'true' : 'false' }} }">
    {{-- Wishlist heart button --}}
    @auth
        <button 
            type="button"
            @click="toggleWishlist({{ $service->id }})"
            class="absolute top-3 right-3 z-20 w-9 h-9 rounded-full bg-white/90 dark:bg-dark-surface/90 backdrop-blur-sm flex items-center justify-center shadow-md hover:scale-110 transition duration-200"
            :class="isWishlisted ? 'text-danger' : 'text-gray-400 hover:text-danger'"
            title="{{ $isWishlisted ? __('site.purchase.remove_wishlist') : __('site.purchase.add_wishlist') }}"
            aria-label="{{ $isWishlisted ? __('site.purchase.remove_wishlist') : __('site.purchase.add_wishlist') }}"
        >
            <svg class="w-5 h-5" :class="isWishlisted ? 'fill-current' : 'fill-none'" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
        </button>
    @endauth

    <a href="{{ route('services.show', $service->slug) }}" class="block">
        <x-service-card-media :service="$service" :rounded="$mediaRounded">
            @if($service->price_type === 'fixed')
                <div class="absolute top-3 left-3 bg-primary text-white font-bold px-2.5 py-1 rounded-lg text-xs shadow-brand">
                    ${{ number_format($service->price, 2) }}
                </div>
            @endif
            @if($service->is_featured)
                <div class="absolute bottom-3 right-3 bg-warning text-white text-xs font-bold px-2 py-1 rounded uppercase tracking-wide shadow-sm">
                    {{ __('site.services.featured') }}
                </div>
            @endif
            @if($service->isPayToDownload())
                <div class="absolute bottom-3 left-3 bg-dark/80 text-white text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wide">
                    {{ __('site.services.digital') }}
                </div>
            @endif
        </x-service-card-media>
    </a>

    <div class="p-3 sm:p-5 flex flex-col flex-grow">
        <div class="flex items-center text-xs text-secondary-text mb-1.5 sm:mb-2.5 space-x-2">
            @if($service->country)
                <span class="flex items-center text-dark font-medium truncate">
                    <svg class="w-3.5 h-3.5 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ $service->country->name }}
                </span>
                <span class="text-gray-300">•</span>
            @endif
            <span class="truncate">{{ $service->category->name ?? __('site.common.general') }}</span>
        </div>

        {{-- Rating Stars --}}
        @if($reviewCount > 0)
            <div class="flex items-center gap-1.5 mb-1.5 sm:mb-2">
                <x-rating-stars :rating="$averageRating" size="sm" />
                <span class="text-xs text-secondary-text">({{ $reviewCount }})</span>
            </div>
        @endif

        <a href="{{ route('services.show', $service->slug) }}" class="block mb-1 sm:mb-2">
            <h3 class="font-heading font-semibold text-sm sm:text-lg text-primary-text line-clamp-2 group-hover:text-primary transition">{{ $service->title }}</h3>
        </a>

        <p class="text-xs sm:text-sm text-secondary-text line-clamp-2 mb-3 sm:mb-4 flex-grow hidden sm:block">{{ $service->description }}</p>

        <div class="mt-auto pt-3 sm:pt-4 border-t border-border space-y-2">
            <div class="text-[10px] sm:text-xs text-secondary-text flex items-center">
                <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1 sm:mr-1.5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="truncate">{{ $service->delivery_time }}</span>
            </div>

            @if($canPurchase)
                <div class="flex gap-2">
                    <form action="{{ route('cart.store', $service) }}" method="POST" class="flex-1 min-w-0" data-turbo="false">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-1.5 bg-primary text-white py-2 sm:py-2.5 px-2 sm:px-3 rounded-lg sm:rounded-xl text-[11px] sm:text-sm font-medium hover:bg-primary-hover transition shadow-brand">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <span class="truncate">{{ __('site.purchase.add_to_cart') }}</span>
                        </button>
                    </form>
                    <x-service-quick-view :service="$service" />
                </div>
            @else
                <div class="flex gap-2">
                    <a href="{{ route('services.show', $service->slug) }}" class="flex-1 flex items-center justify-center py-2 sm:py-2.5 rounded-lg sm:rounded-xl border border-border text-xs sm:text-sm font-medium text-primary hover:border-primary/40 hover:bg-primary/5 transition">
                        {{ __('site.services.view_details') }} &rarr;
                    </a>
                    <x-service-quick-view :service="$service" />
                </div>
            @endif
        </div>
    </div>
</article>
