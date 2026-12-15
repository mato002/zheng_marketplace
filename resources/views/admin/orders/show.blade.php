<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('admin.orders.index') }}" class="text-secondary-text hover:text-primary transition mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                {{ $order->order_number ?? ('Order #'.$order->id) }}
            </h2>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-border p-6">
                <h3 class="text-lg font-semibold text-primary-text mb-4 border-b border-border pb-2">Order Information</h3>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="block text-sm text-secondary-text">Date Created</span>
                        <span class="font-medium text-primary-text">{{ $order->created_at->format('M d, Y H:i A') }}</span>
                    </div>
                    <div>
                        <span class="block text-sm text-secondary-text">Amount</span>
                        <span class="font-bold text-primary-text text-lg">${{ number_format($order->amount, 2) }}</span>
                        @if($order->payment_amount_usdt)
                            <span class="block text-xs text-secondary-text">{{ number_format((float) $order->payment_amount_usdt, 2) }} USDT</span>
                        @endif
                    </div>
                    <div>
                        <span class="block text-sm text-secondary-text mb-1">Fulfillment Status</span>
                        <span class="bg-secondary-bg text-primary-text px-2.5 py-0.5 rounded-full text-xs font-medium border border-border capitalize">{{ $order->status }}</span>
                    </div>
                    <div>
                        <span class="block text-sm text-secondary-text mb-1">Payment Status</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium border capitalize
                            {{ $order->payment_status === 'confirmed' ? 'bg-success/10 text-success border-success/20' : '' }}
                            {{ $order->payment_status === 'submitted' ? 'bg-primary/10 text-primary border-primary/20' : '' }}
                            {{ $order->payment_status === 'awaiting_payment' ? 'bg-warning/10 text-warning border-warning/20' : '' }}
                            {{ $order->payment_status === 'rejected' ? 'bg-danger/10 text-danger border-danger/20' : '' }}
                        ">{{ str_replace('_', ' ', $order->payment_status ?? 'n/a') }}</span>
                    </div>
                </div>

                @if($order->dispute_reason)
                    <div class="mt-5 rounded-lg border border-danger/20 bg-danger/5 p-4">
                        <h4 class="font-semibold text-danger">Buyer dispute</h4>
                        <p class="mt-2 whitespace-pre-wrap text-sm text-primary-text">{{ $order->dispute_reason }}</p>
                        <p class="mt-2 text-xs text-secondary-text">Opened {{ $order->disputed_at?->format('M j, Y g:i a') ?? '—' }}@if($order->dispute_resolved_at) · Resolved {{ $order->dispute_resolved_at->format('M j, Y g:i a') }}@endif</p>
                    </div>
                @endif

                <div class="mt-6">
                    <span class="block text-sm text-secondary-text mb-2">Order Items</span>
                    @php $lineItems = $order->resolvedItems(); @endphp
                    @if($lineItems->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($lineItems as $item)
                                <div class="p-3 bg-gray-50 border border-border rounded-lg flex justify-between items-center gap-3">
                                    <div class="min-w-0">
                                        <span class="font-medium text-primary-text">{{ $item->title }}</span>
                                        <span class="block text-xs text-secondary-text mt-1">Qty {{ $item->quantity }} · ${{ number_format($item->unit_price, 2) }}</span>
                                        @if($item->service?->hasDocument())
                                            <span class="mt-1 inline-flex items-center text-xs text-secondary-text">Digital document attached</span>
                                        @endif
                                    </div>
                                    <div class="flex flex-col sm:flex-row gap-2 flex-shrink-0 items-end sm:items-center">
                                        <span class="font-semibold text-primary-text">${{ number_format($item->subtotal, 2) }}</span>
                                        @if($item->service?->hasDocument())
                                            <a href="{{ route('admin.orders.document.download', [$order, $item->id ?: null]) }}" class="text-xs font-medium bg-primary text-white px-3 py-1.5 rounded-lg hover:bg-primary-hover transition whitespace-nowrap">Download</a>
                                        @endif
                                        @if($item->service)
                                            <a href="{{ route('services.show', $item->service->slug) }}" target="_blank" class="text-primary hover:underline text-sm whitespace-nowrap">View</a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @elseif($order->service_id)
                        <div class="p-3 bg-gray-50 border border-border rounded-lg flex justify-between items-center gap-3">
                            <div class="min-w-0">
                                <span class="text-xs font-semibold text-primary uppercase tracking-wider block mb-1">Service</span>
                                <span class="font-medium text-primary-text">{{ $order->service->title }}</span>
                                @if($order->service?->hasDocument())
                                    <span class="mt-1 inline-flex items-center text-xs text-secondary-text">Digital document attached</span>
                                @endif
                            </div>
                            <div class="flex gap-2 items-center flex-shrink-0">
                                @if($order->service?->hasDocument())
                                    <a href="{{ route('admin.orders.document.download', $order) }}" class="text-xs font-medium bg-primary text-white px-3 py-1.5 rounded-lg hover:bg-primary-hover transition whitespace-nowrap">Download</a>
                                @endif
                                <a href="{{ route('services.show', $order->service->slug) }}" target="_blank" class="text-primary hover:underline text-sm whitespace-nowrap">View Service</a>
                            </div>
                        </div>
                    @else
                        <div class="text-sm text-secondary-text italic">No items linked.</div>
                    @endif
                </div>
            </div>

            @if($order->payment_method === 'usdt')
                <div class="bg-white rounded-xl shadow-sm border border-border p-6">
                    <h3 class="text-lg font-semibold text-primary-text mb-4 border-b border-border pb-2">USDT Payment</h3>
                    @php $network = $order->networkMeta(); @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm mb-5">
                        <div>
                            <span class="block text-secondary-text">Network</span>
                            <span class="font-medium text-primary-text">{{ $network['label'] ?? $order->payment_network }}</span>
                        </div>
                        <div>
                            <span class="block text-secondary-text">Expected amount</span>
                            <span class="font-medium text-primary-text">{{ number_format((float) $order->payment_amount_usdt, 2) }} USDT</span>
                        </div>
                        <div class="sm:col-span-2">
                            <span class="block text-secondary-text">Deposit address shown to buyer</span>
                            <span class="font-mono text-xs text-primary-text break-all">{{ $order->payment_address }}</span>
                        </div>
                        <div class="sm:col-span-2">
                            <span class="block text-secondary-text mb-1">Transaction hash</span>
                            @if($order->tx_hash)
                                <span class="font-mono text-xs text-primary-text break-all block mb-1">{{ $order->tx_hash }}</span>
                                @if($order->explorerUrl())
                                    <a href="{{ $order->explorerUrl() }}" target="_blank" class="text-primary text-xs font-medium hover:underline">Open in explorer →</a>
                                @endif
                            @else
                                <span class="text-secondary-text italic">Not submitted yet</span>
                            @endif
                        </div>
                        @if($order->payment_submitted_at)
                            <div>
                                <span class="block text-secondary-text">Submitted at</span>
                                <span class="font-medium text-primary-text">{{ $order->payment_submitted_at->format('M d, Y H:i') }}</span>
                            </div>
                        @endif
                        @if($order->paid_at)
                            <div>
                                <span class="block text-secondary-text">Confirmed at</span>
                                <span class="font-medium text-primary-text">{{ $order->paid_at->format('M d, Y H:i') }}</span>
                            </div>
                        @endif
                        @if($order->blockchain_verification_status)
                            <div class="sm:col-span-2 border-t border-border pt-4 mt-2">
                                <span class="block text-secondary-text mb-1">Blockchain verification</span>
                                @php
                                    $bcStyles = [
                                        'verified' => 'bg-success/10 text-success border-success/20',
                                        'pending' => 'bg-primary/10 text-primary border-primary/20',
                                        'failed' => 'bg-danger/10 text-danger border-danger/20',
                                        'skipped' => 'bg-gray-100 text-secondary-text border-border',
                                        'unconfigured' => 'bg-warning/10 text-warning border-warning/20',
                                    ];
                                    $bcStyle = $bcStyles[$order->blockchain_verification_status] ?? 'bg-gray-100 text-secondary-text border-border';
                                @endphp
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium border capitalize {{ $bcStyle }}">
                                    {{ str_replace('_', ' ', $order->blockchain_verification_status) }}
                                </span>
                                @if($order->blockchain_verification_message)
                                    <p class="text-xs text-secondary-text mt-2">{{ $order->blockchain_verification_message }}</p>
                                @endif
                                @if($order->blockchain_checked_at)
                                    <p class="text-xs text-secondary-text mt-1">Last checked: {{ $order->blockchain_checked_at->format('M d, Y H:i') }} ({{ $order->blockchain_check_attempts }} attempt(s))</p>
                                @endif
                            </div>
                        @endif
                    </div>

                    @if(in_array($order->payment_status, ['submitted', 'awaiting_payment', 'rejected'], true))
                        <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="space-y-3 border-t border-border pt-4 require-confirm" data-confirm-title="Update payment?" data-confirm-text="Confirm or reject this USDT payment carefully." data-confirm-button="Yes, continue" data-confirm-icon="question">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="{{ $order->status }}">
                            <div>
                                <x-input-label for="payment_note" :value="__('Note (optional)')" />
                                <input type="text" name="payment_note" id="payment_note" class="mt-1 w-full rounded-md border-border shadow-sm text-sm" placeholder="e.g. Verified on Tronscan">
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button type="submit" name="payment_action" value="confirm" class="px-4 py-2 bg-success text-white rounded-lg hover:opacity-90 transition font-medium text-sm">
                                    Confirm USDT Payment
                                </button>
                                <button type="submit" name="payment_action" value="reject" class="px-4 py-2 bg-danger text-white rounded-lg hover:opacity-90 transition font-medium text-sm">
                                    Reject / Ask Resubmit
                                </button>
                            </div>
                        </form>
                    @elseif($order->payment_status === 'confirmed')
                        <p class="text-sm text-success font-medium">Payment confirmed{{ $order->confirmedBy ? ' by '.$order->confirmedBy->name : '' }}.</p>
                        @if($order->payment_note)
                            <p class="text-xs text-secondary-text mt-1">{{ $order->payment_note }}</p>
                        @endif
                    @endif
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-border p-6">
                <h3 class="text-lg font-semibold text-primary-text mb-4 border-b border-border pb-2">Fulfillment Status</h3>
                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="require-confirm" data-confirm-title="Update order status?" data-confirm-text="This changes fulfillment status for the customer." data-confirm-button="Yes, update" data-confirm-icon="question">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <x-input-label for="status" :value="__('Update Order Status')" />
                        <select id="status" name="status" class="block mt-1 w-full md:w-1/2 border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            <option value="disputed" {{ $order->status == 'disputed' ? 'selected' : '' }}>Disputed</option>
                        </select>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                        Save Changes
                    </button>
                </form>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-border p-6">
                <h3 class="text-lg font-semibold text-primary-text mb-4 border-b border-border pb-2">Buyer</h3>
                <div class="font-medium text-primary-text">{{ $order->customerName() }}</div>
                @if($order->customerEmail())
                    <div class="text-sm text-secondary-text mt-1">{{ $order->customerEmail() }}</div>
                @endif
                @if($order->guest_telegram)
                    <div class="text-sm text-secondary-text mt-1">Telegram: {{ $order->guest_telegram }}</div>
                @endif
                @if($order->order_number)
                    <div class="mt-4 pt-4 border-t border-border/50 text-xs text-secondary-text">
                        Public pay link:
                        <a href="{{ route('checkout.pay', $order->order_number) }}" target="_blank" class="text-primary hover:underline break-all">{{ route('checkout.pay', $order->order_number) }}</a>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-border p-6">
                <h3 class="text-lg font-semibold text-primary-text mb-4 border-b border-border pb-2">Seller</h3>
                @if($order->seller)
                    <div class="font-medium text-primary-text">{{ $order->seller->name }}</div>
                    <div class="text-sm text-secondary-text mt-1">{{ $order->seller->email }}</div>
                @else
                    <div class="text-sm text-secondary-text italic">Platform</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
