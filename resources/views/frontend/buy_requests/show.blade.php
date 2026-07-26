@extends('layouts.public')

@section('title', $buyRequest->title)
@section('meta_description', Str::limit(strip_tags($buyRequest->description), 160))

@section('content')
<div class="bg-secondary-bg py-5 sm:py-10 border-b border-border">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumbs -->
        <nav class="mb-3 sm:mb-5 -mx-4 px-4 sm:mx-0 sm:px-0 overflow-x-auto hide-scrollbar">
            <ol class="flex items-center text-xs sm:text-sm text-secondary-text whitespace-nowrap">
                <li><a href="{{ route('home') }}" class="hover:text-primary transition">{{ __('site.nav.home') }}</a></li>
                <li><span class="mx-1.5 sm:mx-2">/</span></li>
                <li><a href="{{ route('buy-requests.index') }}" class="hover:text-primary transition">{{ __('site.nav.buy_requests') }}</a></li>
                @if($buyRequest->category)
                    <li class="hidden sm:inline"><span class="mx-1.5 sm:mx-2">/</span></li>
                    <li class="hidden sm:inline"><a href="{{ route('buy-requests.index', ['category' => $buyRequest->category->slug]) }}" class="hover:text-primary transition">{{ $buyRequest->category->name }}</a></li>
                @endif
                <li><span class="mx-1.5 sm:mx-2">/</span></li>
                <li class="text-dark font-medium truncate max-w-[140px] sm:max-w-xs">{{ $buyRequest->title }}</li>
            </ol>
        </nav>

        <div class="flex flex-col lg:flex-row gap-5 lg:gap-10">

            <!-- Main column -->
            <div class="w-full lg:w-2/3 xl:w-8/12 order-1">

                <div class="flex flex-wrap items-center gap-2 mb-2 sm:mb-3">
                    <span class="bg-primary/10 text-primary text-[10px] sm:text-xs font-bold px-2.5 py-1 rounded-lg uppercase tracking-wider">{{ __('site.buy_requests.buying_request') }}</span>
                    <span class="text-secondary-text text-xs sm:text-sm">{{ __('site.buy_requests.posted', ['time' => $buyRequest->created_at->diffForHumans()]) }}</span>
                </div>

                <h1 class="text-xl sm:text-3xl lg:text-4xl font-heading font-bold text-dark mb-3 sm:mb-4 leading-snug">{{ $buyRequest->title }}</h1>

                <div class="mb-4 sm:mb-6 overflow-hidden rounded-xl sm:rounded-2xl border border-border bg-white">
                    <x-buy-request-card-media :buy-request="$buyRequest" rounded="rounded-none" class="aspect-[16/9] sm:aspect-[21/9]" />
                </div>

                <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-xs sm:text-sm text-secondary-text mb-4 sm:mb-6">
                    @if($buyRequest->country)
                        <span class="flex items-center text-dark font-medium bg-white px-2.5 py-1 rounded-full border border-border">
                            <svg class="w-3.5 h-3.5 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ $buyRequest->country->name }}
                        </span>
                    @endif
                    <span class="flex items-center bg-white px-2.5 py-1 rounded-full border border-border">
                        <svg class="w-3.5 h-3.5 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        {{ $buyRequest->category->name ?? __('site.common.general') }}
                    </span>
                </div>

                <!-- Mobile: budget + contact CTAs first -->
                <div class="lg:hidden bg-white rounded-xl border border-border p-4 shadow-sm mb-4">
                    <div class="flex items-end justify-between gap-3 mb-3">
                        <div>
                            <span class="text-[10px] font-medium text-secondary-text uppercase tracking-wider block mb-0.5">{{ __('site.buy_requests.our_budget') }}</span>
                            <div class="text-2xl font-heading font-bold text-dark">{{ $buyRequest->budget ?? __('site.common.contact') }}</div>
                        </div>
                    </div>
                    <x-contact-channels class="grid grid-cols-2 gap-2" />
                </div>

                <!-- Description -->
                <div class="bg-white rounded-xl sm:rounded-2xl border border-border p-4 sm:p-8 shadow-sm">
                    <h2 class="text-base sm:text-xl font-heading font-bold text-dark mb-2 sm:mb-3">{{ __('site.buy_requests.request_description') }}</h2>
                    <div class="prose prose-sm sm:prose-blue max-w-none text-secondary-text leading-relaxed text-sm sm:text-base">
                        {!! nl2br(e($buyRequest->description)) !!}
                    </div>
                </div>

                <!-- Mobile: how it works (compact, after description) -->
                <div class="lg:hidden bg-white rounded-xl border border-border p-4 shadow-sm mt-4">
                    <h3 class="text-sm font-heading font-semibold text-dark mb-3">{{ __('site.buy_requests.how_it_works') }}</h3>
                    <ol class="space-y-2 text-xs text-secondary-text">
                        <li class="flex items-start gap-2">
                            <span class="bg-primary text-white rounded-full w-4 h-4 flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5">1</span>
                            {{ __('site.buy_requests.step_1') }}
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="bg-primary text-white rounded-full w-4 h-4 flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5">2</span>
                            {{ __('site.buy_requests.step_2') }}
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="bg-primary text-white rounded-full w-4 h-4 flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5">3</span>
                            {{ __('site.buy_requests.step_3') }}
                        </li>
                    </ol>
                </div>
            </div>

            <!-- Desktop sidebar -->
            <div class="hidden lg:block w-full lg:w-1/3 xl:w-4/12 order-2">
                <div class="bg-white rounded-2xl shadow-card border border-border p-6 sticky top-28">
                    <div class="mb-6">
                        <span class="text-sm font-medium text-secondary-text uppercase tracking-wider block mb-1">{{ __('site.buy_requests.our_budget') }}</span>
                        <div class="text-3xl font-heading font-bold text-dark">{{ $buyRequest->budget ?? __('site.services.contact_for_price') }}</div>
                    </div>

                    <x-contact-channels class="grid grid-cols-1 gap-3 mb-6" />

                    <div class="space-y-3 border-t border-border pt-5">
                        <h4 class="font-semibold text-dark text-sm">{{ __('site.buy_requests.how_it_works') }}</h4>
                        <ul class="space-y-2.5 text-sm text-secondary-text">
                            <li class="flex items-start">
                                <span class="bg-primary text-white rounded-full w-5 h-5 flex items-center justify-center text-xs mr-2 mt-0.5 flex-shrink-0">1</span>
                                {{ __('site.buy_requests.step_1') }}
                            </li>
                            <li class="flex items-start">
                                <span class="bg-primary text-white rounded-full w-5 h-5 flex items-center justify-center text-xs mr-2 mt-0.5 flex-shrink-0">2</span>
                                {{ __('site.buy_requests.step_2') }}
                            </li>
                            <li class="flex items-start">
                                <span class="bg-primary text-white rounded-full w-5 h-5 flex items-center justify-center text-xs mr-2 mt-0.5 flex-shrink-0">3</span>
                                {{ __('site.buy_requests.step_3') }}
                            </li>
                        </ul>
                    </div>

                    <p class="text-center text-xs text-gray-400 mt-5">{{ __('site.buy_requests.safe_transactions') }}</p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
