@extends('layouts.public')

@section('title', $category->meta_title ?: ($category->name . ' Services'))
@section('meta_description', $category->meta_description ?: Str::limit(strip_tags($category->description ?? ''), 160) ?: 'Browse ' . $category->name . ' services on Zheng Marketplace.')
@section('robots', $services->total() > 0 ? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' : 'noindex, follow')

@push('structured_data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'CollectionPage',
            'name' => $category->name . ' Services',
            'description' => $category->meta_description ?: $category->description,
            'url' => route('categories.show', $category->slug),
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
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Categories', 'item' => route('categories.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $category->name, 'item' => route('categories.show', $category->slug)],
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<div class="bg-white border-b border-border py-8 sm:py-12">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
        @if($categoryImageUrl = \App\Support\StoredUpload::publicUrl($category->image))
            <img src="{{ $categoryImageUrl }}" alt="{{ $category->name }}" class="w-16 h-16 mr-6 object-contain hidden sm:block">
        @else
            <div class="w-16 h-16 bg-primary/10 text-primary rounded-xl flex items-center justify-center mr-6 hidden sm:flex">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            </div>
        @endif
        
        <div>
            <!-- Breadcrumbs (scrollable on mobile) -->
            <nav class="mb-2 overflow-x-auto hide-scrollbar">
                <ol class="flex items-center text-xs sm:text-sm text-secondary-text whitespace-nowrap">
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition">{{ __('site.nav.home') }}</a></li>
                    <li><span class="mx-1.5 sm:mx-2">/</span></li>
                    <li><a href="{{ route('categories.index') }}" class="hover:text-primary transition">{{ __('site.nav.categories') }}</a></li>
                    <li><span class="mx-1.5 sm:mx-2">/</span></li>
                    <li class="text-primary-text font-medium truncate max-w-[160px] sm:max-w-xs">{{ $category->name }}</li>
                </ol>
            </nav>
            
            <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-2">
                {{ str_ends_with(strtolower($category->name), 'services') ? $category->name : $category->name . ' ' . __('site.categories.services_suffix') }}
            </h1>
            @if($category->description)
                <p class="text-sm sm:text-base text-secondary-text max-w-2xl">{{ $category->description }}</p>
            @endif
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
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <h3 class="text-lg font-medium text-primary-text mb-1">{{ __('site.categories.empty_category') }}</h3>
                    <p class="text-secondary-text">{{ __('site.categories.check_back') }}</p>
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
