@extends('layouts.public')

@section('title', __('site.checkout.unavailable_title'))
@section('robots', 'noindex, nofollow')

@section('content')
<div class="bg-secondary-bg py-10 sm:py-16 flex-grow">
    <div class="max-w-xl mx-auto px-4 sm:px-6 text-center">
        <div class="w-16 h-16 mx-auto mb-6 rounded-2xl bg-warning/10 text-warning flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"></path>
            </svg>
        </div>

        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-3">{{ __('site.checkout.unavailable_title') }}</h1>
        <p class="text-secondary-text text-sm sm:text-base leading-relaxed mb-8">{{ __('site.checkout.unavailable_desc') }}</p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('cart.index') }}" data-turbo-frame="main-content" class="btn-primary inline-flex">{{ __('site.checkout.back_to_cart') }}</a>
            <a href="{{ route('contact.show') }}" data-turbo-frame="main-content" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-border bg-white text-sm font-medium text-secondary-text hover:border-primary/40 hover:text-dark transition">
                {{ __('site.nav.contact_us') }}
            </a>
        </div>

        @if(auth()->user()?->isAdmin())
            <p class="mt-8 text-xs text-secondary-text">
                {{ __('site.checkout.unavailable_admin_hint') }}
                <a href="{{ route('admin.settings.index') }}" data-turbo="false" class="text-primary hover:underline">{{ __('site.account.admin_panel') }}</a>
            </p>
        @endif
    </div>
</div>
@endsection
