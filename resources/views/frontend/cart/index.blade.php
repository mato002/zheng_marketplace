@extends('layouts.public')

@section('title', __('site.cart.title'))
@section('meta_description', __('site.cart.subtitle'))
@section('robots', 'noindex, nofollow')

@section('content')
<div class="bg-white border-b border-border py-6 sm:py-8">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark">{{ __('site.cart.title') }}</h1>
        <p class="text-sm text-secondary-text mt-2">{{ __('site.cart.subtitle') }}</p>
    </div>
</div>

<div class="py-8 sm:py-12 bg-secondary-bg flex-grow">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($lines->isEmpty())
            <div class="bg-white rounded-2xl border border-border shadow-sm p-10 sm:p-14 text-center">
                <div class="w-16 h-16 bg-secondary-bg border border-border rounded-full flex items-center justify-center mx-auto mb-5">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h2 class="text-xl font-heading font-semibold text-dark mb-2">{{ __('site.cart.empty_title') }}</h2>
                <p class="text-secondary-text mb-6">{{ __('site.cart.empty_desc') }}</p>
                <a href="{{ route('services.index') }}" class="btn-primary inline-flex">{{ __('site.cart.browse_services') }}</a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
                <div class="lg:col-span-2 space-y-4">
                    @foreach($lines as $line)
                        @php $service = $line['service']; @endphp
                        <div class="bg-white rounded-2xl border border-border shadow-sm p-4 sm:p-5">
                            <div class="flex gap-4">
                                <a href="{{ route('services.show', $service->slug) }}" class="flex-shrink-0 w-20 h-20 sm:w-24 sm:h-24 rounded-xl overflow-hidden border border-border bg-gray-50">
                                    <x-service-card-media :service="$service" rounded="rounded-xl" class="w-full h-full" />
                                </a>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <a href="{{ route('services.show', $service->slug) }}" class="font-heading font-semibold text-dark hover:text-primary transition line-clamp-2">{{ $service->title }}</a>
                                            <p class="text-xs text-secondary-text mt-1">{{ $service->delivery_time }}</p>
                                        </div>
                                        <p class="font-heading font-bold text-dark flex-shrink-0">${{ number_format($line['line_total'], 2) }}</p>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-3 mt-4 pt-4 border-t border-border">
                                        <form action="{{ route('cart.update', $service) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <label class="text-xs text-secondary-text">{{ __('site.cart.qty') }}</label>
                                            <select name="quantity" onchange="this.form.requestSubmit()" class="form-select text-sm py-1.5 w-16">
                                                @for($i = 1; $i <= 10; $i++)
                                                    <option value="{{ $i }}" {{ $line['quantity'] == $i ? 'selected' : '' }}>{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </form>

                                        <form action="{{ route('cart.destroy', $service) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-medium text-danger hover:underline">{{ __('site.cart.remove') }}</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sm:p-6 sticky top-24">
                        <h2 class="font-heading font-semibold text-lg text-dark mb-4">{{ __('site.cart.order_summary') }}</h2>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between text-secondary-text">
                                <span>{{ __('site.cart.items') }} ({{ $lines->sum('quantity') }})</span>
                                <span>${{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-secondary-text">
                                <span>{{ __('site.cart.payment') }}</span>
                                <span>USDT</span>
                            </div>
                            <div class="border-t border-border pt-3 flex justify-between items-center">
                                <span class="font-semibold text-dark">{{ __('site.cart.total') }}</span>
                                <div class="text-right">
                                    <p class="text-2xl font-heading font-bold text-dark">${{ number_format($subtotal, 2) }}</p>
                                    <p class="text-xs text-secondary-text">≈ {{ number_format($subtotal, 2) }} USDT</p>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('checkout.create') }}" class="btn-primary w-full justify-center mt-6 py-3.5">
                            {{ __('site.cart.proceed_checkout') }}
                        </a>
                        <a href="{{ route('services.index') }}" class="block text-center text-sm text-secondary-text hover:text-primary mt-4 transition">{{ __('site.cart.continue_shopping') }}</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
