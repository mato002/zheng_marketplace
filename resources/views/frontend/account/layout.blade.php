@extends('layouts.public')

@section('robots', 'noindex, nofollow')

@section('content')
@php($accountNavLinks = \App\Support\AccountNavigation::links())
<div class="bg-white border-b border-border">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6">
        <div class="lg:hidden flex items-center gap-3 mb-4 pb-4 border-b border-border/70">
            <x-user-avatar :user="auth()->user()" size="md" />
            <div class="min-w-0 flex-1">
                <p class="font-semibold text-dark truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-secondary-text truncate">{{ auth()->user()->email }}</p>
            </div>
            @include('frontend.account.partials.logout-button', ['variant' => 'compact'])
        </div>

        @hasSection('account_breadcrumb')
            <div class="mb-3">
                @yield('account_breadcrumb')
            </div>
        @endif

        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-heading font-bold text-dark tracking-tight">
                    @yield('account_title')
                </h1>
                @hasSection('account_description')
                    <p class="text-sm text-secondary-text mt-1.5 max-w-2xl">@yield('account_description')</p>
                @endif
            </div>

            @hasSection('account_header_actions')
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    @yield('account_header_actions')
                </div>
            @endif
        </div>
    </div>

    @include('frontend.account.partials.navigation-mobile')
</div>

<div class="py-4 sm:py-6 lg:py-8 bg-secondary-bg flex-grow">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-5 lg:gap-8">
            @include('frontend.account.partials.navigation-sidebar')

            <div class="flex-1 min-w-0">
                @yield('account_content')
            </div>
        </div>
    </div>
</div>
@endsection
