@extends('layouts.public')

@section('title', 'Verified Crypto Accounts, KYC & Digital Services')
@section('meta_description', \App\Models\Setting::get('seo_description', 'Browse verified crypto accounts, KYC verification, exchange accounts, digital banking and global business services by category and country.'))

@push('structured_data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => \App\Models\Setting::get('site_name', 'Zheng Marketplace'),
    'url' => url('/'),
    'description' => \App\Models\Setting::get('seo_description'),
    'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => route('services.index') . '?q={search_term_string}',
        'query-input' => 'required name=search_term_string',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
        [
            '@type' => 'Question',
            'name' => 'What services are available on Zheng Marketplace?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Zheng Marketplace lists crypto verification, exchange account, KYC, digital banking, merchant account, and related digital business services.',
            ],
        ],
        [
            '@type' => 'Question',
            'name' => 'Can I browse services by country or category?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Yes. Services can be explored through dedicated category and country pages, or found with marketplace search and filters.',
            ],
        ],
        [
            '@type' => 'Question',
            'name' => 'How do I request a service?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Open a service listing to review its details, delivery time, and price, then use the available order or contact option.',
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')

<!-- Hero Section — dark gradient + warm orange glow (MJS style) -->
<section class="relative overflow-hidden pt-8 pb-10 sm:pt-16 sm:pb-20 lg:pt-24 lg:pb-32 text-white bg-dark"
    x-data="{ 
        currentSlide: 0, 
        slides: @js($heroSlides),
        slideTimer: null,
        slidesPaused: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
        init() {
            if (this.slides.length < 2 || this.slidesPaused) return;
            this.startSlides();
        },
        startSlides() {
            this.stopSlides();
            this.slideTimer = setInterval(() => this.nextSlide(), 7000);
        },
        stopSlides() {
            if (this.slideTimer) clearInterval(this.slideTimer);
            this.slideTimer = null;
        },
        nextSlide() {
            if (this.slides.length > 1) this.currentSlide = (this.currentSlide + 1) % this.slides.length;
        },
        goToSlide(index) {
            this.currentSlide = index;
            if (!this.slidesPaused) this.startSlides();
        },
        toggleSlides() {
            this.slidesPaused = !this.slidesPaused;
            this.slidesPaused ? this.stopSlides() : this.startSlides();
        },
        destroy() { this.stopSlides(); }
    }">
    
    <template x-for="(slide, index) in slides" :key="index">
        <div class="absolute inset-0 z-0 transition-opacity duration-1000 ease-in-out"
             :class="currentSlide === index ? 'opacity-100' : 'opacity-0'">
            <template x-if="slide.image">
                <img :src="slide.image" class="w-full h-full object-cover opacity-30" alt="">
            </template>
            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-[#111116]"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#111116] via-transparent to-[#111116]"></div>
        </div>
    </template>

    <div class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-72 h-72 rounded-full bg-primary blur-[120px] opacity-20 z-0"></div>
    
    <div class="relative z-10 max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col justify-center">
        <h1 class="text-2xl sm:text-4xl lg:text-6xl font-heading font-extrabold tracking-tight mb-4 sm:mb-6">
            <span x-text="slides[currentSlide].title">Global Crypto Services &amp;</span>
            <template x-if="slides[currentSlide].highlightedText">
                <span class="block text-primary" x-text="slides[currentSlide].highlightedText">Verification Marketplace</span>
            </template>
        </h1>
        <p class="text-sm sm:text-lg lg:text-xl text-gray-300 mb-6 sm:mb-10 max-w-2xl mx-auto leading-relaxed" x-text="slides[currentSlide].description">
            Discover verified crypto accounts, KYC services, exchange verification, digital banking, and global business solutions.
        </p>
        
        <!-- Search Bar -->
        <form action="{{ route('services.index') }}" method="GET" class="max-w-3xl mx-auto bg-white rounded-full p-2 shadow-card border border-border flex items-center relative" x-data="{ 
            query: '', 
            suggestions: [], 
            open: false,
            loading: false,
            suggestionError: false,
            activeIndex: -1,
            searchTimer: null,
            requestNumber: 0,
            async search() {
                clearTimeout(this.searchTimer);
                const requestNumber = ++this.requestNumber;
                const query = this.query.trim();
                this.activeIndex = -1;
                if (query.length < 2) {
                    this.suggestions = [];
                    this.open = false;
                    this.loading = false;
                    return;
                }
                this.loading = true;
                this.suggestionError = false;
                this.open = true;
                this.searchTimer = setTimeout(async () => {
                    try {
                        const response = await fetch(`${@js(route('search.suggestions'))}?q=${encodeURIComponent(query)}`, {
                            headers: { 'Accept': 'application/json' }
                        });
                        if (!response.ok) throw new Error('Suggestions unavailable');
                        const data = await response.json();
                        if (requestNumber !== this.requestNumber) return;
                        this.suggestions = data.suggestions || [];
                    } catch (error) {
                        if (requestNumber === this.requestNumber) {
                            this.suggestions = [];
                            this.suggestionError = true;
                        }
                    } finally {
                        if (requestNumber === this.requestNumber) this.loading = false;
                    }
                }, 180);
            },
            selectSuggestion(suggestion) {
                this.query = suggestion;
                this.open = false;
                this.$refs.searchInput.form.requestSubmit();
            },
            moveSuggestion(direction) {
                if (!this.open || !this.suggestions.length) return;
                this.activeIndex = (this.activeIndex + direction + this.suggestions.length) % this.suggestions.length;
            },
            submitSearch(event) {
                if (this.open && this.activeIndex >= 0) {
                    event.preventDefault();
                    this.selectSuggestion(this.suggestions[this.activeIndex]);
                }
            }
        }" @click.outside="open = false">
            <div class="flex-grow flex items-center pl-4 sm:pl-6">
                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input x-ref="searchInput" type="search" name="q" x-model="query" @input="search()" @focus="open = suggestions.length > 0" @keydown.arrow-down.prevent="moveSuggestion(1)" @keydown.arrow-up.prevent="moveSuggestion(-1)" @keydown.enter="submitSearch($event)" @keydown.escape="open = false" role="combobox" aria-autocomplete="list" aria-controls="home-search-suggestions" :aria-expanded="open.toString()" :aria-activedescendant="activeIndex >= 0 ? `home-search-option-${activeIndex}` : null" placeholder="{{ __('site.home.search_placeholder') }}" class="w-full border-none focus:ring-0 text-primary-text bg-transparent ml-2 text-sm sm:text-base" autocomplete="off">
            </div>
            <button type="submit" class="btn-primary">
                {{ __('site.home.search') }}
            </button>
            
            {{-- Search Suggestions Dropdown --}}
            <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                 id="home-search-suggestions" role="listbox" aria-label="{{ __('site.home.search_suggestions') }}" class="absolute top-full left-0 right-0 mt-2 bg-white rounded-xl shadow-lg border border-border overflow-hidden z-50" style="display: none;">
                <template x-if="loading">
                    <div class="px-4 py-3 text-sm text-secondary-text flex items-center gap-2" role="status" aria-live="polite">
                        <svg class="animate-spin h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        {{ __('site.home.search_loading') }}
                    </div>
                </template>
                <template x-if="!loading">
                    <div>
                        <template x-if="suggestions.length > 0">
                            <div class="py-1">
                                <template x-for="suggestion in suggestions" :key="suggestion">
                                    <button type="button" role="option" :id="`home-search-option-${suggestions.indexOf(suggestion)}`" :aria-selected="activeIndex === suggestions.indexOf(suggestion)" @mouseenter="activeIndex = suggestions.indexOf(suggestion)" @click="selectSuggestion(suggestion)" :class="activeIndex === suggestions.indexOf(suggestion) ? 'bg-secondary-bg' : ''" class="w-full text-left px-4 py-2.5 text-sm hover:bg-secondary-bg transition text-primary-text" x-text="suggestion"></button>
                                </template>
                            </div>
                        </template>
                        <template x-if="suggestions.length === 0 && query.length >= 2 && !suggestionError">
                            <div class="px-4 py-3 text-sm text-secondary-text" role="status" aria-live="polite">
                                {{ __('site.home.search_empty') }}
                            </div>
                        </template>
                        <template x-if="suggestionError">
                            <div class="px-4 py-3 text-sm text-secondary-text" role="status" aria-live="polite">
                                {{ __('site.home.search_unavailable') }}
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </form>
        
        <div class="mt-4 sm:mt-8 flex flex-wrap justify-center gap-3 text-xs sm:text-sm text-gray-400">
            <span>{{ __('site.home.popular') }}</span>
            <a href="{{ route('services.index', ['q' => 'Binance']) }}" class="hover:text-primary transition underline decoration-white/20 underline-offset-4">Binance</a>
            <a href="{{ route('services.index', ['q' => 'Bank']) }}" class="hover:text-primary transition underline decoration-white/20 underline-offset-4">UK Bank</a>
            <a href="{{ route('services.index', ['q' => 'Card']) }}" class="hover:text-primary transition underline decoration-white/20 underline-offset-4">Crypto Cards</a>
        </div>

        <div x-show="slides.length > 1" class="mt-6 flex items-center justify-center gap-3" role="group" aria-label="{{ __('site.home.slide_controls') }}">
            <button type="button" @click="toggleSlides()" class="rounded-full border border-white/30 px-3 py-2 text-xs font-medium text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white" :aria-label="slidesPaused ? @js(__('site.home.play_slides')) : @js(__('site.home.pause_slides'))" x-text="slidesPaused ? @js(__('site.home.play_slides')) : @js(__('site.home.pause_slides'))"></button>
            <div class="flex items-center gap-2" role="group" aria-label="{{ __('site.home.choose_slide') }}">
                <template x-for="(slide, index) in slides" :key="`indicator-${index}`">
                    <button type="button" @click="goToSlide(index)" class="h-2.5 w-2.5 rounded-full border border-white/80 transition focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-dark" :class="currentSlide === index ? 'bg-primary border-primary' : 'bg-white/40'" :aria-label="@js(__('site.home.go_to_slide')) + ' ' + (index + 1)" :aria-current="currentSlide === index ? 'true' : null"></button>
                </template>
            </div>
        </div>
    </div>
</section>

<!-- Featured Categories -->
<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-10" data-reveal>
            <div>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-dark">{{ __('site.home.browse_categories') }}</h2>
                <p class="text-secondary-text mt-2">{{ __('site.home.find_what_you_need') }}</p>
            </div>
            <a href="{{ route('categories.index') }}" class="hidden sm:flex text-primary font-medium hover:text-primary-hover items-center">
                {{ __('site.home.view_all') }} <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="flex overflow-x-auto snap-x snap-mandatory hide-scrollbar gap-4 sm:gap-6 pb-4 md:grid md:grid-cols-3 lg:grid-cols-6 md:overflow-visible md:pb-0" data-reveal-stagger>
            @foreach($featuredCategories as $category)
                <a href="{{ route('categories.show', $category->slug) }}" class="group block bg-secondary-bg border border-border rounded-2xl p-6 text-center hover:shadow-md hover:border-primary/30 transition duration-300 flex-shrink-0 snap-center w-40 md:w-auto">
                    @if($categoryImageUrl = \App\Support\StoredUpload::publicUrl($category->image))
                        <img src="{{ $categoryImageUrl }}" alt="{{ $category->name }}" class="w-12 h-12 mx-auto mb-4 object-contain group-hover:scale-110 transition duration-300">
                    @else
                        @php
                            $defaultIcons = [
                                'https://cdn-icons-png.flaticon.com/512/3501/3501061.png',
                                'https://cdn-icons-png.flaticon.com/512/2152/2152539.png',
                                'https://cdn-icons-png.flaticon.com/512/3260/3260867.png',
                                'https://cdn-icons-png.flaticon.com/512/5815/5815611.png',
                                'https://cdn-icons-png.flaticon.com/512/8172/8172776.png',
                                'https://cdn-icons-png.flaticon.com/512/2933/2933116.png'
                            ];
                            $randomIcon = $defaultIcons[$loop->index % count($defaultIcons)];
                        @endphp
                        <div class="w-12 h-12 mx-auto mb-4 bg-primary/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition duration-300">
                            <img src="{{ $randomIcon }}" alt="Icon" class="w-8 h-8 opacity-80">
                        </div>
                    @endif
                    <h3 class="font-medium text-primary-text">{{ $category->name }}</h3>
                </a>
            @endforeach
        </div>
        <a href="{{ route('categories.index') }}" class="mt-4 flex md:hidden text-primary font-medium justify-center items-center">
            {{ __('site.home.view_all_categories') }} <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </a>
    </div>
</section>

<!-- Popular Countries -->
<section class="py-12 sm:py-16 bg-secondary-bg border-t border-border">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-8" data-reveal>
            <div>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-dark">{{ __('site.home.browse_by_country') }}</h2>
                <p class="text-secondary-text mt-2">{{ __('site.home.country_subtitle') }}</p>
            </div>
            <a href="{{ route('countries.index') }}" class="hidden sm:flex text-primary font-medium hover:text-primary-hover items-center">
                {{ __('site.home.view_all') }} <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4" data-reveal-stagger>
            @foreach($popularCountries as $country)
                <a href="{{ route('countries.show', strtolower($country->iso_code)) }}" class="group flex items-center gap-3 bg-white border border-border rounded-xl p-3 sm:p-4 hover:shadow-md hover:border-primary/30 transition">
                    <img
                        src="https://flagcdn.com/w80/{{ strtolower($country->iso_code) }}.png"
                        alt="{{ $country->name }} flag"
                        class="w-9 h-6 object-cover rounded border border-border flex-shrink-0"
                        loading="lazy"
                    >
                    <span class="font-medium text-sm text-primary-text group-hover:text-primary transition truncate">{{ $country->name }}</span>
                </a>
            @endforeach
        </div>

        <a href="{{ route('countries.index') }}" class="mt-5 flex sm:hidden text-primary font-medium justify-center items-center">
            {{ __('site.home.view_all_countries') }} <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </a>
    </div>
</section>

<!-- Featured Services -->
<section class="py-16 sm:py-20 bg-secondary-bg border-t border-border">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-10" data-reveal>
            <div>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-dark">{{ __('site.home.premium_services') }}</h2>
                <p class="text-secondary-text mt-2">{{ __('site.home.premium_subtitle') }}</p>
            </div>
            <a href="{{ route('services.index') }}" class="hidden sm:flex text-primary font-medium hover:text-primary-hover items-center">
                View All <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-8" data-reveal-stagger>
            @foreach($featuredServices as $service)
                <x-service-listing-card :service="$service" />
            @endforeach
        </div>
    </div>
</section>

<!-- Active Buy Requests -->
<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-10" data-reveal>
            <div>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-dark">{{ __('site.home.we_are_buying') }}</h2>
                <p class="text-secondary-text mt-2">{{ __('site.home.buying_subtitle') }}</p>
            </div>
            <a href="{{ route('buy-requests.index') }}" class="hidden sm:flex text-primary font-medium hover:text-primary-hover items-center">
                View All <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6" data-reveal-stagger>
            @foreach($featuredBuyRequests as $request)
                <a href="{{ route('buy-requests.show', $request->id) }}" class="product-card flex flex-col h-full group hover:border-primary/40 transition duration-300">
                    <x-buy-request-card-media :buy-request="$request">
                        <div class="absolute top-2 left-2 sm:top-3 sm:left-3 bg-primary/95 text-white text-[9px] sm:text-xs font-bold px-1.5 sm:px-2.5 py-0.5 sm:py-1 rounded sm:rounded-lg uppercase tracking-wide shadow-brand">
                            {{ __('site.home.buying') }}
                        </div>
                        @if($request->budget)
                            <div class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-white/95 text-primary-text font-semibold px-1.5 sm:px-2.5 py-0.5 sm:py-1 rounded sm:rounded-lg text-[10px] sm:text-xs shadow-sm max-w-[55%] truncate">
                                {{ $request->budget }}
                            </div>
                        @endif
                    </x-buy-request-card-media>
                    <div class="p-3 sm:p-5 flex flex-col flex-grow">
                        <div class="flex items-center text-[10px] sm:text-xs text-secondary-text mb-1.5 sm:mb-2 space-x-1 sm:space-x-2 truncate">
                            @if($request->country)
                                <span class="flex items-center whitespace-nowrap"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> {{ $request->country->name }}</span>
                                <span class="text-gray-300 hidden sm:inline">•</span>
                            @endif
                            <span class="truncate">{{ $request->category->name ?? __('site.home.general') }}</span>
                        </div>
                        <h3 class="font-heading font-semibold text-sm sm:text-lg text-primary-text mb-3 sm:mb-4 line-clamp-2 group-hover:text-primary transition flex-grow">{{ $request->title }}</h3>
                        <span class="btn-primary block w-full text-center rounded-lg sm:rounded-xl py-1.5 sm:py-2.5 text-[11px] sm:text-sm font-medium mt-auto">
                            {{ __('site.home.submit_offer') }}
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Search-focused marketplace guide -->
<section class="py-12 sm:py-20 bg-secondary-bg border-t border-border">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16">
            <div data-reveal>
                <p class="text-sm font-semibold text-primary uppercase tracking-wider mb-3">{{ __('site.home.marketplace_tagline') }}</p>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-5">{{ __('site.home.marketplace_heading') }}</h2>
                <div class="space-y-4 text-secondary-text leading-relaxed">
                    <p>
                        Zheng Marketplace brings together listings for crypto account verification, KYC services,
                        exchange accounts, merchant solutions, digital banking, and other online business needs.
                        Compare clear service details, pricing, countries, and expected delivery times before making a request.
                    </p>
                    <p>
                        Start with our <a href="{{ route('categories.index') }}" class="text-primary hover:underline font-medium">service categories</a>,
                        explore availability by <a href="{{ route('countries.index') }}" class="text-primary hover:underline font-medium">country</a>,
                        or browse all <a href="{{ route('services.index') }}" class="text-primary hover:underline font-medium">verified digital services</a>.
                        Each dedicated listing provides the information needed to choose the right option.
                    </p>
                </div>
            </div>

            <div data-reveal>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-5">{{ __('site.home.faq') }}</h2>
                <div class="space-y-3">
                    <details class="group bg-white border border-border rounded-xl p-4">
                        <summary class="font-semibold text-primary-text cursor-pointer list-none flex items-center justify-between">
                            {{ __('site.home.faq_services_q') }}
                            <span class="text-primary text-xl group-open:rotate-45 transition">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-secondary-text leading-relaxed">{{ __('site.home.faq_services_a') }}</p>
                    </details>
                    <details class="group bg-white border border-border rounded-xl p-4">
                        <summary class="font-semibold text-primary-text cursor-pointer list-none flex items-center justify-between">
                            {{ __('site.home.faq_browse_q') }}
                            <span class="text-primary text-xl group-open:rotate-45 transition">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-secondary-text leading-relaxed">{{ __('site.home.faq_browse_a') }}</p>
                    </details>
                    <details class="group bg-white border border-border rounded-xl p-4">
                        <summary class="font-semibold text-primary-text cursor-pointer list-none flex items-center justify-between">
                            {{ __('site.home.faq_request_q') }}
                            <span class="text-primary text-xl group-open:rotate-45 transition">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-secondary-text leading-relaxed">{{ __('site.home.faq_request_a') }}</p>
                    </details>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-8 sm:py-16 lg:py-20 bg-dark text-white">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-xl sm:text-2xl lg:text-3xl font-heading font-bold mb-6 sm:mb-10 lg:mb-12" data-reveal>{{ __('site.home.why_us') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 md:gap-8" data-reveal-stagger>
            <div class="px-2 py-3 sm:p-6">
                <div class="w-11 h-11 sm:w-16 sm:h-16 bg-white/10 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-3 sm:mb-6">
                    <svg class="w-5 h-5 sm:w-8 sm:h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h3 class="text-base sm:text-xl font-semibold mb-1.5 sm:mb-3">{{ __('site.home.trusted_secure') }}</h3>
                <p class="text-sm sm:text-base text-gray-400 leading-snug">{{ __('site.home.trusted_secure_desc') }}</p>
            </div>
            <div class="px-2 py-3 sm:p-6">
                <div class="w-11 h-11 sm:w-16 sm:h-16 bg-white/10 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-3 sm:mb-6">
                    <svg class="w-5 h-5 sm:w-8 sm:h-8 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h3 class="text-base sm:text-xl font-semibold mb-1.5 sm:mb-3">{{ __('site.home.fast_delivery') }}</h3>
                <p class="text-sm sm:text-base text-gray-400 leading-snug">{{ __('site.home.fast_delivery_desc') }}</p>
            </div>
            <div class="px-2 py-3 sm:p-6">
                <div class="w-11 h-11 sm:w-16 sm:h-16 bg-white/10 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-3 sm:mb-6">
                    <svg class="w-5 h-5 sm:w-8 sm:h-8 text-warning" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                </div>
                <h3 class="text-base sm:text-xl font-semibold mb-1.5 sm:mb-3">{{ __('site.home.direct_communication') }}</h3>
                <p class="text-sm sm:text-base text-gray-400 leading-snug">{{ __('site.home.direct_communication_desc') }}</p>
            </div>
        </div>
    </div>
</section>

@endsection
