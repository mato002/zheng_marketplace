@extends('layouts.public')

@section('title', $order->order_number)
@section('robots', 'noindex, nofollow')

@section('content')
<div class="bg-white border-b border-border py-6 sm:py-8">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('seller.orders.index') }}" class="inline-flex items-center text-sm text-secondary-text hover:text-primary mb-3 transition">← {{ __('site.seller.my_orders') }}</a>
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark">{{ $order->order_number }}</h1>
        <p class="text-sm text-secondary-text mt-1">{{ $order->created_at->format('M d, Y · H:i A') }}</p>
    </div>
</div>

<div class="py-8 sm:py-12 bg-secondary-bg flex-grow">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            @include('frontend.seller.partials.sidebar')

            <div class="flex-1 min-w-0 space-y-6">
                @if(session('success'))<div class="rounded-xl border border-success/20 bg-success/10 px-4 py-3 text-sm text-success">{{ session('success') }}</div>@endif
                @if($errors->any())<div class="rounded-xl border border-danger/20 bg-danger/10 px-4 py-3 text-sm text-danger">{{ $errors->first() }}</div>@endif
                <div class="bg-white rounded-2xl border border-border p-5 sm:p-6">
                    <h2 class="font-heading font-semibold text-dark mb-4">{{ __('site.account.order_items') }}</h2>
                    <div class="space-y-3">
                        @foreach($items as $item)
                            <div class="flex justify-between gap-3 text-sm border-b border-border pb-3 last:border-0 last:pb-0">
                                <div>
                                    <p class="font-medium text-dark">{{ $item->title }}</p>
                                    <p class="text-xs text-secondary-text">{{ __('site.cart.qty') }} {{ $item->quantity }}</p>
                                </div>
                                <p class="font-semibold text-dark">${{ number_format((float) $item->line_total, 2) }}</p>
                            </div>
                            <div class="rounded-xl bg-secondary-bg p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-secondary-text">Fulfillment · <span class="capitalize text-dark">{{ str_replace('_', ' ', $item->fulfillment_status) }}</span></p>
                                @if($item->service?->isPayToDownload())
                                    <p class="mt-2 text-sm text-secondary-text">This item is delivered automatically after payment through the buyer’s download link.</p>
                                @elseif($order->isPaymentConfirmed() && $order->status !== 'disputed' && !in_array($item->fulfillment_status, ['accepted', 'disputed'], true))
                                    @if($item->fulfillment_status === 'delivered')
                                        <p class="mt-2 text-sm text-secondary-text">Delivery has been sent to the buyer. They can accept it or raise an issue.</p>
                                    @else
                                        @if($item->fulfillment_status !== 'in_progress')
                                            <form method="POST" action="{{ route('seller.orders.items.start', [$order, $item]) }}" class="mt-3">@csrf<button class="rounded-lg border border-primary px-4 py-2 text-sm font-semibold text-primary">Start work</button></form>
                                        @endif
                                        <form method="POST" action="{{ route('seller.orders.items.deliver', [$order, $item]) }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                                            @csrf
                                            <label class="block text-xs font-medium text-secondary-text">Delivery message<textarea name="delivery_message" rows="3" maxlength="10000" class="form-textarea mt-1 w-full" placeholder="Explain what you completed or how to use the delivery"></textarea></label>
                                            <label class="block text-xs font-medium text-secondary-text">Optional delivery file<input type="file" name="delivery_file" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.zip" class="mt-1 block w-full text-xs"></label>
                                            <button class="btn-primary">Send delivery to buyer</button>
                                        </form>
                                    @endif
                                @elseif($item->fulfillment_status === 'accepted')
                                    <p class="mt-2 text-sm text-success">Buyer accepted this delivery.</p>
                                @elseif(!$order->isPaymentConfirmed())
                                    <p class="mt-2 text-sm text-secondary-text">Fulfillment actions unlock after payment is confirmed.</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-border p-5 sm:p-6 grid sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-secondary-text">{{ __('site.account.payment') }}</p>
                        <p class="font-semibold text-dark mt-1">{{ __('site.pay.status.' . $order->payment_status) }}</p>
                    </div>
                    <div>
                        <p class="text-secondary-text">{{ __('site.checkout.total_due') }}</p>
                        <p class="font-semibold text-dark mt-1">{{ $order->payment_method === 'paystack' ? $order->payment_currency.' '.number_format((float) $order->amount, 2) : number_format((float) $order->payment_amount_usdt, 2).' USDT' }}</p>
                    </div>
                    <div>
                        <p class="text-secondary-text">{{ __('site.checkout.your_name') }}</p>
                        <p class="font-medium text-dark mt-1">{{ $order->customerName() }}</p>
                    </div>
                    <div>
                        <p class="text-secondary-text">{{ __('site.checkout.email') }}</p>
                        <p class="font-medium text-dark mt-1">{{ $order->customerEmail() ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
