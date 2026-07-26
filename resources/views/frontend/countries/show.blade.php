@extends('layouts.public')

@section('title', 'Services in ' . $country->name)
@section('meta_description', 'Browse verified crypto accounts, KYC verification, exchange accounts, digital banking and online business services available in ' . $country->name . '.')
@section('robots', $services->total() > 0 ? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' : 'noindex, follow')

@push('structured_data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'CollectionPage',
            'name' => 'Crypto, KYC & Digital Services in ' . $country->name,
            'description' => 'Verified crypto, KYC, exchange account and digital business services available in ' . $country->name . '.',
            'url' => route('countries.show', strtolower($country->iso_code)),
            'mainEntity' => [
                '@type' => 'ItemList',
                'numberOfItems' => $services->total(),
                'itemListElement' => $services->getCollection()->values()->map(fn ($service, $index) => [
                    '@type' => 'ListItem',
                    'position' => ($services->firstItem() ?? 1) + $index,
                    'url' => route('services.show', $service->slug),
                    'name' => $service->title,
                ])->all(),
            ],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Countries', 'item' => route('countries.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $country->name, 'item' => route('countries.show', strtolower($country->iso_code))],
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<div class="bg-white border-b border-border py-8 sm:py-12">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
        @if($country->flag)
            <img src="{{ $country->flag_url }}" alt="{{ $country->name }}" class="w-16 h-16 mr-6 object-cover rounded shadow-sm border border-border hidden sm:block">
        @else
            <div class="w-16 h-16 bg-gray-100 border border-border text-secondary-text rounded flex items-center justify-center mr-6 hidden sm:flex">
                {{ $country->iso_code }}
            </div>
        @endif
        
        <div>
            <!-- Breadcrumbs (scrollable on mobile) -->
            <nav class="mb-2 overflow-x-auto hide-scrollbar">
                <ol class="flex items-center text-xs sm:text-sm text-secondary-text whitespace-nowrap">
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition">{{ __('site.nav.home') }}</a></li>
                    <li><span class="mx-1.5 sm:mx-2">/</span></li>
                    <li><a href="{{ route('countries.index') }}" class="hover:text-primary transition">{{ __('site.nav.countries') }}</a></li>
                    <li><span class="mx-1.5 sm:mx-2">/</span></li>
                    <li class="text-primary-text font-medium truncate max-w-[160px] sm:max-w-xs">{{ $country->name }}</li>
                </ol>
            </nav>
            
            <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-2">{{ __('site.countries.page_title', ['country' => $country->name]) }}</h1>
            <p class="text-sm sm:text-base text-secondary-text max-w-2xl">{{ __('site.countries.page_desc_country', ['country' => $country->name]) }}</p>
        </div>
    </div>
</div>

<div class="py-8 sm:py-12 bg-secondary-bg flex-grow">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-6" data-reveal-stagger>
            @forelse($services as $service)
                <x-service-listing-card :service="$service" media-rounded="rounded-none" />
            @empty
                <div class="col-span-full py-16 text-center">
                    <div class="w-16 h-16 bg-white border border-border rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-medium text-primary-text mb-1">{{ __('site.countries.empty_country') }}</h3>
                    <p class="text-secondary-text">{{ __('site.countries.check_back') }}</p>
                </div>
            @endforelse
        </div>

        @if($services->hasPages())
            <div class="mt-12">
                {{ $services->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
