@extends('layouts.public')

@section('title', 'Checkout')
@section('meta_description', 'Complete your order and pay with USDT.')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="bg-secondary-bg py-8 sm:py-12 border-b border-border">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-2">Checkout</h1>
        <p class="text-secondary-text text-sm sm:text-base mb-8">Confirm your details and USDT network. You'll receive the deposit address on the next step.</p>

        <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sm:p-8 mb-6">
            <div class="mb-6 pb-5 border-b border-border">
                <p class="text-xs uppercase tracking-wider text-secondary-text font-medium mb-3">Order items ({{ $lines->sum('quantity') }})</p>
                <div class="space-y-3">
                    @foreach($lines as $line)
                        <div class="flex items-start justify-between gap-4 text-sm">
                            <div class="min-w-0">
                                <p class="font-medium text-dark line-clamp-2">{{ $line['service']->title }}</p>
                                <p class="text-xs text-secondary-text mt-0.5">Qty {{ $line['quantity'] }} × ${{ number_format($line['service']->price, 2) }}</p>
                            </div>
                            <p class="font-semibold text-dark flex-shrink-0">${{ number_format($line['line_total'], 2) }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-between items-center mt-4 pt-4 border-t border-border">
                    <span class="font-semibold text-dark">Total</span>
                    <div class="text-right">
                        <p class="text-2xl font-heading font-bold text-dark">${{ number_format($subtotal, 2) }}</p>
                        <p class="text-xs text-secondary-text">≈ {{ number_format($subtotal, 2) }} USDT</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('cart.checkout.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-primary-text mb-2">Your Name</label>
                    <input type="text" name="guest_name" value="{{ old('guest_name', auth()->user()->name ?? '') }}" required class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm text-sm">
                    @error('guest_name') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-primary-text mb-2">Email</label>
                    <input type="email" name="guest_email" value="{{ old('guest_email', auth()->user()->email ?? '') }}" required class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm text-sm">
                    @error('guest_email') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                    <p class="text-xs text-secondary-text mt-1">We'll use this to send order updates and for guest order lookup.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-primary-text mb-2">Telegram <span class="text-secondary-text font-normal">(optional)</span></label>
                    <input type="text" name="guest_telegram" value="{{ old('guest_telegram') }}" placeholder="@username" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm text-sm">
                    @error('guest_telegram') <p class="text-danger text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-primary-text mb-3">USDT Network</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($networks as $key => $network)
                            <label class="relative flex cursor-pointer rounded-xl border border-border p-3.5 hover:border-primary/40 transition has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                                <input type="radio" name="payment_network" value="{{ $key }}" class="mt-1 text-primary focus:ring-primary" {{ old('payment_network', $loop->first ? $key : '') === $key ? 'checked' : '' }} required>
                                <span class="ml-3">
                                    <span class="block text-sm font-semibold text-dark">{{ $network['short'] }}</span>
                                    <span class="block text-xs text-secondary-text">{{ $network['chain'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_network') <p class="text-danger text-xs mt-2">{{ $message }}</p> @enderror
                    <p class="text-xs text-secondary-text mt-3">Send <strong>only USDT</strong> on the network you select. Wrong network = lost funds.</p>
                </div>

                <button type="submit" class="btn-primary w-full justify-center py-3.5 text-base">
                    Place Order & Continue to Payment
                </button>
            </form>
        </div>

        <div class="flex items-center justify-between text-sm">
            <a href="{{ route('cart.index') }}" class="text-secondary-text hover:text-primary transition">&larr; Back to cart</a>
            <a href="{{ route('orders.lookup') }}" class="text-secondary-text hover:text-primary transition">Track a guest order</a>
        </div>
    </div>
</div>
@endsection
