@extends('frontend.account.layout')

@section('title', __('site.account.orders_title'))

@section('account_title', __('site.account.orders_title'))
@section('account_description', __('site.account.orders_desc'))

@section('account_content')
<div class="flex flex-wrap gap-2 mb-5">
    @php
        $filters = [
            '' => __('site.account.filter_all'),
            'awaiting_payment' => __('site.account.filter_awaiting'),
            'submitted' => __('site.account.filter_in_review'),
            'paid' => __('site.account.filter_paid'),
        ];
    @endphp
    @foreach($filters as $value => $label)
        <a href="{{ route('account.orders.index', $value ? ['status' => $value] : []) }}"
           class="px-3 py-1.5 rounded-full text-xs font-medium border transition {{ request('status', '') === $value ? 'bg-primary text-white border-primary' : 'bg-white text-secondary-text border-border hover:border-primary/40' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<div class="bg-white rounded-2xl border border-border shadow-sm">
    @if($orders->isEmpty())
        <div class="p-8 sm:p-10 text-center">
            <p class="text-secondary-text mb-4">{{ __('site.account.no_orders_filter') }}</p>
            <a href="{{ route('services.index') }}" class="btn-primary inline-flex">{{ __('site.cart.browse_services') }}</a>
        </div>
    @else
        <div class="divide-y divide-border">
            @foreach($orders as $order)
                @include('frontend.account.partials.order-row', ['order' => $order])
            @endforeach
        </div>
        @if($orders->hasPages())
            <div class="px-5 py-4 border-t border-border">
                {{ $orders->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
