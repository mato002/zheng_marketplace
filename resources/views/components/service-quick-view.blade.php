@props(['service'])

@php
    $featuredImageUrl = \App\Support\StoredUpload::publicUrl($service->featured_image);
    $serviceImage = $featuredImageUrl ?: $service->logo_url;
    $galleryMedia = collect();

    if ($featuredImageUrl) {
        $galleryMedia->push($featuredImageUrl);
    }

    foreach ($service->galleryImages as $galleryImage) {
        if ($galleryImageUrl = \App\Support\StoredUpload::publicUrl($galleryImage->image_path)) {
            $galleryMedia->push($galleryImageUrl);
        }
    }

    $galleryMedia = $galleryMedia->unique()->values()->take(3);
@endphp

<div x-data="{ open: false }" @keydown.escape.window="open = false">
    {{-- Trigger Button --}}
    <button type="button" @click="open = true" class="text-xs sm:text-sm font-medium text-primary hover:underline">
        Quick View
    </button>

    {{-- Modal --}}
    <div x-show="open" x-cloak 
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">
        
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>
        
        {{-- Modal Content --}}
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4">
            
            {{-- Close Button --}}
            <button type="button" @click="open = false" class="absolute top-4 right-4 z-10 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-gray-500 hover:text-gray-700 flex items-center justify-center shadow-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <div class="flex flex-col lg:flex-row">
                {{-- Image Section --}}
                <div class="lg:w-1/2 p-6 lg:p-8">
                    @if($galleryMedia->isNotEmpty())
                        <div class="grid gap-3 {{ $galleryMedia->count() === 1 ? 'grid-cols-1' : 'grid-cols-2' }}">
                            @foreach($galleryMedia as $imageUrl)
                                <img src="{{ $imageUrl }}" alt="{{ $service->title }}" class="w-full aspect-[4/3] object-cover rounded-xl">
                            @endforeach
                        </div>
                    @else
                        <div class="aspect-[4/3] bg-gray-100 rounded-xl flex items-center justify-center">
                            <x-brand-logo :service="$service" class="w-20 h-20 object-contain" />
                        </div>
                    @endif
                </div>

                {{-- Details Section --}}
                <div class="lg:w-1/2 p-6 lg:p-8 flex flex-col">
                    <div class="flex items-center gap-2 text-xs text-secondary-text mb-3">
                        @if($service->country)
                            <span class="flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $service->country->name }}
                            </span>
                            <span class="text-gray-300">•</span>
                        @endif
                        <span>{{ $service->category->name ?? 'General' }}</span>
                    </div>

                    <h3 class="text-xl font-heading font-bold text-primary-text mb-3">{{ $service->title }}</h3>

                    <div class="flex items-baseline gap-2 mb-4">
                        @if($service->price_type === 'fixed')
                            <span class="text-3xl font-heading font-bold text-primary">${{ number_format($service->price, 2) }}</span>
                        @else
                            <span class="text-xl font-heading font-bold text-primary">{{ __('site.services.contact_for_price') }}</span>
                        @endif
                        <span class="text-sm text-secondary-text">• {{ $service->delivery_time }}</span>
                    </div>

                    <p class="text-sm text-secondary-text line-clamp-4 mb-6 flex-grow">
                        {{ $service->description }}
                    </p>

                    <div class="space-y-3">
                        <a href="{{ route('services.show', $service->slug) }}" class="btn-primary w-full text-center">
                            {{ __('View Details') }}
                        </a>
                        @if($service->price_type === 'fixed' && $service->price > 0 && \App\Support\UsdtNetworks::paymentsEnabled())
                            <form action="{{ route('cart.store', $service) }}" method="POST" data-turbo="false">
                                @csrf
                                <button type="submit" class="w-full flex items-center justify-center gap-2 border border-border rounded-xl py-2.5 text-sm font-medium text-secondary-text hover:text-primary hover:border-primary/40 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    {{ __('Add to Cart') }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
