@extends('layouts.public')

@section('title', __('site.seller.title'))
@section('robots', 'noindex, nofollow')

@section('content')
<div class="bg-white border-b border-border py-6 sm:py-8">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark">{{ __('site.seller.title') }}</h1>
        <p class="text-sm text-secondary-text mt-2">{{ __('site.seller.welcome', ['name' => auth()->user()->name]) }}</p>
    </div>
</div>

<div class="py-8 sm:py-12 bg-secondary-bg flex-grow">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            @include('frontend.seller.partials.sidebar')

            <div class="flex-1 min-w-0 space-y-6">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    <div class="bg-white rounded-xl border border-border p-4 sm:p-5">
                        <p class="text-xs text-secondary-text uppercase tracking-wider">{{ __('site.seller.services') }}</p>
                        <p class="text-2xl font-heading font-bold text-dark mt-1">{{ $stats['services'] }}</p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-4 sm:p-5">
                        <p class="text-xs text-secondary-text uppercase tracking-wider">{{ __('site.seller.orders') }}</p>
                        <p class="text-2xl font-heading font-bold text-dark mt-1">{{ $stats['orders_total'] }}</p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-4 sm:p-5">
                        <p class="text-xs text-secondary-text uppercase tracking-wider">{{ __('site.seller.awaiting_payment') }}</p>
                        <p class="text-2xl font-heading font-bold text-warning mt-1">{{ $stats['awaiting_payment'] }}</p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-4 sm:p-5">
                        <p class="text-xs text-secondary-text uppercase tracking-wider">{{ __('site.seller.paid') }}</p>
                        <p class="text-2xl font-heading font-bold text-success mt-1">{{ $stats['paid'] }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-border shadow-sm">
                    <div class="px-5 sm:px-6 py-4 border-b border-border flex items-center justify-between">
                        <h2 class="font-heading font-semibold text-dark">{{ __('site.seller.recent_orders') }}</h2>
                        <a href="{{ route('seller.orders.index') }}" class="text-sm text-primary hover:underline">{{ __('site.common.view_all') }}</a>
                    </div>
                    <div class="divide-y divide-border">
                        @forelse($recentOrders as $order)
                            <a href="{{ route('seller.orders.show', $order) }}" class="block px-5 sm:px-6 py-4 hover:bg-gray-50 transition">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <p class="font-medium text-dark">{{ $order->order_number }}</p>
                                        <p class="text-xs text-secondary-text mt-1">{{ $order->created_at->format('M d, Y') }} · {{ number_format((float) $order->payment_amount_usdt, 2) }} USDT</p>
                                    </div>
                                    <span class="text-xs font-semibold uppercase">{{ __('site.pay.status.' . $order->payment_status) }}</span>
                                </div>
                            </a>
                        @empty
                            <p class="px-5 sm:px-6 py-8 text-center text-secondary-text">{{ __('site.seller.no_orders') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
