@extends('frontend.account.layout')

@section('title', __('site.account.title'))

@section('account_title', __('site.account.title'))
@section('account_description', __('site.account.welcome', ['name' => auth()->user()->name]))

@section('account_content')
<div class="space-y-6">
    @if(!auth()->user()->isSeller())
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-primary/20 bg-primary/5 p-5">
            <div><h2 class="font-semibold text-dark">Want to sell on Zheng Marketplace?</h2><p class="mt-1 text-sm text-secondary-text">Apply to create listings and manage your sales.</p></div>
            <a href="{{ route('seller.application.create') }}" class="btn-primary">{{ auth()->user()->sellerApplication?->status === 'approved' ? 'Open seller dashboard' : 'Apply to sell' }}</a>
        </div>
    @endif
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-xl border border-border p-4 sm:p-5">
            <p class="text-xs text-secondary-text uppercase tracking-wider">{{ __('site.account.total_orders') }}</p>
            <p class="text-2xl font-heading font-bold text-dark mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-border p-4 sm:p-5">
            <p class="text-xs text-secondary-text uppercase tracking-wider">{{ __('site.account.awaiting_payment') }}</p>
            <p class="text-2xl font-heading font-bold text-warning mt-1">{{ $stats['pending_payment'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-border p-4 sm:p-5">
            <p class="text-xs text-secondary-text uppercase tracking-wider">{{ __('site.account.in_review') }}</p>
            <p class="text-2xl font-heading font-bold text-primary mt-1">{{ $stats['in_review'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-border p-4 sm:p-5">
            <p class="text-xs text-secondary-text uppercase tracking-wider">{{ __('site.account.completed') }}</p>
            <p class="text-2xl font-heading font-bold text-success mt-1">{{ $stats['completed'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border shadow-sm">
        <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-border">
            <h2 class="font-heading font-semibold text-lg text-dark">{{ __('site.account.recent_orders') }}</h2>
            <a href="{{ route('account.orders.index') }}" class="text-sm font-medium text-primary hover:underline">{{ __('site.common.view_all') }}</a>
        </div>

        @if($orders->isEmpty())
            <div class="p-8 sm:p-10 text-center">
                <p class="text-secondary-text mb-4">{{ __('site.account.no_orders_yet') }}</p>
                <a href="{{ route('services.index') }}" class="btn-primary inline-flex">{{ __('site.cart.browse_services') }}</a>
            </div>
        @else
            <div class="divide-y divide-border">
                @foreach($orders as $order)
                    @include('frontend.account.partials.order-row', ['order' => $order])
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
