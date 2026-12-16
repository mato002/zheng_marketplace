@extends('layouts.public')



@section('title', __('site.pay.order') . ' ' . $order->order_number)

@section('robots', 'noindex, nofollow')



@section('content')

<div class="bg-secondary-bg py-8 sm:py-12 border-b border-border" x-data="{
    copied: false,
    async copyAddress() {
        const field = document.getElementById('wallet-address');
        try {
            await navigator.clipboard.writeText(field.value);
        } catch (error) {
            field.focus();
            field.select();
            document.execCommand('copy');
        }
        this.copied = true;
        setTimeout(() => this.copied = false, 2200);
    }
}">

    <div class="max-w-2xl mx-auto px-4 sm:px-6">

        <div class="flex items-center justify-between gap-3 mb-6">

            <div>

                <p class="text-xs text-secondary-text uppercase tracking-wider font-medium">{{ __('site.pay.order') }}</p>

                <h1 class="text-xl sm:text-2xl font-heading font-bold text-dark">{{ $order->order_number }}</h1>

            </div>

            @php

                $statusStyles = [

                    'awaiting_payment' => 'bg-warning/10 text-warning border-warning/20',

                    'submitted' => 'bg-primary/10 text-primary border-primary/20',

                    'confirmed' => 'bg-success/10 text-success border-success/20',

                    'rejected' => 'bg-danger/10 text-danger border-danger/20',

                ];

            @endphp

            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $statusStyles[$order->payment_status] ?? 'bg-gray-100 text-secondary-text' }}">

                {{ __('site.pay.status.' . $order->payment_status) }}

            </span>

        </div>

        @php
            $paymentStep = $order->isPaymentConfirmed() ? 3 : ($order->payment_status === 'submitted' ? 3 : 2);
        @endphp
        <ol class="mb-6 grid grid-cols-3 gap-2" aria-label="{{ __('site.pay.progress_label') }}">
            @foreach([__('site.pay.step_order'), __('site.pay.step_pay'), __('site.pay.step_verify')] as $stepLabel)
                <li class="flex items-center gap-2 rounded-xl border {{ $loop->iteration < $paymentStep || $order->isPaymentConfirmed() ? 'border-success/20 bg-success/5 text-success' : ($loop->iteration === $paymentStep ? 'border-primary bg-primary/5 text-primary' : 'border-border bg-white text-secondary-text') }} px-3 py-3 text-xs sm:text-sm">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $loop->iteration < $paymentStep || $order->isPaymentConfirmed() ? 'bg-success text-white' : ($loop->iteration === $paymentStep ? 'bg-primary text-white' : 'bg-secondary-bg') }} text-xs font-bold" aria-hidden="true">{{ $loop->iteration < $paymentStep || $order->isPaymentConfirmed() ? '✓' : $loop->iteration }}</span>
                    <span class="font-medium leading-tight">{{ $stepLabel }}</span>
                </li>
            @endforeach
        </ol>



        @if(session('success'))

            <div class="mb-5 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-xl text-sm">{{ session('success') }}</div>

        @endif

        @if(session('error'))
            <div class="mb-5 bg-danger/10 border border-danger/20 text-danger px-4 py-3 rounded-xl text-sm">{{ session('error') }}</div>
        @endif



        <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sm:p-8 mb-5">

            <div class="mb-6 pb-5 border-b border-border">

                <p class="text-xs text-secondary-text mb-3 uppercase tracking-wider font-medium">{{ __('site.pay.order_items') }}</p>

                <div class="space-y-3">

                    @foreach($items as $item)

                        <div class="flex justify-between gap-3 text-sm">

                            <div class="min-w-0">

                                <p class="font-medium text-dark">{{ $item->title }}</p>

                                <p class="text-xs text-secondary-text">{{ __('site.cart.qty') }} {{ $item->quantity }} · ${{ number_format($item->unit_price, 2) }}</p>

                            </div>

                            <p class="font-semibold text-dark">${{ number_format($item->subtotal, 2) }}</p>

                        </div>

                    @endforeach

                </div>

                @if($order->payment_method === 'usdt')
                <div class="flex justify-between items-end mt-4 pt-4 border-t border-border">

                    <div>

                        <p class="text-xs text-secondary-text">{{ __('site.pay.network') }}</p>

                        <p class="font-medium text-dark">{{ $network['label'] ?? $order->payment_network }}</p>

                    </div>

                    <div class="text-right">

                        <p class="text-xs text-secondary-text mb-1">{{ __('site.pay.send_exactly') }}</p>

                        <p class="text-2xl font-heading font-bold text-primary">{{ number_format((float) $order->payment_amount_usdt, 2) }} USDT</p>

                    </div>

                </div>
                @else
                    <div class="flex justify-between items-end mt-4 pt-4 border-t border-border">
                        <div><p class="text-xs text-secondary-text">Payment method</p><p class="font-medium text-dark">Paystack · {{ $order->payment_currency }}</p></div>
                        <div class="text-right"><p class="text-xs text-secondary-text mb-1">Amount due</p><p class="text-2xl font-heading font-bold text-primary">{{ $order->payment_currency }} {{ number_format((float) $order->amount, 2) }}</p></div>
                    </div>
                @endif

            </div>



            @if($order->payment_method === 'usdt' && ! $order->isPaymentConfirmed())
                @php
                    $timelineStep = $order->payment_status === 'submitted' ? 2 : 1;
                    $timelineLabels = [__('site.pay.step_waiting'), __('site.pay.step_submitted'), __('site.pay.step_confirmed')];
                @endphp
                <section class="mb-6 rounded-xl border border-border bg-secondary-bg/60 p-4 sm:p-5" aria-label="{{ __('site.pay.payment_timeline') }}">
                    <h2 class="mb-4 text-sm font-semibold text-dark">{{ __('site.pay.payment_timeline') }}</h2>
                    <ol class="grid gap-3 sm:grid-cols-3">
                        @foreach($timelineLabels as $timelineLabel)
                            <li class="flex items-start gap-2 text-xs sm:flex-col sm:gap-2">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $loop->iteration <= $timelineStep ? 'bg-primary text-white' : 'border border-border bg-white text-secondary-text' }} font-bold" aria-hidden="true">{{ $loop->iteration < $timelineStep ? '✓' : $loop->iteration }}</span>
                                <span class="font-medium {{ $loop->iteration <= $timelineStep ? 'text-primary-text' : 'text-secondary-text' }}">{{ $timelineLabel }}</span>
                            </li>
                        @endforeach
                    </ol>
                    <p class="mt-3 text-xs leading-relaxed text-secondary-text">{{ $order->payment_status === 'submitted' ? __('site.pay.submitted_desc') : __('site.pay.waiting_desc') }}</p>
                </section>
            @endif

            @if($order->isPaymentConfirmed())
                @php $downloads = $order->downloadableItems(); @endphp

                <div class="rounded-xl bg-success/10 border border-success/20 p-4">

                    <p class="font-semibold text-success mb-1 text-center">{{ __('site.pay.payment_confirmed') }}</p>

                    <p class="text-sm text-secondary-text mb-4 text-center">{{ __('site.pay.payment_confirmed_desc') }}</p>

                    @if($downloads->isNotEmpty())
                        <div class="space-y-2 mb-4">
                            @foreach($downloads as $item)
                                <a href="{{ $order->downloadUrl($item->id ? $item : null) }}"
                                   class="btn-primary w-full justify-center inline-flex">
                                    {{ __('site.pay.download_file') }}
                                    @if($downloads->count() > 1)
                                        <span class="ml-1 opacity-90 truncate max-w-[12rem]">— {{ $item->title }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @endif

                    @foreach($items as $item)
                        @if(($item->fulfillment_status ?? null) === 'delivered')
                            <div class="mt-4 rounded-xl border border-primary/20 bg-primary/5 p-4">
                                <p class="font-semibold text-dark">Seller delivery: {{ $item->title }}</p>
                                @if($item->delivery_message)<p class="mt-2 whitespace-pre-wrap text-sm text-secondary-text">{{ $item->delivery_message }}</p>@endif
                                @if($item->delivery_file_path)<a href="{{ route('checkout.delivery.download', [$order->order_number, $item->id]) }}?token={{ urlencode($accessToken ?? '') }}" class="mt-2 inline-flex text-sm text-primary hover:underline">Download {{ $item->delivery_file_name ?: 'delivery file' }}</a>@endif
                                <form method="POST" action="{{ route('checkout.delivery.accept', [$order->order_number, $item->id]) }}" class="mt-3">@csrf @if(!empty($accessToken))<input type="hidden" name="token" value="{{ $accessToken }}">@endif<button class="rounded-lg bg-success px-4 py-2 text-sm font-semibold text-white">Accept delivery</button></form>
                            </div>
                        @elseif(($item->fulfillment_status ?? null) === 'accepted')
                            <p class="mt-3 text-xs font-semibold text-success">Delivery accepted: {{ $item->title }}</p>
                        @endif
                    @endforeach

                    <div class="flex flex-col sm:flex-row gap-2 justify-center">

                        @auth

                            <a href="{{ route('account.orders.show', $order) }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-border text-sm font-medium hover:bg-gray-50 transition">{{ __('site.pay.view_account') }}</a>

                        @else

                            <a href="{{ route('orders.lookup') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-border text-sm font-medium hover:bg-gray-50 transition">{{ __('site.pay.find_order') }}</a>

                        @endauth

                        <a href="{{ route('services.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-border text-sm font-medium hover:bg-gray-50 transition">{{ __('site.pay.browse_services') }}</a>

                    </div>

                    @if($order->status === 'disputed')
                        <div class="mt-4 rounded-lg border border-danger/20 bg-danger/5 p-3 text-sm"><p class="font-semibold text-danger">Dispute under review</p><p class="mt-1 whitespace-pre-wrap text-secondary-text">{{ $order->dispute_reason }}</p></div>
                    @elseif($order->isPaymentConfirmed() && !in_array($order->status, ['completed', 'cancelled'], true))
                        <form method="POST" action="{{ route('checkout.dispute', $order->order_number) }}" class="mt-5 space-y-2">
                            @csrf @if(!empty($accessToken))<input type="hidden" name="token" value="{{ $accessToken }}">@endif
                            <label class="block text-sm font-medium text-dark">Report an issue<textarea name="dispute_reason" minlength="10" maxlength="3000" required class="form-textarea mt-1 w-full" placeholder="Explain what went wrong"></textarea></label>
                            <button class="rounded-lg border border-danger/30 px-4 py-2 text-sm font-semibold text-danger">Open dispute</button>
                        </form>
                    @endif

                </div>

            @elseif($order->payment_method === 'paystack')
                <div class="rounded-xl border border-primary/20 bg-primary/5 p-5 text-center">
                    <p class="font-semibold text-dark">Complete payment with Paystack</p>
                    <p class="mt-2 text-sm text-secondary-text">The payment is confirmed securely by Paystack before your order is released.</p>
                    @if($latestPaymentAttempt?->status === 'pending')
                        <p class="mt-3 text-xs text-secondary-text">Latest reference: <span class="font-mono">{{ $latestPaymentAttempt->reference }}</span></p>
                    @endif
                    @if($paystackEnabled)
                        <form action="{{ route('paystack.start', $order) }}" method="POST" class="mt-5">
                            @csrf
                            @if(! empty($accessToken))<input type="hidden" name="token" value="{{ $accessToken }}">@endif
                            <button class="btn-primary w-full justify-center py-3.5">{{ $latestPaymentAttempt ? 'Continue / retry Paystack checkout' : 'Pay securely with Paystack' }}</button>
                        </form>
                    @else
                        <p class="mt-4 text-sm text-danger">Paystack is temporarily unavailable. Contact support before paying by another method.</p>
                    @endif
                </div>
            @else

                <div class="mb-5">

                    <label class="block text-xs font-medium text-secondary-text uppercase tracking-wider mb-2">{{ __('site.pay.deposit_address') }} ({{ $network['short'] ?? 'USDT' }})</label>

                    <div class="flex items-stretch gap-2">

                        <input type="text" readonly value="{{ $order->payment_address }}" id="wallet-address" class="flex-1 rounded-lg border-border bg-secondary-bg text-sm font-mono text-dark">

                        <button type="button"

                            class="px-4 rounded-lg bg-dark text-white text-sm font-medium hover:bg-dark-surface transition"

                            @click="copyAddress()" aria-live="polite">

                            <span x-text="copied ? @js(__('site.pay.copied')) : @js(__('site.pay.copy'))"></span>

                        </button>

                    </div>
                    <p class="mt-2 min-h-4 text-xs text-success" role="status" aria-live="polite" x-show="copied" x-cloak>{{ __('site.pay.copied') }}</p>

                </div>

                <div class="mb-6 flex flex-col items-center gap-2 rounded-xl border border-border bg-white p-4 text-center">
                    <p class="text-sm font-semibold text-dark">{{ __('site.pay.qr_label') }}</p>
                    <img
                        src="https://api.qrserver.com/v1/create-qr-code/?size=192x192&amp;margin=4&amp;data={{ urlencode($order->payment_address) }}"
                        alt="{{ __('site.pay.qr_alt') }}"
                        width="192"
                        height="192"
                        loading="lazy"
                        referrerpolicy="no-referrer"
                        onerror="this.hidden = true; this.nextElementSibling.hidden = false"
                        class="h-48 w-48 rounded-lg border border-border bg-white p-2"
                    >
                    <p hidden class="max-w-sm text-xs text-secondary-text">{{ __('site.pay.qr_unavailable') }}</p>
                    <p class="max-w-sm text-xs text-secondary-text">{{ __('site.pay.qr_hint', ['network' => $network['label'] ?? $order->payment_network]) }}</p>
                </div>



                <div class="rounded-xl border border-warning/30 bg-warning/5 p-4 mb-6 text-sm text-secondary-text space-y-1">

                    <p class="font-semibold text-dark">{{ __('site.pay.important') }}</p>

                    <ul class="list-disc pl-4 space-y-1">

                        <li>Send <strong>USDT only</strong> on <strong>{{ $network['label'] ?? $order->payment_network }}</strong>.</li>

                        <li>Send the <strong>exact amount</strong>: {{ number_format((float) $order->payment_amount_usdt, 2) }} USDT.</li>

                        <li>After sending, paste your transaction hash below.</li>

                    </ul>

                </div>



                @if($order->payment_status === 'submitted')

                    <div class="rounded-xl border border-primary/20 bg-primary/5 p-4 mb-5">

                        <p class="text-sm font-semibold text-dark mb-1">{{ __('site.pay.tx_submitted') }}</p>

                        <p class="text-xs text-secondary-text break-all font-mono mb-2">{{ $order->tx_hash }}</p>

                        @if($order->blockchain_verification_status === 'pending')
                            <p class="text-xs text-primary mb-2">{{ __('site.pay.blockchain_verifying') }}</p>
                        @elseif($order->blockchain_verification_status === 'failed')
                            <p class="text-xs text-danger mb-2">{{ __('site.pay.blockchain_failed') }}</p>
                        @elseif(in_array($order->blockchain_verification_status, ['skipped', 'unconfigured'], true))
                            <p class="text-xs text-secondary-text mb-2">{{ __('site.pay.blockchain_manual') }}</p>
                        @endif

                        @if($order->explorerUrl())

                            <a href="{{ $order->explorerUrl() }}" target="_blank" class="text-xs text-primary font-medium hover:underline">{{ __('site.pay.view_explorer') }}</a>

                        @endif

                    </div>

                @endif



                <form action="{{ route('checkout.submit-tx', $order->order_number) }}" method="POST" data-turbo="false" class="space-y-4">

                    @csrf
                    @if(! empty($accessToken))
                        <input type="hidden" name="token" value="{{ $accessToken }}">
                    @endif

                    <div>

                        <label class="block text-sm font-medium text-primary-text mb-2">

                            {{ $order->payment_status === 'submitted' ? __('site.pay.update_tx_hash') : __('site.pay.tx_hash') }}

                        </label>

                        <input type="text" name="tx_hash" value="{{ old('tx_hash', $order->tx_hash) }}" required placeholder="{{ __('site.pay.tx_placeholder') }}" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm text-sm font-mono">

                        @error('tx_hash') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror

                    </div>

                    <button type="submit" class="btn-primary w-full justify-center py-3.5">

                        {{ $order->payment_status === 'submitted' ? __('site.pay.update_tx_btn') : __('site.pay.submit_tx_btn') }}

                    </button>

                </form>

            @endif

        </div>



        @auth

            <div class="text-center mb-4">

                <a href="{{ route('account.orders.show', $order) }}" class="text-sm text-primary hover:underline">{{ __('site.pay.track_order') }}</a>

            </div>

        @endauth



        <div class="text-center">

            <p class="text-xs text-secondary-text mb-2">{{ __('site.pay.need_help') }}</p>

            <x-contact-channels class="grid grid-cols-2 gap-2 max-w-md mx-auto" />

        </div>

    </div>

</div>

@endsection

