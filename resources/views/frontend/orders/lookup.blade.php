@extends('layouts.public')

@section('title', __('site.orders.lookup_title'))
@section('robots', 'noindex, nofollow')

@section('content')
<div class="bg-secondary-bg py-8 sm:py-12 border-b border-border">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-2">{{ __('site.orders.lookup_title') }}</h1>
        <p class="text-secondary-text text-sm sm:text-base mb-8">{{ __('site.orders.lookup_desc') }}</p>

        <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sm:p-8 mb-6">
            <form action="{{ route('orders.lookup.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-primary-text mb-2" for="guest_email">{{ __('site.orders.lookup_email') }}</label>
                    <input id="guest_email" type="email" name="guest_email" value="{{ old('guest_email', $lookupEmail ?? '') }}" required class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm text-sm">
                    @error('guest_email') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-primary-text mb-2" for="order_number">{{ __('site.orders.lookup_order_number') }}</label>
                    <input id="order_number" type="text" name="order_number" value="{{ old('order_number') }}" placeholder="ZM-XXXXXXXX" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm text-sm font-mono uppercase">
                    <p class="text-xs text-secondary-text mt-1">{{ __('site.orders.lookup_order_optional') }}</p>
                    @error('order_number') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn-primary w-full justify-center py-3">{{ __('site.orders.lookup_submit') }}</button>
            </form>
        </div>

        @isset($orders)
            <div class="space-y-4">
                <h2 class="font-heading font-semibold text-lg text-dark">{{ __('site.orders.lookup_results') }}</h2>
                @foreach($orders as $order)
                    @php
                        $isPaid = $order->isPaymentConfirmed();
                        $downloads = $order->downloadableItems();
                    @endphp
                    <div class="bg-white rounded-2xl border border-border shadow-sm p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                            <div>
                                <p class="font-heading font-bold text-dark">{{ $order->order_number }}</p>
                                <p class="text-xs text-secondary-text mt-1">{{ $order->created_at->format('M d, Y · H:i') }} · ${{ number_format($order->amount, 2) }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold border
                                {{ $order->payment_status === 'confirmed' ? 'bg-success/10 text-success border-success/20' : 'bg-gray-100 text-secondary-text border-border' }}">
                                {{ __('site.pay.status.' . $order->payment_status) }}
                            </span>
                        </div>

                        <div class="space-y-2 mb-4">
                            @foreach($order->resolvedItems() as $item)
                                <div class="flex justify-between gap-3 text-sm">
                                    <p class="text-dark min-w-0 truncate">{{ $item->title }}</p>
                                    <p class="text-secondary-text whitespace-nowrap">${{ number_format($item->subtotal, 2) }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex flex-col sm:flex-row gap-2">
                            <a href="{{ $order->payUrl() }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-border text-sm font-medium hover:bg-gray-50 transition">
                                {{ $isPaid ? __('site.orders.view_order') : __('site.account.complete_payment') }}
                            </a>
                            @if($isPaid)
                                @foreach($downloads as $item)
                                    <a href="{{ $order->downloadUrl($item->id ? $item : null) }}" class="btn-primary inline-flex justify-center">
                                        {{ __('site.pay.download_file') }}
                                        @if($downloads->count() > 1)
                                            <span class="ml-1 opacity-90 truncate max-w-[10rem]">— {{ $item->title }}</span>
                                        @endif
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endforeach

                <div>
                    {{ $orders->links() }}
                </div>
            </div>
        @endisset
    </div>
</div>
@endsection
