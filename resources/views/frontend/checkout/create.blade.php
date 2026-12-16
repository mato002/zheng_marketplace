@extends('layouts.public')

@section('title', __('site.checkout.title'))
@section('meta_description', __('site.checkout.subtitle'))
@section('robots', 'noindex, nofollow')

@section('content')
@php($defaultPaymentMethod = $paystackEnabled ? 'paystack' : 'usdt')
<div class="bg-secondary-bg py-8 sm:py-12 border-b border-border">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-2">{{ __('site.checkout.title') }}</h1>
        <p class="text-secondary-text text-sm sm:text-base mb-8">{{ __('site.checkout.subtitle') }}</p>

        <ol class="mb-6 grid grid-cols-3 gap-2" aria-label="{{ __('site.checkout.progress_label') }}">
            @foreach([__('site.checkout.step_review'), __('site.checkout.step_details'), __('site.checkout.step_payment')] as $stepLabel)
                <li class="flex items-center gap-2 rounded-xl border {{ $loop->iteration === 2 ? 'border-primary bg-primary/5 text-primary' : ($loop->iteration < 2 ? 'border-success/20 bg-success/5 text-success' : 'border-border bg-white text-secondary-text') }} px-3 py-3 text-xs sm:text-sm">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $loop->iteration < 2 ? 'bg-success text-white' : ($loop->iteration === 2 ? 'bg-primary text-white' : 'bg-secondary-bg') }} text-xs font-bold" aria-hidden="true">{{ $loop->iteration < 2 ? '✓' : $loop->iteration }}</span>
                    <span class="font-medium leading-tight">{{ $stepLabel }}</span>
                </li>
            @endforeach
        </ol>

        <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sm:p-8 mb-6">
            <div class="mb-6 pb-5 border-b border-border space-y-3">
                <p class="text-xs uppercase tracking-wider text-secondary-text font-medium">{{ __('site.checkout.order_items') }} ({{ $lines->count() }})</p>
                @foreach($lines as $line)
                    <div class="flex justify-between items-start gap-4 text-sm">
                        <div class="min-w-0">
                            <p class="font-medium text-dark line-clamp-2">{{ $line['service']->title }}</p>
                            <p class="text-xs text-secondary-text mt-0.5">{{ __('site.cart.qty') }} {{ $line['quantity'] }} · ${{ number_format($line['service']->price, 2) }} {{ __('site.checkout.each') }}</p>
                        </div>
                        <p class="font-semibold text-dark whitespace-nowrap">${{ number_format($line['line_total'], 2) }}</p>
                    </div>
                @endforeach
                <div class="flex justify-between items-end pt-3 border-t border-border">
                    <span class="text-sm text-secondary-text">{{ __('site.checkout.total_due') }}</span>
                    <p class="text-2xl font-heading font-bold text-dark">${{ number_format($total, 2) }}</p>
                </div>
            </div>

            <form action="{{ route('checkout.store') }}" method="POST" x-data="{ paymentMethod: @js(old('payment_method', $defaultPaymentMethod)) }" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-primary-text mb-2">{{ __('site.checkout.your_name') }}</label>
                    <input type="text" name="guest_name" value="{{ old('guest_name', auth()->user()->name ?? '') }}" required class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm text-sm">
                    @error('guest_name') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-primary-text mb-2">{{ __('site.checkout.email') }}</label>
                    <input type="email" name="guest_email" value="{{ old('guest_email', auth()->user()->email ?? '') }}" required class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm text-sm">
                    @error('guest_email') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                    @guest<p class="text-xs text-secondary-text mt-1">{{ __('site.checkout.email_hint') }}</p>@endguest
                </div>
                <div>
                    <label class="block text-sm font-medium text-primary-text mb-2">{{ __('site.checkout.telegram') }} <span class="text-secondary-text font-normal">({{ __('site.checkout.optional') }})</span></label>
                    <input type="text" name="guest_telegram" value="{{ old('guest_telegram') }}" placeholder="@username" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm text-sm">
                    @error('guest_telegram') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <fieldset>
                    <legend class="block text-sm font-medium text-primary-text mb-3">{{ __('site.checkout.payment_method') }}</legend>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @if($paystackEnabled)
                            <label class="relative flex cursor-pointer rounded-xl border border-border p-3.5 hover:border-primary/40 transition has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                                <input type="radio" name="payment_method" value="paystack" x-model="paymentMethod" @checked(old('payment_method', $defaultPaymentMethod) === 'paystack') class="mt-1 text-primary focus:ring-primary" required>
                                <span class="ml-3"><span class="block text-sm font-semibold text-dark">Paystack</span><span class="block text-xs text-secondary-text">{{ __('site.checkout.paystack_desc') }}</span></span>
                            </label>
                        @endif
                        @if($networks !== [])
                            <label class="relative flex cursor-pointer rounded-xl border border-border p-3.5 hover:border-primary/40 transition has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                                <input type="radio" name="payment_method" value="usdt" x-model="paymentMethod" @checked(old('payment_method', $defaultPaymentMethod) === 'usdt') class="mt-1 text-primary focus:ring-primary" required>
                                <span class="ml-3"><span class="block text-sm font-semibold text-dark">USDT</span><span class="block text-xs text-secondary-text">{{ __('site.checkout.usdt_desc') }}</span></span>
                            </label>
                        @endif
                    </div>
                    @error('payment_method') <p class="text-danger text-xs mt-2">{{ $message }}</p> @enderror
                </fieldset>

                @if($networks !== [])
                    <div x-show="paymentMethod === 'usdt'" x-cloak>
                        <label class="block text-sm font-medium text-primary-text mb-3">{{ __('site.checkout.usdt_network') }}</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($networks as $key => $network)
                                <label class="relative flex cursor-pointer rounded-xl border border-border p-3.5 hover:border-primary/40 transition has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                                    <input type="radio" name="payment_network" value="{{ $key }}" class="mt-1 text-primary focus:ring-primary" {{ old('payment_network', $loop->first ? $key : '') === $key ? 'checked' : '' }} :required="paymentMethod === 'usdt'">
                                    <span class="ml-3"><span class="block text-sm font-semibold text-dark">{{ $network['short'] }}</span><span class="block text-xs text-secondary-text">{{ $network['chain'] }}</span></span>
                                </label>
                            @endforeach
                        </div>
                        @error('payment_network') <p class="text-danger text-xs mt-2">{{ $message }}</p> @enderror
                    </div>
                @endif

                <button type="submit" class="btn-primary w-full justify-center py-3.5 text-base">{{ __('site.checkout.place_order') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
