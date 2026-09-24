@extends('layouts.public')

@section('title', $user->name . ' - Seller Profile')

@section('content')
<div class="bg-secondary-bg py-6 sm:py-12 border-b border-border">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumbs -->
        <nav class="mb-4 sm:mb-6 -mx-4 px-4 sm:mx-0 sm:px-0 overflow-x-auto hide-scrollbar">
            <ol class="flex items-center text-xs sm:text-sm text-secondary-text whitespace-nowrap">
                <li><a href="{{ route('home') }}" class="hover:text-primary transition">{{ __('site.nav.home') }}</a></li>
                <li><span class="mx-1.5 sm:mx-2">/</span></li>
                <li class="text-dark font-medium">{{ $user->name }}</li>
            </ol>
        </nav>

        <!-- Profile Header -->
        <div class="bg-white rounded-xl sm:rounded-2xl border border-border p-4 sm:p-8 shadow-sm">
            <div class="flex flex-col sm:flex-row gap-4 sm:gap-6">
                <!-- Avatar -->
                <div class="flex-shrink-0">
                    <x-user-avatar :user="$user" size="xl" class="w-20 h-20 sm:w-24 sm:h-24" />
                </div>
                
                <!-- Info -->
                <div class="flex-1">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2 sm:gap-4">
                        <div>
                            <h1 class="text-xl sm:text-2xl lg:text-3xl font-heading font-bold text-dark mb-1">{{ $user->name }}</h1>
                            <p class="text-sm text-secondary-text">@{{ $user->username }}</p>
                        </div>
                        
                        {{-- Verification Badge --}}
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-success/10 text-success border border-success/20">
                                <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Verified Seller
                            </span>
                        </div>
                    </div>
                    
                    {{-- Stats --}}
                    <div class="flex flex-wrap items-center gap-4 sm:gap-6 mt-4 sm:mt-6">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            <div>
                                <div class="text-lg font-bold text-dark">{{ $totalServices }}</div>
                                <div class="text-xs text-secondary-text">Services</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-warning" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                            <div>
                                <div class="text-lg font-bold text-dark">{{ number_format($averageRating, 1) }}</div>
                                <div class="text-xs text-secondary-text">Rating</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            <div>
                                <div class="text-lg font-bold text-dark">{{ $totalReviews }}</div>
                                <div class="text-xs text-secondary-text">Reviews</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Services Section -->
<div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-12">
    <h2 class="text-xl sm:text-2xl font-heading font-bold text-dark mb-4 sm:mb-6">Services by {{ $user->name }}</h2>
    
    @if($services->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
            @foreach($services as $service)
                <x-service-listing-card :service="$service" />
            @endforeach
        </div>
        
        {{-- Pagination --}}
        @if($services->hasPages())
            <div class="mt-8 sm:mt-12">
                                {{ $services->links() }}
                            </div>
                        @endif
    @else
        <div class="bg-white rounded-xl border border-border p-8 sm:p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
            </svg>
            <h3 class="text-lg font-semibold text-dark mb-2">No services yet</h3>
            <p class="text-secondary-text">This seller hasn't published any services yet.</p>
        </div>
    @endif
</div>
@endsection
