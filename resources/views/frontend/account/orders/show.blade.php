@extends('frontend.account.layout')

@section('title', __('site.account.order_title', ['number' => $order->order_number]))

@php
    $statusStyles = [
        'awaiting_payment' => 'bg-warning/10 text-warning border-warning/20',
        'submitted' => 'bg-primary/10 text-primary border-primary/20',
        'confirmed' => 'bg-success/10 text-success border-success/20',
        'rejected' => 'bg-danger/10 text-danger border-danger/20',
    ];
    $isPaid = $order->isPaymentConfirmed();
@endphp

@section('account_breadcrumb')
    <a href="{{ route('account.orders.index') }}" class="inline-flex items-center text-sm text-secondary-text hover:text-primary transition">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        {{ __('site.account.back_to_orders') }}
    </a>
@endsection

@section('account_title', $order->order_number)
@section('account_description', __('site.account.placed_at', ['date' => $order->created_at->format('M d, Y · H:i A')]))

@section('account_header_actions')
    <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $statusStyles[$order->payment_status] ?? 'bg-gray-100 text-secondary-text' }}">
        {{ __('site.pay.status.' . $order->payment_status) }}
    </span>
@endsection

@section('account_content')
<div class="space-y-6">
    @if(session('success'))<div class="rounded-xl border border-success/20 bg-success/10 px-4 py-3 text-sm text-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="rounded-xl border border-danger/20 bg-danger/10 px-4 py-3 text-sm text-danger">{{ session('error') }}</div>@endif
    <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sm:p-6">
        <h2 class="font-heading font-semibold text-lg text-dark mb-4">{{ __('site.account.order_items') }}</h2>
        <div class="divide-y divide-border">
            @foreach($items as $item)
                <div class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-medium text-dark">{{ $item->title }}</p>
                        <p class="text-xs text-secondary-text mt-1">{{ __('site.cart.qty') }} {{ $item->quantity }} · ${{ number_format($item->unit_price, 2) }} {{ __('site.checkout.each') }}</p>
                        @if($item->service && $item->service->isPayToDownload())
                            <span class="inline-flex mt-2 text-[10px] font-semibold uppercase tracking-wide text-primary bg-primary/10 px-2 py-0.5 rounded">{{ __('site.account.digital_download') }}</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        <p class="font-bold text-dark">${{ number_format($item->subtotal, 2) }}</p>
                        @if($isPaid && $item->service?->hasDocument())
                            <a href="{{ route('account.orders.download', [$order, $item->id ?: null]) }}" class="text-xs font-medium bg-primary text-white px-3 py-1.5 rounded-lg hover:bg-primary-hover transition whitespace-nowrap">
                                {{ __('site.account.download') }}
                            </a>
                        @endif
                    </div>
                </div>
                @if(($item->fulfillment_status ?? null) === 'delivered')
                    <div class="mb-4 rounded-xl border border-primary/20 bg-primary/5 p-4">
                        <p class="font-semibold text-dark">Seller delivery</p>
                        @if($item->delivery_message)<p class="mt-2 whitespace-pre-wrap text-sm text-secondary-text">{{ $item->delivery_message }}</p>@endif
                        @if($item->delivery_file_path)
                            <a href="{{ route('checkout.delivery.download', [$order->order_number, $item->id]) }}" class="mt-3 inline-flex text-sm font-medium text-primary hover:underline">Download {{ $item->delivery_file_name ?: 'delivery file' }}</a>
                        @endif
                        <form method="POST" action="{{ route('account.orders.items.accept', [$order, $item]) }}" class="mt-3">@csrf<button class="rounded-lg bg-success px-4 py-2 text-sm font-semibold text-white">Accept delivery</button></form>
                    </div>
                @elseif(($item->fulfillment_status ?? null) === 'accepted')
                    <p class="mb-4 text-xs font-semibold text-success">Delivery accepted</p>
                @endif
            @endforeach
        </div>
        <div class="border-t border-border mt-4 pt-4 flex justify-between items-end">
            <span class="text-secondary-text">{{ __('site.cart.total') }}</span>
            <div class="text-right">
                <p class="text-2xl font-heading font-bold text-dark">${{ number_format($order->amount, 2) }}</p>
                <p class="text-xs text-secondary-text">{{ $order->payment_method === 'paystack' ? $order->payment_currency.' '.number_format((float) $order->amount, 2) : number_format((float) $order->payment_amount_usdt, 2).' USDT' }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sm:p-6">
        <h2 class="font-heading font-semibold text-lg text-dark mb-4">{{ __('site.account.payment') }}</h2>
        @if($isPaid)
            <div class="rounded-xl bg-success/10 border border-success/20 p-4">
                <p class="font-semibold text-success">{{ __('site.account.payment_confirmed') }}</p>
                <p class="text-sm text-secondary-text mt-1">{{ __('site.account.payment_confirmed_desc') }}</p>
                @if($order->paid_at)
                    <p class="text-xs text-secondary-text mt-2">{{ __('site.account.paid_at', ['date' => $order->paid_at->format('M d, Y · H:i A')]) }}</p>
                @endif
            </div>
        @else
            <div class="space-y-3 text-sm">
                <div class="flex justify-between gap-3">
                    <span class="text-secondary-text">{{ __('site.account.amount_due') }}</span>
                    <span class="font-bold text-primary">{{ $order->payment_method === 'paystack' ? $order->payment_currency.' '.number_format((float) $order->amount, 2) : number_format((float) $order->payment_amount_usdt, 2).' USDT' }}</span>
                </div>
                @if($order->payment_method === 'usdt')
                    <div class="flex justify-between gap-3"><span class="text-secondary-text">{{ __('site.pay.network') }}</span><span class="font-medium text-dark">{{ $network['label'] ?? $order->payment_network }}</span></div>
                @else
                    <p class="text-xs text-secondary-text">Complete checkout through Paystack. A return to this page alone does not count as payment confirmation.</p>
                @endif
                @if($order->tx_hash)
                    <div class="rounded-lg bg-primary/5 border border-primary/20 p-3 mt-3">
                        <p class="text-xs text-secondary-text mb-1">{{ __('site.account.transaction_hash') }}</p>
                        <p class="font-mono text-xs break-all">{{ $order->tx_hash }}</p>
                        @if($order->payment_status === 'submitted')
                            @if($order->blockchain_verification_status === 'pending')
                                <p class="text-xs text-primary mt-2">{{ __('site.pay.blockchain_verifying') }}</p>
                            @elseif($order->blockchain_verification_status === 'failed')
                                <p class="text-xs text-danger mt-2">{{ __('site.pay.blockchain_failed') }}</p>
                            @elseif(in_array($order->blockchain_verification_status, ['skipped', 'unconfigured', null], true))
                                <p class="text-xs text-secondary-text mt-2">{{ __('site.pay.blockchain_manual') }}</p>
                            @endif
                        @endif
                    </div>
                @endif
            </div>
            <a href="{{ $order->payUrl() }}" class="btn-primary inline-flex mt-5">
                {{ $order->payment_status === 'submitted' ? __('site.account.view_payment_status') : __('site.account.complete_payment') }}
            </a>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sm:p-6">
        <h2 class="font-heading font-semibold text-lg text-dark mb-4">{{ __('site.account.fulfillment') }}</h2>
        <p class="text-sm text-secondary-text mb-2">{{ __('site.account.order_status') }} <span class="font-medium text-dark">{{ trans()->has('site.account.status.' . $order->status) ? __('site.account.status.' . $order->status) : ucfirst(str_replace('_', ' ', $order->status)) }}</span></p>
        @if($order->status === 'disputed')
            <div class="mt-3 rounded-lg border border-danger/20 bg-danger/5 p-3 text-sm"><p class="font-semibold text-danger">Dispute under review</p><p class="mt-1 whitespace-pre-wrap text-secondary-text">{{ $order->dispute_reason }}</p></div>
        @elseif($isPaid && !in_array($order->status, ['completed', 'cancelled'], true))
            <form method="POST" action="{{ route('account.orders.dispute', $order) }}" class="mt-4 space-y-2">
                @csrf
                <label class="block text-sm font-medium">Report an issue<input name="dispute_reason" required minlength="10" maxlength="3000" class="form-input mt-1 w-full" placeholder="Explain what went wrong"></label>
                @error('dispute_reason')<p class="text-xs text-danger">{{ $message }}</p>@enderror
                <button class="rounded-lg border border-danger/30 px-4 py-2 text-sm font-semibold text-danger">Open dispute</button>
            </form>
        @endif
        <p class="text-sm text-secondary-text">{{ __('site.account.need_help') }}</p>
        <x-contact-channels class="grid grid-cols-2 gap-2 mt-4 max-w-md" />
    </div>
</div>
@endsection
