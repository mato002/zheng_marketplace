<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
            {{ __('Orders') }}
        </h2>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <x-admin.data-toolbar resource="orders" :paginator="$orders" placeholder="Search orders, customers or transactions..." />

    <x-admin.bulk-table resource="orders">
    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-secondary-text">
                <thead class="text-xs text-primary-text uppercase bg-gray-50 border-b border-border">
                    <tr>
                        <x-admin.bulk-check-all />
                        <th scope="col" class="px-6 py-4">Order</th>
                        <th scope="col" class="px-6 py-4">Buyer</th>
                        <th scope="col" class="px-6 py-4">Amount</th>
                        <th scope="col" class="px-6 py-4">Network</th>
                        <th scope="col" class="px-6 py-4">Payment</th>
                        <th scope="col" class="px-6 py-4">Status</th>
                        <th scope="col" class="px-6 py-4">Date</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr class="bg-white border-b border-border hover:bg-gray-50 transition">
                            <x-admin.bulk-check :id="$order->id" />
                            <td class="px-6 py-4 font-medium text-primary-text">
                                {{ $order->order_number ?? '#'.$order->id }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $order->customerName() }}
                                @if($order->customerEmail())
                                    <div class="text-xs text-secondary-text">{{ $order->customerEmail() }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-semibold text-primary-text">
                                ${{ number_format($order->amount, 2) }}
                                @if($order->payment_method === 'usdt')
                                    <div class="text-xs font-normal text-secondary-text">USDT</div>
                                @else
                                    <div class="text-xs font-normal text-secondary-text">{{ strtoupper($order->payment_currency ?? 'USD') }} · Paystack</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 uppercase text-xs font-medium">
                                {{ $order->payment_method === 'usdt' ? ($order->payment_network ?? '—') : 'Paystack' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide border
                                    {{ $order->payment_status === 'confirmed' ? 'bg-success/10 text-success border-success/20' : '' }}
                                    {{ $order->payment_status === 'submitted' ? 'bg-primary/10 text-primary border-primary/20' : '' }}
                                    {{ $order->payment_status === 'awaiting_payment' ? 'bg-warning/10 text-warning border-warning/20' : '' }}
                                    {{ $order->payment_status === 'rejected' ? 'bg-danger/10 text-danger border-danger/20' : '' }}
                                ">{{ str_replace('_', ' ', $order->payment_status ?? 'n/a') }}</span>
                            </td>
                            <td class="px-6 py-4 capitalize text-xs">{{ $order->status }}</td>
                            <td class="px-6 py-4">
                                {{ $order->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-primary hover:text-primary-hover font-medium">View Details</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center text-secondary-text">
                                No orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
    </x-admin.bulk-table>
</x-app-layout>
