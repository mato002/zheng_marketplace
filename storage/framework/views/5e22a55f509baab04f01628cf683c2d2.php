<?php $__env->startSection('title', __('site.account.order_title', ['number' => $order->order_number])); ?>
<?php $__env->startSection('robots', 'noindex, nofollow'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $statusStyles = [
        'awaiting_payment' => 'bg-warning/10 text-warning border-warning/20',
        'submitted' => 'bg-primary/10 text-primary border-primary/20',
        'confirmed' => 'bg-success/10 text-success border-success/20',
        'rejected' => 'bg-danger/10 text-danger border-danger/20',
    ];
    $isPaid = $order->isPaymentConfirmed();
?>

<div class="bg-white border-b border-border py-6 sm:py-8">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <a href="<?php echo e(route('account.orders.index')); ?>" class="inline-flex items-center text-sm text-secondary-text hover:text-primary mb-3 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            <?php echo e(__('site.account.back_to_orders')); ?>

        </a>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark"><?php echo e($order->order_number); ?></h1>
                <p class="text-sm text-secondary-text mt-1"><?php echo e(__('site.account.placed_at', ['date' => $order->created_at->format('M d, Y · H:i A')])); ?></p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold border <?php echo e($statusStyles[$order->payment_status] ?? 'bg-gray-100 text-secondary-text'); ?>">
                <?php echo e(__('site.pay.status.' . $order->payment_status)); ?>

            </span>
        </div>
    </div>
</div>

<div class="py-8 sm:py-12 bg-secondary-bg flex-grow">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            <?php echo $__env->make('frontend.account.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="flex-1 min-w-0 space-y-6">
                <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sm:p-6">
                    <h2 class="font-heading font-semibold text-lg text-dark mb-4"><?php echo e(__('site.account.order_items')); ?></h2>
                    <div class="divide-y divide-border">
                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-medium text-dark"><?php echo e($item->title); ?></p>
                                    <p class="text-xs text-secondary-text mt-1"><?php echo e(__('site.cart.qty')); ?> <?php echo e($item->quantity); ?> · $<?php echo e(number_format($item->unit_price, 2)); ?> <?php echo e(__('site.checkout.each')); ?></p>
                                    <?php if($item->service && $item->service->isPayToDownload()): ?>
                                        <span class="inline-flex mt-2 text-[10px] font-semibold uppercase tracking-wide text-primary bg-primary/10 px-2 py-0.5 rounded"><?php echo e(__('site.account.digital_download')); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex items-center gap-3">
                                    <p class="font-bold text-dark">$<?php echo e(number_format($item->subtotal, 2)); ?></p>
                                    <?php if($isPaid && $item->service?->hasDocument()): ?>
                                        <a href="<?php echo e(route('account.orders.download', [$order, $item->id ?: null])); ?>" class="text-xs font-medium bg-primary text-white px-3 py-1.5 rounded-lg hover:bg-primary-hover transition whitespace-nowrap">
                                            <?php echo e(__('site.account.download')); ?>

                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="border-t border-border mt-4 pt-4 flex justify-between items-end">
                        <span class="text-secondary-text"><?php echo e(__('site.cart.total')); ?></span>
                        <div class="text-right">
                            <p class="text-2xl font-heading font-bold text-dark">$<?php echo e(number_format($order->amount, 2)); ?></p>
                            <p class="text-xs text-secondary-text"><?php echo e(number_format((float) $order->payment_amount_usdt, 2)); ?> USDT</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sm:p-6">
                    <h2 class="font-heading font-semibold text-lg text-dark mb-4"><?php echo e(__('site.account.payment')); ?></h2>
                    <?php if($isPaid): ?>
                        <div class="rounded-xl bg-success/10 border border-success/20 p-4">
                            <p class="font-semibold text-success"><?php echo e(__('site.account.payment_confirmed')); ?></p>
                            <p class="text-sm text-secondary-text mt-1"><?php echo e(__('site.account.payment_confirmed_desc')); ?></p>
                            <?php if($order->paid_at): ?>
                                <p class="text-xs text-secondary-text mt-2"><?php echo e(__('site.account.paid_at', ['date' => $order->paid_at->format('M d, Y · H:i A')])); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between gap-3">
                                <span class="text-secondary-text"><?php echo e(__('site.pay.network')); ?></span>
                                <span class="font-medium text-dark"><?php echo e($network['label'] ?? $order->payment_network); ?></span>
                            </div>
                            <div class="flex justify-between gap-3">
                                <span class="text-secondary-text"><?php echo e(__('site.account.amount_due')); ?></span>
                                <span class="font-bold text-primary"><?php echo e(number_format((float) $order->payment_amount_usdt, 2)); ?> USDT</span>
                            </div>
                            <?php if($order->tx_hash): ?>
                                <div class="rounded-lg bg-primary/5 border border-primary/20 p-3 mt-3">
                                    <p class="text-xs text-secondary-text mb-1"><?php echo e(__('site.account.transaction_hash')); ?></p>
                                    <p class="font-mono text-xs break-all"><?php echo e($order->tx_hash); ?></p>
                                    <?php if($order->payment_status === 'submitted'): ?>
                                        <?php if($order->blockchain_verification_status === 'pending'): ?>
                                            <p class="text-xs text-primary mt-2"><?php echo e(__('site.pay.blockchain_verifying')); ?></p>
                                        <?php elseif($order->blockchain_verification_status === 'failed'): ?>
                                            <p class="text-xs text-danger mt-2"><?php echo e(__('site.pay.blockchain_failed')); ?></p>
                                        <?php elseif(in_array($order->blockchain_verification_status, ['skipped', 'unconfigured', null], true)): ?>
                                            <p class="text-xs text-secondary-text mt-2"><?php echo e(__('site.pay.blockchain_manual')); ?></p>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <a href="<?php echo e(route('checkout.pay', $order->order_number)); ?>" class="btn-primary inline-flex mt-5">
                            <?php echo e($order->payment_status === 'submitted' ? __('site.account.view_payment_status') : __('site.account.complete_payment')); ?>

                        </a>
                    <?php endif; ?>
                </div>

                <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sm:p-6">
                    <h2 class="font-heading font-semibold text-lg text-dark mb-4"><?php echo e(__('site.account.fulfillment')); ?></h2>
                    <p class="text-sm text-secondary-text mb-2"><?php echo e(__('site.account.order_status')); ?> <span class="font-medium text-dark"><?php echo e(trans()->has('site.account.status.' . $order->status) ? __('site.account.status.' . $order->status) : ucfirst(str_replace('_', ' ', $order->status))); ?></span></p>
                    <p class="text-sm text-secondary-text"><?php echo e(__('site.account.need_help')); ?></p>
                    <?php if (isset($component)) { $__componentOriginaldd77eb4e9a4085aaffcb79687a641e17 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldd77eb4e9a4085aaffcb79687a641e17 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.contact-channels','data' => ['class' => 'grid grid-cols-2 gap-2 mt-4 max-w-md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('contact-channels'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'grid grid-cols-2 gap-2 mt-4 max-w-md']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldd77eb4e9a4085aaffcb79687a641e17)): ?>
<?php $attributes = $__attributesOriginaldd77eb4e9a4085aaffcb79687a641e17; ?>
<?php unset($__attributesOriginaldd77eb4e9a4085aaffcb79687a641e17); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldd77eb4e9a4085aaffcb79687a641e17)): ?>
<?php $component = $__componentOriginaldd77eb4e9a4085aaffcb79687a641e17; ?>
<?php unset($__componentOriginaldd77eb4e9a4085aaffcb79687a641e17); ?>
<?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\frontend\account\orders\show.blade.php ENDPATH**/ ?>