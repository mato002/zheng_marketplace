@php
    $itemCount = $order->resolvedItems()->count();
    $firstItem = $order->resolvedItems()->first();
    $statusStyles = [
        'awaiting_payment' => 'bg-warning/10 text-warning border-warning/20',
        'submitted' => 'bg-primary/10 text-primary border-primary/20',
        'confirmed' => 'bg-success/10 text-success border-success/20',
        'rejected' => 'bg-danger/10 text-danger border-danger/20',
    ];
@endphp
<a href="{{ route('account.orders.show', $order) }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-5 sm:px-6 py-4 hover:bg-gray-50 transition">
    <div class="min-w-0">
        <div class="flex items-center gap-2 mb-1">
            <span class="font-mono text-xs text-secondary-text">{{ $order->order_number }}</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $statusStyles[$order->payment_status] ?? 'bg-gray-100 text-secondary-text' }}">
                {{ __('site.pay.status.' . $order->payment_status) }}
            </span>
        </div>
        <p class="font-medium text-dark truncate">
            @if($itemCount > 1)
                {{ $firstItem->title ?? __('site.common.order') }} {{ __('site.account.items_more', ['count' => $itemCount - 1]) }}
            @else
                {{ $firstItem->title ?? $order->service?->title ?? __('site.common.order') }}
            @endif
        </p>
        <p class="text-xs text-secondary-text mt-1">{{ $order->created_at->format('M d, Y · H:i') }}</p>
    </div>
    <div class="flex items-center gap-3 flex-shrink-0">
        <div class="text-right">
            <p class="font-bold text-dark">${{ number_format($order->amount, 2) }}</p>
            <p class="text-[10px] text-secondary-text uppercase tracking-wide">{{ trans()->has('site.account.status.' . $order->status) ? __('site.account.status.' . $order->status) : ucfirst($order->status) }}</p>
        </div>
        <svg class="w-4 h-4 text-gray-400 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
    </div>
</a>
