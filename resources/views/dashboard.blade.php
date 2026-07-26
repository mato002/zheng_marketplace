<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-1">
            <h2 class="font-heading font-semibold text-xl sm:text-2xl text-primary-text leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <p class="text-xs sm:text-sm text-secondary-text">{{ now()->format('D, M j Y') }}</p>
        </div>
    </x-slot>

    @php
        $needsAttention = $paymentsToConfirm + $openTickets + $pendingModerationCount + $pendingReviewsCount + $openLeadsCount;
    @endphp

    {{-- Compact KPI grid: 2 cols on mobile, 4 on desktop --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-4 sm:mb-6">
        <a href="{{ route('admin.orders.index') }}" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition group">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-primary/10 text-primary shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">Revenue (month)</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight">${{ number_format($revenueThisMonth, 0) }}</h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate">${{ number_format($revenueAllTime, 0) }} all-time</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.orders.index', ['payment_status' => 'submitted']) }}" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-warning/10 text-warning shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">Payments due</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight">{{ number_format($paymentsToConfirm) }}</h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate">{{ $awaitingPayment }} awaiting pay</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.orders.index') }}" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-dark/10 text-dark shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">Orders</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight">{{ number_format($totalOrders) }}</h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate">All time</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.tickets.index') }}" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-danger/10 text-danger shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">Open tickets</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight">{{ number_format($openTickets) }}</h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate">Needs reply</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.services.index') }}" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-primary/10 text-primary shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">Services</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight">{{ number_format($totalServices) }}</h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate">{{ $activeServices }} active</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.buy-requests.index') }}" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-warning/10 text-warning shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 0a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">Buy requests</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight">{{ number_format($totalBuyRequests) }}</h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate">Listings</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.leads.index') }}" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-success/10 text-success shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">New leads</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight">{{ number_format($newLeadsCount) }}</h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate">{{ $openLeadsCount }} open · 7 days</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.reviews.index') }}" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-danger/10 text-danger shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">Reviews</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight">{{ number_format($pendingReviewsCount) }}</h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate">Pending approval</p>
                </div>
            </div>
        </a>
    </div>

    {{-- Attention strip --}}
    @if($needsAttention > 0)
        <div class="mb-4 sm:mb-6 rounded-xl border border-warning/30 bg-warning/5 px-3.5 py-3 sm:px-5 sm:py-3.5">
            <p class="text-xs sm:text-sm font-semibold text-primary-text mb-2">Needs attention</p>
            <div class="flex flex-wrap gap-2">
                @if($paymentsToConfirm > 0)
                    <a href="{{ route('admin.orders.index', ['payment_status' => 'submitted']) }}" class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-medium px-2.5 py-1.5 rounded-lg bg-white border border-border text-primary-text hover:border-primary transition">
                        {{ $paymentsToConfirm }} payment{{ $paymentsToConfirm === 1 ? '' : 's' }} to confirm
                    </a>
                @endif
                @if($openTickets > 0)
                    <a href="{{ route('admin.tickets.index') }}" class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-medium px-2.5 py-1.5 rounded-lg bg-white border border-border text-primary-text hover:border-primary transition">
                        {{ $openTickets }} open ticket{{ $openTickets === 1 ? '' : 's' }}
                    </a>
                @endif
                @if($openLeadsCount > 0)
                    <a href="{{ route('admin.leads.index') }}" class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-medium px-2.5 py-1.5 rounded-lg bg-white border border-border text-primary-text hover:border-primary transition">
                        {{ $openLeadsCount }} new lead{{ $openLeadsCount === 1 ? '' : 's' }}
                    </a>
                @endif
                @if($pendingModerationCount > 0)
                    <a href="{{ route('admin.moderation.index') }}" class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-medium px-2.5 py-1.5 rounded-lg bg-white border border-border text-primary-text hover:border-primary transition">
                        {{ $pendingModerationCount }} in moderation
                    </a>
                @endif
                @if($pendingReviewsCount > 0)
                    <a href="{{ route('admin.reviews.index') }}" class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-medium px-2.5 py-1.5 rounded-lg bg-white border border-border text-primary-text hover:border-primary transition">
                        {{ $pendingReviewsCount }} review{{ $pendingReviewsCount === 1 ? '' : 's' }}
                    </a>
                @endif
            </div>
        </div>
    @endif

    {{-- Activity workspaces --}}
    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden" x-data="{ tab: 'orders' }">
        <div class="px-3 sm:px-6 pt-3 sm:pt-4 border-b border-border overflow-x-auto">
            <nav class="-mb-px flex gap-4 sm:gap-6 min-w-max" aria-label="Dashboard activity">
                <button type="button" @click="tab = 'orders'"
                        :class="tab === 'orders' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text'"
                        class="whitespace-nowrap pb-3 px-0.5 border-b-2 font-medium text-xs sm:text-sm transition">
                    Recent Orders
                    <span class="ml-1 text-[10px] sm:text-xs text-secondary-text font-normal">({{ $recentOrders->count() }})</span>
                </button>
                <button type="button" @click="tab = 'leads'"
                        :class="tab === 'leads' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text'"
                        class="whitespace-nowrap pb-3 px-0.5 border-b-2 font-medium text-xs sm:text-sm transition">
                    Recent Leads
                    <span class="ml-1 text-[10px] sm:text-xs text-secondary-text font-normal">({{ $recentLeads->count() }})</span>
                </button>
                <button type="button" @click="tab = 'tickets'"
                        :class="tab === 'tickets' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text'"
                        class="whitespace-nowrap pb-3 px-0.5 border-b-2 font-medium text-xs sm:text-sm transition">
                    Tickets
                    <span class="ml-1 text-[10px] sm:text-xs text-secondary-text font-normal">({{ $recentTickets->count() }})</span>
                </button>
            </nav>
        </div>

        {{-- Orders --}}
        <div x-show="tab === 'orders'" x-cloak>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-secondary-text">
                    <thead class="text-[10px] sm:text-xs text-primary-text uppercase bg-gray-50">
                        <tr>
                            <th class="px-3 sm:px-6 py-2.5 sm:py-3">Order</th>
                            <th class="px-3 sm:px-6 py-2.5 sm:py-3">Buyer</th>
                            <th class="px-3 sm:px-6 py-2.5 sm:py-3">Amount</th>
                            <th class="px-3 sm:px-6 py-2.5 sm:py-3 hidden sm:table-cell">Payment</th>
                            <th class="px-3 sm:px-6 py-2.5 sm:py-3 text-right"> </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr class="border-b border-border hover:bg-gray-50 transition">
                                <td class="px-3 sm:px-6 py-3 font-medium text-primary-text text-xs sm:text-sm">
                                    {{ $order->order_number ?? '#'.$order->id }}
                                    <div class="text-[10px] text-secondary-text font-normal sm:hidden mt-0.5">
                                        {{ str_replace('_', ' ', $order->payment_status ?? 'n/a') }}
                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 text-xs sm:text-sm">
                                    <span class="line-clamp-1">{{ $order->customerName() }}</span>
                                </td>
                                <td class="px-3 sm:px-6 py-3 font-semibold text-primary-text text-xs sm:text-sm">${{ number_format($order->amount, 2) }}</td>
                                <td class="px-3 sm:px-6 py-3 hidden sm:table-cell">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide border
                                        {{ $order->payment_status === 'confirmed' ? 'bg-success/10 text-success border-success/20' : '' }}
                                        {{ $order->payment_status === 'submitted' ? 'bg-primary/10 text-primary border-primary/20' : '' }}
                                        {{ $order->payment_status === 'awaiting_payment' ? 'bg-warning/10 text-warning border-warning/20' : '' }}
                                        {{ $order->payment_status === 'rejected' ? 'bg-danger/10 text-danger border-danger/20' : '' }}
                                    ">{{ str_replace('_', ' ', $order->payment_status ?? 'n/a') }}</span>
                                </td>
                                <td class="px-3 sm:px-6 py-3 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-primary hover:underline text-xs sm:text-sm font-medium">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-secondary-text text-sm">No orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-3 sm:px-6 py-3 border-t border-border bg-gray-50/40 text-right">
                <a href="{{ route('admin.orders.index') }}" class="text-xs sm:text-sm font-medium text-primary hover:underline">View all orders →</a>
            </div>
        </div>

        {{-- Leads --}}
        <div x-show="tab === 'leads'" x-cloak>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-secondary-text">
                    <thead class="text-[10px] sm:text-xs text-primary-text uppercase bg-gray-50">
                        <tr>
                            <th class="px-3 sm:px-6 py-2.5 sm:py-3">Customer</th>
                            <th class="px-3 sm:px-6 py-2.5 sm:py-3 hidden sm:table-cell">Service</th>
                            <th class="px-3 sm:px-6 py-2.5 sm:py-3">Type</th>
                            <th class="px-3 sm:px-6 py-2.5 sm:py-3">Status</th>
                            <th class="px-3 sm:px-6 py-2.5 sm:py-3 text-right"> </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentLeads as $lead)
                            <tr class="border-b border-border hover:bg-gray-50 transition">
                                <td class="px-3 sm:px-6 py-3 font-medium text-primary-text text-xs sm:text-sm">
                                    {{ $lead->name ?? '—' }}
                                    <div class="text-[10px] text-secondary-text font-normal sm:hidden mt-0.5 line-clamp-1">
                                        {{ Str::limit($lead->service->title ?? 'General Inquiry', 28) }}
                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 hidden sm:table-cell text-xs sm:text-sm">{{ Str::limit($lead->service->title ?? 'General Inquiry', 30) }}</td>
                                <td class="px-3 sm:px-6 py-3">
                                    @php $inquiryType = $lead->inquiry_type ?? 'buy'; @endphp
                                    @if($inquiryType === 'buy')
                                        <span class="bg-primary/10 text-primary px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-medium">Buy</span>
                                    @else
                                        <span class="bg-warning/10 text-warning px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-medium">{{ ucfirst($inquiryType) }}</span>
                                    @endif
                                </td>
                                <td class="px-3 sm:px-6 py-3">
                                    @if(($lead->status ?? '') === 'new')
                                        <span class="bg-success/10 text-success px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-medium">New</span>
                                    @else
                                        <span class="bg-secondary-text/10 text-secondary-text px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-medium">{{ ucfirst($lead->status ?? '—') }}</span>
                                    @endif
                                </td>
                                <td class="px-3 sm:px-6 py-3 text-right">
                                    <a href="{{ route('admin.leads.show', $lead) }}" class="text-primary hover:underline text-xs sm:text-sm font-medium">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-secondary-text text-sm">No recent leads.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-3 sm:px-6 py-3 border-t border-border bg-gray-50/40 text-right">
                <a href="{{ route('admin.leads.index') }}" class="text-xs sm:text-sm font-medium text-primary hover:underline">View all leads →</a>
            </div>
        </div>

        {{-- Tickets --}}
        <div x-show="tab === 'tickets'" x-cloak>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-secondary-text">
                    <thead class="text-[10px] sm:text-xs text-primary-text uppercase bg-gray-50">
                        <tr>
                            <th class="px-3 sm:px-6 py-2.5 sm:py-3">Subject</th>
                            <th class="px-3 sm:px-6 py-2.5 sm:py-3 hidden sm:table-cell">User</th>
                            <th class="px-3 sm:px-6 py-2.5 sm:py-3">Priority</th>
                            <th class="px-3 sm:px-6 py-2.5 sm:py-3">Status</th>
                            <th class="px-3 sm:px-6 py-2.5 sm:py-3 text-right"> </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTickets as $ticket)
                            <tr class="border-b border-border hover:bg-gray-50 transition">
                                <td class="px-3 sm:px-6 py-3 font-medium text-primary-text text-xs sm:text-sm">
                                    <span class="line-clamp-1">{{ $ticket->subject }}</span>
                                    <div class="text-[10px] text-secondary-text font-normal sm:hidden mt-0.5">{{ $ticket->user->name ?? 'Guest' }}</div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 hidden sm:table-cell text-xs sm:text-sm">{{ $ticket->user->name ?? 'Guest' }}</td>
                                <td class="px-3 sm:px-6 py-3 capitalize text-xs sm:text-sm">{{ $ticket->priority }}</td>
                                <td class="px-3 sm:px-6 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-medium capitalize
                                        {{ in_array($ticket->status, ['open', 'in_progress']) ? 'bg-warning/10 text-warning' : 'bg-secondary-text/10 text-secondary-text' }}
                                    ">{{ str_replace('_', ' ', $ticket->status) }}</span>
                                </td>
                                <td class="px-3 sm:px-6 py-3 text-right">
                                    <a href="{{ route('admin.tickets.show', $ticket) }}" class="text-primary hover:underline text-xs sm:text-sm font-medium">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-secondary-text text-sm">No tickets yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-3 sm:px-6 py-3 border-t border-border bg-gray-50/40 text-right">
                <a href="{{ route('admin.tickets.index') }}" class="text-xs sm:text-sm font-medium text-primary hover:underline">View all tickets →</a>
            </div>
        </div>
    </div>
</x-app-layout>
