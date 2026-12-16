@extends('layouts.public')

@section('title', $service->meta_title ?: $service->title)
@section('meta_description', $service->meta_description ?: Str::limit(strip_tags($service->description), 160))
@section('og_type', 'product')
@section('og_image', \App\Support\StoredUpload::publicUrl($service->featured_image) ?: ($service->logo_url ?: ($service->domain ? 'https://api.companyenrich.com/logo/' . $service->domain : '')))

@php
    $approvedReviews = $service->reviews;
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

    $galleryMedia = $galleryMedia->unique()->values();
    $productSchema = \App\Support\ProductSchema::forService($service, $approvedReviews, $galleryMedia, $serviceImage);
    
    // Rating breakdown calculations
    $totalReviews = $approvedReviews->count();
    $averageRating = $totalReviews > 0 ? $approvedReviews->avg('rating') : 0;
    $ratingBreakdown = [
        5 => $approvedReviews->where('rating', 5)->count(),
        4 => $approvedReviews->where('rating', 4)->count(),
        3 => $approvedReviews->where('rating', 3)->count(),
        2 => $approvedReviews->where('rating', 2)->count(),
        1 => $approvedReviews->where('rating', 1)->count(),
    ];
@endphp

@push('structured_data')
<script type="application/ld+json">
{!! json_encode(array_filter($productSchema, fn ($value) => $value !== null && $value !== ''), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => array_values(array_filter([
        ['@type' => 'ListItem', 'position' => 1, 'name' => __('site.nav.home'), 'item' => route('home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => __('site.nav.services'), 'item' => route('services.index')],
        $service->category ? ['@type' => 'ListItem', 'position' => 3, 'name' => $service->category->name, 'item' => route('categories.show', $service->category->slug)] : null,
        ['@type' => 'ListItem', 'position' => $service->category ? 4 : 3, 'name' => $service->title, 'item' => route('services.show', $service->slug)],
    ])),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<div class="bg-secondary-bg py-6 sm:py-12 border-b border-border">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs (scrollable on mobile) -->
        <nav class="mb-4 sm:mb-6 -mx-4 px-4 sm:mx-0 sm:px-0 overflow-x-auto hide-scrollbar">
            <ol class="flex items-center text-xs sm:text-sm text-secondary-text whitespace-nowrap">
                <li><a href="{{ route('home') }}" class="hover:text-primary transition">{{ __('site.nav.home') }}</a></li>
                <li><span class="mx-1.5 sm:mx-2">/</span></li>
                <li><a href="{{ route('services.index') }}" class="hover:text-primary transition">{{ __('site.nav.services') }}</a></li>
                <li><span class="mx-1.5 sm:mx-2">/</span></li>
                @if($service->category)
                    <li><a href="{{ route('categories.show', $service->category->slug) }}" class="hover:text-primary transition">{{ $service->category->name }}</a></li>
                    <li><span class="mx-1.5 sm:mx-2">/</span></li>
                @endif
                <li class="text-dark font-medium truncate max-w-[160px] sm:max-w-xs">{{ $service->title }}</li>
            </ol>
        </nav>

        <div class="flex flex-col lg:flex-row gap-6 lg:gap-10">
            
            <!-- Left Column: Main Details -->
            <div class="w-full lg:w-2/3 xl:w-8/12">
                <h1 class="text-xl sm:text-2xl lg:text-4xl font-heading font-bold text-dark mb-2 sm:mb-4 leading-tight">{{ $service->title }}</h1>
                
                <div class="flex flex-wrap items-center gap-2 sm:gap-4 text-xs sm:text-sm text-secondary-text mb-4 sm:mb-8">
                    @if($service->country)
                        <a href="{{ route('countries.show', strtolower($service->country->iso_code)) }}" class="flex items-center text-dark font-medium bg-white px-2 sm:px-3 py-1 sm:py-1.5 rounded-full border border-border hover:border-primary/40 hover:text-primary transition">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1 sm:mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ $service->country->name }}
                        </a>
                    @endif
                    <span class="flex items-center">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1 sm:mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        {{ $service->category->name ?? __('site.common.general') }}
                    </span>
                    <span class="flex items-center text-success font-medium">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ __('site.services.verified_listing') }}
                    </span>
                </div>

                @if($service->seller)
                    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-border bg-white px-4 py-3 shadow-sm">
                        <div class="flex min-w-0 items-center gap-3">
                            <x-user-avatar :user="$service->seller" size="md" />
                            <div class="min-w-0">
                                <p class="text-[11px] font-medium uppercase tracking-wide text-secondary-text">{{ __('site.services.sold_by') }}</p>
                                <p class="truncate text-sm font-semibold text-dark">{{ $service->seller->name }}</p>
                            </div>
                        </div>
                        @if($totalReviews > 0)
                            <div class="flex items-center gap-2" aria-label="{{ number_format($averageRating, 1) }} {{ __('site.services.rating') }} · {{ trans_choice('site.services.review_count', $totalReviews, ['count' => $totalReviews]) }}">
                                <x-rating-stars :rating="$averageRating" size="sm" />
                                <span class="text-xs font-semibold text-dark">{{ number_format($averageRating, 1) }}</span>
                                <span class="text-xs text-secondary-text">({{ $totalReviews }})</span>
                            </div>
                        @else
                            <span class="text-xs text-secondary-text">{{ __('site.services.new_listing') }}</span>
                        @endif
                    </div>
                @endif

                <!-- Mobile Price + CTA Card (shown above content on small screens) -->
                <div class="lg:hidden bg-white rounded-xl border border-border p-4 shadow-sm mb-5">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <span class="text-xs font-medium text-secondary-text uppercase tracking-wider block mb-0.5">{{ __('site.common.price') }}</span>
                            @if($service->price_type === 'fixed')
                                <div class="text-2xl font-heading font-bold text-dark">${{ number_format($service->price, 2) }}</div>
                            @else
                                <div class="text-lg font-heading font-bold text-dark">{{ __('site.services.contact_for_price') }}</div>
                            @endif
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-secondary-text">{{ __('site.common.delivery') }}</div>
                            <div class="text-sm font-medium text-dark">{{ $service->delivery_time }}</div>
                        </div>
                    </div>
                    @if($service->isPayToDownload())
                        <div class="mb-3 rounded-lg border border-primary/20 bg-primary/5 px-3 py-2.5 flex items-start gap-2">
                            <svg class="w-4 h-4 text-primary mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            <p class="text-xs text-secondary-text leading-snug"><span class="font-semibold text-dark">{{ __('site.services.pay_unlock_short') }}</span> — {{ __('site.services.pay_unlock_desc') }}</p>
                        </div>
                    @endif
                    <div class="space-y-2">
                        @if($service->seller_id)
                            @auth
                                @if((int) $service->seller_id !== (int) auth()->id())
                                    <form method="POST" action="{{ route('services.messages.start', $service) }}">@csrf<button class="w-full rounded-lg border border-primary px-4 py-2.5 text-sm font-semibold text-primary hover:bg-primary/5">{{ __('site.services.message_seller') }}</button></form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="block w-full rounded-lg border border-primary px-4 py-2.5 text-center text-sm font-semibold text-primary hover:bg-primary/5">{{ __('site.services.sign_in_message_seller') }}</a>
                            @endauth
                        @endif
                        @if($service->price_type === 'fixed' && $service->price > 0 && \App\Support\UsdtNetworks::paymentsEnabled())
                            <x-purchase-actions :service="$service" class="!flex-col" />
                        @endif
                        <x-contact-channels class="grid grid-cols-2 gap-2" />
                    </div>
                </div>

                <!-- Service image gallery -->
                <div
                    class="mb-5 sm:mb-10"
                    x-data="{
                        images: @js($galleryMedia->all()),
                        active: null,
                        open(index) { this.active = index },
                        close() { this.active = null },
                        previous() { this.active = (this.active - 1 + this.images.length) % this.images.length },
                        next() { this.active = (this.active + 1) % this.images.length }
                    }"
                    x-on:keydown.escape.window="close()"
                    x-on:keydown.left.window="if (active !== null && images.length > 1) previous()"
                    x-on:keydown.right.window="if (active !== null && images.length > 1) next()"
                >
                    @if($galleryMedia->isNotEmpty())
                        <div class="grid gap-2 sm:gap-3 {{ $galleryMedia->count() === 1 ? 'grid-cols-1' : ($galleryMedia->count() === 2 ? 'grid-cols-2' : 'grid-cols-2 sm:grid-cols-3') }}">
                            @foreach($galleryMedia->take(6) as $imageUrl)
                                <button
                                    type="button"
                                    x-on:click="open({{ $loop->index }})"
                                    class="relative group overflow-hidden rounded-xl border border-border bg-gray-100 shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 {{ $galleryMedia->count() === 1 ? 'aspect-video' : 'aspect-[4/3]' }}"
                                    aria-label="Open image {{ $loop->iteration }} of {{ $galleryMedia->count() }}"
                                >
                                    <img
                                        src="{{ $imageUrl }}"
                                        alt="{{ $service->title }} image {{ $loop->iteration }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                        {{ $loop->first ? '' : 'loading=lazy' }}
                                    >
                                    <span class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition"></span>
                                    @if($loop->iteration === 6 && $galleryMedia->count() > 6)
                                        <span class="absolute inset-0 bg-black/60 text-white flex items-center justify-center text-xl sm:text-2xl font-bold">
                                            +{{ $galleryMedia->count() - 6 }} more
                                        </span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    @else
                        <div class="h-48 sm:h-56 rounded-xl sm:rounded-2xl bg-gray-50 flex items-center justify-center border border-border shadow-sm">
                            <x-brand-logo :service="$service" class="w-20 h-20 sm:w-28 sm:h-28 object-contain mx-auto" />
                        </div>
                    @endif

                    <div
                        x-cloak
                        x-show="active !== null"
                        x-transition.opacity
                        class="fixed inset-0 z-[100] bg-black/90 p-4 sm:p-8 flex items-center justify-center"
                        role="dialog"
                        aria-modal="true"
                        aria-label="Service image viewer"
                        x-on:click.self="close()"
                    >
                        <button type="button" x-on:click="close()" class="absolute top-4 right-4 sm:top-6 sm:right-6 w-11 h-11 rounded-full bg-white/10 text-white hover:bg-white/20 flex items-center justify-center" aria-label="Close image viewer">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                        <button x-cloak x-show="images.length > 1" type="button" x-on:click="previous()" class="absolute left-3 sm:left-6 w-11 h-11 rounded-full bg-white/10 text-white hover:bg-white/20 flex items-center justify-center" aria-label="Previous image">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <img x-bind:src="active !== null ? images[active] : ''" alt="{{ $service->title }}" class="max-w-full max-h-full object-contain rounded-lg">
                        <button x-cloak x-show="images.length > 1" type="button" x-on:click="next()" class="absolute right-3 sm:right-6 w-11 h-11 rounded-full bg-white/10 text-white hover:bg-white/20 flex items-center justify-center" aria-label="Next image">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <span x-show="active !== null" class="absolute bottom-4 sm:bottom-6 text-sm text-white/80" x-text="`${active + 1} / ${images.length}`"></span>
                    </div>
                </div>

                <!-- Content Sections -->
                <div class="bg-white rounded-xl sm:rounded-2xl border border-border p-4 sm:p-8 shadow-sm space-y-6 sm:space-y-10" data-reveal>
                    
                    <section>
                        <h2 class="text-lg sm:text-2xl font-heading font-bold text-dark mb-2 sm:mb-4">{{ __('site.services.description') }}</h2>
                        <div class="prose prose-sm sm:prose-blue max-w-none text-secondary-text leading-relaxed">
                            {!! nl2br(e($service->description)) !!}
                        </div>
                    </section>

                    @if($service->requirements)
                        <hr class="border-border">
                        <section>
                            <h2 class="text-lg sm:text-2xl font-heading font-bold text-dark mb-2 sm:mb-4">{{ __('site.services.requirements') }}</h2>
                            <div class="bg-blue-50/50 border border-blue-100 rounded-lg sm:rounded-xl p-3 sm:p-6 prose prose-sm sm:prose-blue max-w-none text-secondary-text">
                                {!! nl2br(e($service->requirements)) !!}
                            </div>
                        </section>
                    @endif
                </div>

                <!-- Reviews Section -->
                <div class="mt-6 sm:mt-10 bg-white rounded-xl sm:rounded-2xl border border-border p-4 sm:p-8 shadow-sm" data-reveal>
                    <h2 class="text-lg sm:text-2xl font-heading font-bold text-dark mb-4 sm:mb-6">{{ __('site.services.reviews') }}</h2>
                    
                    @if($totalReviews > 0)
                        {{-- Rating Summary --}}
                        <div class="flex flex-col sm:flex-row gap-6 sm:gap-8 mb-6 sm:mb-8 p-4 sm:p-6 bg-secondary-bg rounded-xl border border-border">
                            <div class="flex flex-col items-center justify-center min-w-[120px]">
                                <div class="text-4xl sm:text-5xl font-heading font-bold text-dark">{{ number_format($averageRating, 1) }}</div>
                                <x-rating-stars :rating="$averageRating" size="md" class="my-2" />
                                <div class="text-xs sm:text-sm text-secondary-text">{{ $totalReviews }} {{ __('site.services.reviews') }}</div>
                            </div>
                            
                            <div class="flex-1 space-y-2 sm:space-y-3">
                                @for($i = 5; $i >= 1; $i--)
                                    <div class="flex items-center gap-2 sm:gap-3">
                                        <span class="text-xs sm:text-sm text-secondary-text w-6">{{ $i }}</span>
                                        <div class="flex-1 h-2 sm:h-2.5 bg-gray-200 rounded-full overflow-hidden">
                                            <div class="h-full bg-warning rounded-full" style="width: {{ $totalReviews > 0 ? ($ratingBreakdown[$i] / $totalReviews * 100) : 0 }}%"></div>
                                        </div>
                                        <span class="text-xs sm:text-sm text-secondary-text w-8 text-right">{{ $ratingBreakdown[$i] }}</span>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    @endif
                    
                    @if($approvedReviews->count() > 0)
                        <div class="space-y-4 sm:space-y-6 mb-6 sm:mb-10">
                            @foreach($approvedReviews as $review)
                                <div class="border-b border-border pb-4 sm:pb-6 last:border-0 last:pb-0" x-data="{ 
                                    helpfulCount: {{ $review->helpful_count }}, 
                                    notHelpfulCount: {{ $review->not_helpful_count }},
                                    hasVoted: false,
                                    async vote(isHelpful) {
                                        if (this.hasVoted) return;
                                        
                                        try {
                                            const response = await fetch(`/reviews/{{ $review->id }}/vote`, {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                                    'Accept': 'application/json'
                                                },
                                                body: JSON.stringify({ is_helpful: isHelpful })
                                            });
                                            
                                            const data = await response.json();
                                            
                                            if (data.success) {
                                                this.helpfulCount = data.helpful_count;
                                                this.notHelpfulCount = data.not_helpful_count;
                                                this.hasVoted = true;
                                            } else {
                                                alert(data.message || 'Unable to vote');
                                            }
                                        } catch (error) {
                                            console.error('Error voting:', error);
                                        }
                                    }
                                }">
                                    <div class="flex items-center justify-between mb-1.5 sm:mb-2">
                                        <div class="font-semibold text-dark text-sm sm:text-base">{{ $review->reviewer_name }}</div>
                                        <div class="flex items-center text-warning">
                                            <x-rating-stars :rating="$review->rating" size="sm" />
                                        </div>
                                    </div>
                                    <p class="text-secondary-text text-xs sm:text-sm">{{ $review->comment }}</p>
                                    <div class="text-[10px] sm:text-xs text-gray-400 mt-1.5 sm:mt-2">{{ $review->created_at->diffForHumans() }}</div>
                                    
                                    {{-- Voting buttons --}}
                                    <div class="flex items-center gap-4 mt-3">
                                        <button type="button" @click="vote(true)" :disabled="hasVoted" 
                                                class="flex items-center gap-1.5 text-xs text-secondary-text hover:text-primary transition disabled:opacity-50 disabled:cursor-not-allowed"
                                                :class="hasVoted ? 'text-primary' : ''">
                                            <svg class="w-4 h-4" :class="hasVoted ? 'fill-current' : 'fill-none'" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                                            </svg>
                                            <span>Helpful ({{ $review->helpful_count }})</span>
                                        </button>
                                        <button type="button" @click="vote(false)" :disabled="hasVoted"
                                                class="flex items-center gap-1.5 text-xs text-secondary-text hover:text-danger transition disabled:opacity-50 disabled:cursor-not-allowed">
                                            <svg class="w-4 h-4" :class="hasVoted ? 'fill-current' : 'fill-none'" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.736 3h4.018a2 2 0 01.485.06l3.76.94m-7 10v5a2 2 0 002 2h.096c.5 0 .905-.405.905-.904 0-.715.211-1.413.608-2.008L17 13V4m-7 10h2m5-10h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5"></path>
                                            </svg>
                                            <span>Not helpful ({{ $review->not_helpful_count }})</span>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-secondary-text text-sm mb-6 sm:mb-10">{{ __('site.services.no_reviews') }}</p>
                    @endif

                    <div class="bg-secondary-bg rounded-lg sm:rounded-xl p-4 sm:p-6 border border-border">
                        <h3 class="font-heading font-semibold text-base sm:text-lg text-dark mb-3 sm:mb-4">{{ __('site.services.write_review') }}</h3>
                        
                        @if(session('success'))
                            <div class="mb-4 sm:mb-6 bg-green-50 text-green-700 p-3 sm:p-4 rounded-lg border border-green-200 text-sm">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="mb-4 sm:mb-6 bg-red-50 text-red-700 p-3 sm:p-4 rounded-lg border border-red-200 text-sm">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('services.reviews.store', $service) }}" method="POST">
                            @csrf
                            <div class="space-y-3 sm:space-y-0 sm:grid sm:grid-cols-2 sm:gap-4 mb-3 sm:mb-4">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-secondary-text mb-1">{{ __('site.services.your_name') }}</label>
                                    <input type="text" name="reviewer_name" value="{{ old('reviewer_name') }}" required class="w-full border-border rounded-lg focus:ring-primary focus:border-primary shadow-sm text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-secondary-text mb-1">{{ __('site.services.rating') }}</label>
                                    <select name="rating" required class="w-full border-border rounded-lg focus:ring-primary focus:border-primary shadow-sm text-dark text-sm">
                                        <option value="5">{{ __('site.services.rating_5') }}</option>
                                        <option value="4">{{ __('site.services.rating_4') }}</option>
                                        <option value="3">{{ __('site.services.rating_3') }}</option>
                                        <option value="2">{{ __('site.services.rating_2') }}</option>
                                        <option value="1">{{ __('site.services.rating_1') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 sm:mb-4">
                                <label class="block text-xs sm:text-sm font-medium text-secondary-text mb-1">{{ __('site.services.comment') }}</label>
                                <textarea name="comment" rows="3" required class="w-full border-border rounded-lg focus:ring-primary focus:border-primary shadow-sm text-sm">{{ old('comment') }}</textarea>
                            </div>
                            <button type="submit" class="btn-primary w-full sm:w-auto">{{ __('site.services.submit_review') }}</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Action Card (desktop only) -->
            <div class="hidden lg:block w-full lg:w-1/3 xl:w-4/12">
                <div class="bg-white rounded-2xl shadow-card border border-border p-6 sm:p-8 sticky top-28">
                    
                    @if($service->price_type === 'fixed')
                        <div class="mb-6">
                            <span class="text-sm font-medium text-secondary-text uppercase tracking-wider block mb-1">{{ __('site.common.price') }}</span>
                            <div class="text-4xl font-heading font-bold text-dark">${{ number_format($service->price, 2) }}</div>
                        </div>
                    @else
                        <div class="mb-6">
                            <span class="text-sm font-medium text-secondary-text uppercase tracking-wider block mb-1">{{ __('site.common.price') }}</span>
                            <div class="text-3xl font-heading font-bold text-dark">{{ __('site.services.contact_for_price') }}</div>
                        </div>
                    @endif

                    <div class="flex items-center text-secondary-text mb-6 bg-secondary-bg p-3 rounded-lg border border-border/50">
                        <svg class="w-5 h-5 mr-3 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-medium">{{ __('site.common.delivery') }}: {{ $service->delivery_time }}</span>
                    </div>

                    @if($service->isPayToDownload())
                        <div class="mb-6 rounded-xl border border-primary/20 bg-primary/5 p-4">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </div>
                                <div>
                                    <p class="font-heading font-semibold text-dark text-sm">{{ __('site.services.pay_unlock_short') }}</p>
                                    <p class="text-xs text-secondary-text mt-1 leading-relaxed">{{ __('site.services.pay_unlock_full') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-4 mb-8">
                        <h4 class="font-semibold text-dark border-b border-border pb-2">{{ __('site.services.guarantees') }}</h4>
                        <ul class="space-y-3 text-sm text-secondary-text">
                            <li class="flex items-start">
                                <svg class="w-5 h-5 mr-2 text-success flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                {{ __('site.services.vetted_verified') }}
                            </li>
                            @if($service->isPayToDownload())
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-success flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    {{ __('site.services.instant_delivery') }}
                                </li>
                            @else
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-success flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    {{ __('site.services.direct_otc') }}
                                </li>
                            @endif
                            <li class="flex items-start">
                                <svg class="w-5 h-5 mr-2 text-success flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                {{ __('site.services.priority_support') }}
                            </li>
                        </ul>
                    </div>

                    <div class="space-y-3">
                        @if($service->seller_id)
                            @auth
                                @if((int) $service->seller_id !== (int) auth()->id())
                                    <form method="POST" action="{{ route('services.messages.start', $service) }}">@csrf<button class="w-full rounded-lg border border-primary px-4 py-3 text-sm font-semibold text-primary hover:bg-primary/5">{{ __('site.services.message_seller') }}</button></form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="block w-full rounded-lg border border-primary px-4 py-3 text-center text-sm font-semibold text-primary hover:bg-primary/5">{{ __('site.services.sign_in_message_seller') }}</a>
                            @endauth
                        @endif
                        @if($service->price_type === 'fixed' && $service->price > 0 && \App\Support\UsdtNetworks::paymentsEnabled())
                            <x-purchase-actions :service="$service" />
                        @endif
                        <x-contact-channels class="grid grid-cols-1 gap-3" />
                        <p class="text-center text-xs text-gray-400 mt-4">{{ __('site.services.secured_by') }}</p>
                    </div>
                </div>
            </div>

        </div>

        @if($relatedServices->isNotEmpty())
            <section class="mt-10 sm:mt-16" data-reveal>
                <div class="flex items-end justify-between gap-4 mb-5 sm:mb-8">
                    <div>
                        <h2 class="text-xl sm:text-3xl font-heading font-bold text-dark">{{ __('site.services.related', ['category' => $service->category?->name ?? __('site.nav.services')]) }}</h2>
                        <p class="text-sm text-secondary-text mt-1">{{ __('site.services.related_desc') }}</p>
                    </div>
                    @if($service->category)
                        <a href="{{ route('categories.show', $service->category->slug) }}" class="hidden sm:inline text-sm font-medium text-primary hover:underline">{{ __('site.services.view_category') }}</a>
                    @endif
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6" data-reveal-stagger>
                    @foreach($relatedServices as $related)
                        <x-service-listing-card :service="$related" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>
@endsection
