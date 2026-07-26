@extends('layouts.public')

@section('title', __('site.services.title'))
@section('meta_description', __('site.services.page_desc'))
@section('robots', request()->hasAny(['q', 'category', 'country', 'page']) ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')

@section('content')
<div class="bg-white border-b border-border py-6 sm:py-8 lg:py-12 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1621416894569-0f39ed31d247?q=80&w=2000&auto=format&fit=crop" class="w-full h-full object-cover opacity-10" alt="Background">
        <div class="absolute inset-0 bg-gradient-to-r from-white via-white/80 to-transparent"></div>
    </div>
    <div class="relative z-10 max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-2 sm:mb-4">{{ __('site.services.page_title') }}</h1>
        <p class="text-xs sm:text-base text-secondary-text max-w-2xl hidden sm:block">{{ __('site.services.page_desc') }}</p>
    </div>
</div>

<div class="py-6 sm:py-10 bg-secondary-bg flex-grow" x-data="{ filterOpen: false }">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 sm:gap-8">
            
            <div class="lg:hidden">
                <button @click="filterOpen = true" class="w-full flex items-center justify-center gap-2 bg-white border border-border rounded-xl px-3 py-2.5 text-xs sm:text-sm font-medium text-dark shadow-sm active:bg-gray-50 transition">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    {{ __('site.services.filter') }}
                    @if(request()->hasAny(['q', 'category', 'country']))
                        <span class="bg-primary text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">
                            {{ collect(['q', 'category', 'country'])->filter(fn($k) => request($k))->count() }}
                        </span>
                    @endif
                </button>
            </div>

            <div x-show="filterOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/40 z-[60] lg:hidden" @click="filterOpen = false" style="display: none;"></div>

            <div x-show="filterOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full" class="fixed inset-x-0 bottom-0 z-[70] lg:hidden" style="display: none;">
                <div class="bg-white rounded-t-2xl shadow-2xl max-h-[85vh] flex flex-col">
                    <div class="flex justify-center pt-3 pb-1">
                        <div class="w-10 h-1 rounded-full bg-gray-300"></div>
                    </div>
                    <div class="flex items-center justify-between px-5 py-3 border-b border-border">
                        <h3 class="text-lg font-heading font-semibold text-dark">{{ __('site.services.filter') }}</h3>
                        <button @click="filterOpen = false" class="p-2 -mr-2 text-secondary-text hover:text-dark transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <div class="overflow-y-auto flex-1 px-5 py-5">
                        <form action="{{ route('services.index') }}" method="GET" class="space-y-5" id="mobileFilterForm">
                            <div>
                                <label class="block text-sm font-medium text-secondary-text mb-2">{{ __('site.filters.search_keyword') }}</label>
                                <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('site.filters.search_placeholder_services') }}" class="form-input text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-secondary-text mb-2">{{ __('site.filters.category') }}</label>
                                <select name="category" class="form-select text-sm">
                                    <option value="">{{ __('site.filters.all_categories') }}</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-secondary-text mb-2">{{ __('site.filters.country_origin') }}</label>
                                <select name="country" class="form-select text-sm">
                                    <option value="">{{ __('site.filters.all_countries') }}</option>
                                    @foreach($countries as $c)
                                        <option value="{{ $c->iso_code }}" {{ request('country') == $c->iso_code ? 'selected' : '' }}>{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="px-5 py-4 border-t border-border flex gap-3 pb-safe">
                        @if(request()->hasAny(['q', 'category', 'country']))
                            <a href="{{ route('services.index') }}" class="flex-1 flex items-center justify-center border border-border rounded-xl py-3 text-sm font-medium text-secondary-text hover:bg-gray-50 transition">{{ __('site.filters.clear_all') }}</a>
                        @endif
                        <button type="submit" form="mobileFilterForm" class="flex-1 bg-primary text-white rounded-xl py-3 text-sm font-medium hover:bg-primary-hover transition shadow-sm">{{ __('site.filters.apply_filters') }}</button>
                    </div>
                </div>
            </div>

            <aside class="hidden lg:block w-full lg:w-1/4 xl:w-1/5 flex-shrink-0 lg:sticky lg:top-24 lg:self-start lg:z-10">
                <div class="bg-white rounded-xl shadow-sm border border-border p-6">
                    <h3 class="text-lg font-heading font-semibold text-dark flex items-center mb-6">
                        <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        {{ __('site.services.filter') }}
                    </h3>
                    
                    <form action="{{ route('services.index') }}" method="GET" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-secondary-text mb-2">{{ __('site.filters.search_keyword') }}</label>
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('site.filters.search_placeholder_services') }}" class="form-input text-sm" @input.debounce.500="$el.form.requestSubmit()">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-secondary-text mb-2">{{ __('site.filters.category') }}</label>
                            <select name="category" class="form-select text-sm" @change="$el.form.requestSubmit()">
                                <option value="">{{ __('site.filters.all_categories') }}</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-secondary-text mb-2">{{ __('site.filters.country_origin') }}</label>
                            <select name="country" class="form-select text-sm" @change="$el.form.requestSubmit()">
                                <option value="">{{ __('site.filters.all_countries') }}</option>
                                @foreach($countries as $c)
                                    <option value="{{ $c->iso_code }}" {{ request('country') == $c->iso_code ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="pt-4 border-t border-border">
                            @if(request()->hasAny(['q', 'category', 'country']))
                                <a href="{{ route('services.index') }}" class="block text-center text-sm text-secondary-text hover:text-primary transition">{{ __('site.filters.clear_all_filters') }}</a>
                            @endif
                        </div>
                    </form>
                </div>
            </aside>

            <div class="w-full lg:w-3/4 xl:w-4/5">
                <div class="flex justify-between items-center mb-4 sm:mb-6">
                    <p class="text-xs sm:text-sm text-secondary-text">{!! __('site.services.showing', ['count' => '<span class="font-medium text-dark">'.$services->total().'</span>']) !!}</p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-6" data-reveal-stagger>
                    @forelse($services as $service)
                        <x-service-listing-card :service="$service" />
                    @empty
                        <div class="col-span-full py-16 text-center bg-white rounded-xl border border-border shadow-sm">
                            <div class="w-16 h-16 bg-secondary-bg border border-border rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <h3 class="text-lg font-medium text-primary-text mb-1">{{ __('site.services.empty_title') }}</h3>
                            <p class="text-secondary-text mb-6">{{ __('site.filters.adjust_filters') }}</p>
                            <a href="{{ route('services.index') }}" class="btn-primary inline-flex">{{ __('site.filters.clear_all_filters') }}</a>
                        </div>
                    @endforelse
                </div>

                @if($services->hasPages())
                    <div class="mt-8 sm:mt-12">
                        {{ $services->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
