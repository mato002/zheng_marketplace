@extends('layouts.public')

@section('title', __('site.seller.my_orders'))
@section('robots', 'noindex, nofollow')

@section('content')
<div class="bg-white border-b border-border py-6 sm:py-8">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark">{{ __('site.seller.my_orders') }}</h1>
    </div>
</div>

<div class="py-8 sm:py-12 bg-secondary-bg flex-grow">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            @include('frontend.seller.partials.sidebar')

            <div class="flex-1 min-w-0 space-y-4">
                <div class="flex flex-wrap gap-2">
                    @foreach(['' => __('site.account.filter_all'), 'awaiting_payment' => __('site.account.filter_awaiting'), 'submitted' => __('site.account.filter_in_review'), 'paid' => __('site.account.filter_paid')] as $value => $label)
                        <a href="{{ route('seller.orders.index', $value ? ['status' => $value] : []) }}" class="px-3 py-1.5 rounded-lg text-sm border {{ request('status', '') === $value ? 'bg-primary text-white border-primary' : 'bg-white border-border text-secondary-text' }}">{{ $label }}</a>
                    @endforeach
                </div>

                @forelse($orders as $order)
                    <a href="{{ route('seller.orders.show', $order) }}" class="block bg-white rounded-2xl border border-border p-5 hover:border-primary/40 transition">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="font-medium text-dark">{{ $order->order_number }}</p>
                                <p class="text-xs text-secondary-text mt-1">{{ $order->created_at->format('M d, Y') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-dark">{{ number_format((float) $order->payment_amount_usdt, 2) }} USDT</p>
                                <p class="text-xs text-secondary-text mt-1">{{ __('site.pay.status.' . $order->payment_status) }}</p>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="bg-white rounded-2xl border border-border p-8 text-center text-secondary-text">{{ __('site.seller.no_orders') }}</div>
                @endforelse

                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
