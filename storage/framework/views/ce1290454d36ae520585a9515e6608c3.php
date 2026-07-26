<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-1">
            <h2 class="font-heading font-semibold text-xl sm:text-2xl text-primary-text leading-tight">
                <?php echo e(__('Dashboard')); ?>

            </h2>
            <p class="text-xs sm:text-sm text-secondary-text"><?php echo e(now()->format('D, M j Y')); ?></p>
        </div>
     <?php $__env->endSlot(); ?>

    <?php
        $needsAttention = $paymentsToConfirm + $openTickets + $pendingModerationCount + $pendingReviewsCount + $openLeadsCount;
    ?>

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-4 sm:mb-6">
        <a href="<?php echo e(route('admin.orders.index')); ?>" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition group">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-primary/10 text-primary shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">Revenue (month)</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight">$<?php echo e(number_format($revenueThisMonth, 0)); ?></h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate">$<?php echo e(number_format($revenueAllTime, 0)); ?> all-time</p>
                </div>
            </div>
        </a>

        <a href="<?php echo e(route('admin.orders.index', ['payment_status' => 'submitted'])); ?>" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-warning/10 text-warning shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">Payments due</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight"><?php echo e(number_format($paymentsToConfirm)); ?></h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate"><?php echo e($awaitingPayment); ?> awaiting pay</p>
                </div>
            </div>
        </a>

        <a href="<?php echo e(route('admin.orders.index')); ?>" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-dark/10 text-dark shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">Orders</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight"><?php echo e(number_format($totalOrders)); ?></h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate">All time</p>
                </div>
            </div>
        </a>

        <a href="<?php echo e(route('admin.tickets.index')); ?>" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-danger/10 text-danger shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">Open tickets</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight"><?php echo e(number_format($openTickets)); ?></h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate">Needs reply</p>
                </div>
            </div>
        </a>

        <a href="<?php echo e(route('admin.services.index')); ?>" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-primary/10 text-primary shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">Services</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight"><?php echo e(number_format($totalServices)); ?></h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate"><?php echo e($activeServices); ?> active</p>
                </div>
            </div>
        </a>

        <a href="<?php echo e(route('admin.buy-requests.index')); ?>" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-warning/10 text-warning shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 0a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">Buy requests</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight"><?php echo e(number_format($totalBuyRequests)); ?></h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate">Listings</p>
                </div>
            </div>
        </a>

        <a href="<?php echo e(route('admin.leads.index')); ?>" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-success/10 text-success shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">New leads</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight"><?php echo e(number_format($newLeadsCount)); ?></h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate"><?php echo e($openLeadsCount); ?> open · 7 days</p>
                </div>
            </div>
        </a>

        <a href="<?php echo e(route('admin.reviews.index')); ?>" class="bg-white rounded-xl shadow-sm p-3.5 sm:p-5 border border-border hover:border-primary/40 transition">
            <div class="flex items-start gap-2.5 sm:gap-3">
                <div class="p-2 sm:p-2.5 rounded-lg bg-danger/10 text-danger shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-sm font-medium text-secondary-text truncate">Reviews</p>
                    <h3 class="text-lg sm:text-2xl font-bold text-primary-text leading-tight"><?php echo e(number_format($pendingReviewsCount)); ?></h3>
                    <p class="text-[10px] sm:text-xs text-secondary-text mt-0.5 truncate">Pending approval</p>
                </div>
            </div>
        </a>
    </div>

    
    <?php if($needsAttention > 0): ?>
        <div class="mb-4 sm:mb-6 rounded-xl border border-warning/30 bg-warning/5 px-3.5 py-3 sm:px-5 sm:py-3.5">
            <p class="text-xs sm:text-sm font-semibold text-primary-text mb-2">Needs attention</p>
            <div class="flex flex-wrap gap-2">
                <?php if($paymentsToConfirm > 0): ?>
                    <a href="<?php echo e(route('admin.orders.index', ['payment_status' => 'submitted'])); ?>" class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-medium px-2.5 py-1.5 rounded-lg bg-white border border-border text-primary-text hover:border-primary transition">
                        <?php echo e($paymentsToConfirm); ?> payment<?php echo e($paymentsToConfirm === 1 ? '' : 's'); ?> to confirm
                    </a>
                <?php endif; ?>
                <?php if($openTickets > 0): ?>
                    <a href="<?php echo e(route('admin.tickets.index')); ?>" class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-medium px-2.5 py-1.5 rounded-lg bg-white border border-border text-primary-text hover:border-primary transition">
                        <?php echo e($openTickets); ?> open ticket<?php echo e($openTickets === 1 ? '' : 's'); ?>

                    </a>
                <?php endif; ?>
                <?php if($openLeadsCount > 0): ?>
                    <a href="<?php echo e(route('admin.leads.index')); ?>" class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-medium px-2.5 py-1.5 rounded-lg bg-white border border-border text-primary-text hover:border-primary transition">
                        <?php echo e($openLeadsCount); ?> new lead<?php echo e($openLeadsCount === 1 ? '' : 's'); ?>

                    </a>
                <?php endif; ?>
                <?php if($pendingModerationCount > 0): ?>
                    <a href="<?php echo e(route('admin.moderation.index')); ?>" class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-medium px-2.5 py-1.5 rounded-lg bg-white border border-border text-primary-text hover:border-primary transition">
                        <?php echo e($pendingModerationCount); ?> in moderation
                    </a>
                <?php endif; ?>
                <?php if($pendingReviewsCount > 0): ?>
                    <a href="<?php echo e(route('admin.reviews.index')); ?>" class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-medium px-2.5 py-1.5 rounded-lg bg-white border border-border text-primary-text hover:border-primary transition">
                        <?php echo e($pendingReviewsCount); ?> review<?php echo e($pendingReviewsCount === 1 ? '' : 's'); ?>

                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    
    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden" x-data="{ tab: 'orders' }">
        <div class="px-3 sm:px-6 pt-3 sm:pt-4 border-b border-border overflow-x-auto">
            <nav class="-mb-px flex gap-4 sm:gap-6 min-w-max" aria-label="Dashboard activity">
                <button type="button" @click="tab = 'orders'"
                        :class="tab === 'orders' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text'"
                        class="whitespace-nowrap pb-3 px-0.5 border-b-2 font-medium text-xs sm:text-sm transition">
                    Recent Orders
                    <span class="ml-1 text-[10px] sm:text-xs text-secondary-text font-normal">(<?php echo e($recentOrders->count()); ?>)</span>
                </button>
                <button type="button" @click="tab = 'leads'"
                        :class="tab === 'leads' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text'"
                        class="whitespace-nowrap pb-3 px-0.5 border-b-2 font-medium text-xs sm:text-sm transition">
                    Recent Leads
                    <span class="ml-1 text-[10px] sm:text-xs text-secondary-text font-normal">(<?php echo e($recentLeads->count()); ?>)</span>
                </button>
                <button type="button" @click="tab = 'tickets'"
                        :class="tab === 'tickets' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text'"
                        class="whitespace-nowrap pb-3 px-0.5 border-b-2 font-medium text-xs sm:text-sm transition">
                    Tickets
                    <span class="ml-1 text-[10px] sm:text-xs text-secondary-text font-normal">(<?php echo e($recentTickets->count()); ?>)</span>
                </button>
            </nav>
        </div>

        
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
                        <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-border hover:bg-gray-50 transition">
                                <td class="px-3 sm:px-6 py-3 font-medium text-primary-text text-xs sm:text-sm">
                                    <?php echo e($order->order_number ?? '#'.$order->id); ?>

                                    <div class="text-[10px] text-secondary-text font-normal sm:hidden mt-0.5">
                                        <?php echo e(str_replace('_', ' ', $order->payment_status ?? 'n/a')); ?>

                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 text-xs sm:text-sm">
                                    <span class="line-clamp-1"><?php echo e($order->customerName()); ?></span>
                                </td>
                                <td class="px-3 sm:px-6 py-3 font-semibold text-primary-text text-xs sm:text-sm">$<?php echo e(number_format($order->amount, 2)); ?></td>
                                <td class="px-3 sm:px-6 py-3 hidden sm:table-cell">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide border
                                        <?php echo e($order->payment_status === 'confirmed' ? 'bg-success/10 text-success border-success/20' : ''); ?>

                                        <?php echo e($order->payment_status === 'submitted' ? 'bg-primary/10 text-primary border-primary/20' : ''); ?>

                                        <?php echo e($order->payment_status === 'awaiting_payment' ? 'bg-warning/10 text-warning border-warning/20' : ''); ?>

                                        <?php echo e($order->payment_status === 'rejected' ? 'bg-danger/10 text-danger border-danger/20' : ''); ?>

                                    "><?php echo e(str_replace('_', ' ', $order->payment_status ?? 'n/a')); ?></span>
                                </td>
                                <td class="px-3 sm:px-6 py-3 text-right">
                                    <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="text-primary hover:underline text-xs sm:text-sm font-medium">View</a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-secondary-text text-sm">No orders yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="px-3 sm:px-6 py-3 border-t border-border bg-gray-50/40 text-right">
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="text-xs sm:text-sm font-medium text-primary hover:underline">View all orders →</a>
            </div>
        </div>

        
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
                        <?php $__empty_1 = true; $__currentLoopData = $recentLeads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-border hover:bg-gray-50 transition">
                                <td class="px-3 sm:px-6 py-3 font-medium text-primary-text text-xs sm:text-sm">
                                    <?php echo e($lead->name ?? '—'); ?>

                                    <div class="text-[10px] text-secondary-text font-normal sm:hidden mt-0.5 line-clamp-1">
                                        <?php echo e(Str::limit($lead->service->title ?? 'General Inquiry', 28)); ?>

                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 hidden sm:table-cell text-xs sm:text-sm"><?php echo e(Str::limit($lead->service->title ?? 'General Inquiry', 30)); ?></td>
                                <td class="px-3 sm:px-6 py-3">
                                    <?php $inquiryType = $lead->inquiry_type ?? 'buy'; ?>
                                    <?php if($inquiryType === 'buy'): ?>
                                        <span class="bg-primary/10 text-primary px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-medium">Buy</span>
                                    <?php else: ?>
                                        <span class="bg-warning/10 text-warning px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-medium"><?php echo e(ucfirst($inquiryType)); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-3 sm:px-6 py-3">
                                    <?php if(($lead->status ?? '') === 'new'): ?>
                                        <span class="bg-success/10 text-success px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-medium">New</span>
                                    <?php else: ?>
                                        <span class="bg-secondary-text/10 text-secondary-text px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-medium"><?php echo e(ucfirst($lead->status ?? '—')); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-3 sm:px-6 py-3 text-right">
                                    <a href="<?php echo e(route('admin.leads.show', $lead)); ?>" class="text-primary hover:underline text-xs sm:text-sm font-medium">View</a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-secondary-text text-sm">No recent leads.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="px-3 sm:px-6 py-3 border-t border-border bg-gray-50/40 text-right">
                <a href="<?php echo e(route('admin.leads.index')); ?>" class="text-xs sm:text-sm font-medium text-primary hover:underline">View all leads →</a>
            </div>
        </div>

        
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
                        <?php $__empty_1 = true; $__currentLoopData = $recentTickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-border hover:bg-gray-50 transition">
                                <td class="px-3 sm:px-6 py-3 font-medium text-primary-text text-xs sm:text-sm">
                                    <span class="line-clamp-1"><?php echo e($ticket->subject); ?></span>
                                    <div class="text-[10px] text-secondary-text font-normal sm:hidden mt-0.5"><?php echo e($ticket->user->name ?? 'Guest'); ?></div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 hidden sm:table-cell text-xs sm:text-sm"><?php echo e($ticket->user->name ?? 'Guest'); ?></td>
                                <td class="px-3 sm:px-6 py-3 capitalize text-xs sm:text-sm"><?php echo e($ticket->priority); ?></td>
                                <td class="px-3 sm:px-6 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-medium capitalize
                                        <?php echo e(in_array($ticket->status, ['open', 'in_progress']) ? 'bg-warning/10 text-warning' : 'bg-secondary-text/10 text-secondary-text'); ?>

                                    "><?php echo e(str_replace('_', ' ', $ticket->status)); ?></span>
                                </td>
                                <td class="px-3 sm:px-6 py-3 text-right">
                                    <a href="<?php echo e(route('admin.tickets.show', $ticket)); ?>" class="text-primary hover:underline text-xs sm:text-sm font-medium">View</a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-secondary-text text-sm">No tickets yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="px-3 sm:px-6 py-3 border-t border-border bg-gray-50/40 text-right">
                <a href="<?php echo e(route('admin.tickets.index')); ?>" class="text-xs sm:text-sm font-medium text-primary hover:underline">View all tickets →</a>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\dashboard.blade.php ENDPATH**/ ?>