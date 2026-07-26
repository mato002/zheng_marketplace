<?php $__env->startSection('title', __('site.account.title')); ?>
<?php $__env->startSection('robots', 'noindex, nofollow'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border-b border-border py-6 sm:py-8">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark"><?php echo e(__('site.account.title')); ?></h1>
        <p class="text-sm text-secondary-text mt-2"><?php echo e(__('site.account.welcome', ['name' => auth()->user()->name])); ?></p>
    </div>
</div>

<div class="py-8 sm:py-12 bg-secondary-bg flex-grow">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            <?php echo $__env->make('frontend.account.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="flex-1 min-w-0 space-y-6">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    <div class="bg-white rounded-xl border border-border p-4 sm:p-5">
                        <p class="text-xs text-secondary-text uppercase tracking-wider"><?php echo e(__('site.account.total_orders')); ?></p>
                        <p class="text-2xl font-heading font-bold text-dark mt-1"><?php echo e($stats['total']); ?></p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-4 sm:p-5">
                        <p class="text-xs text-secondary-text uppercase tracking-wider"><?php echo e(__('site.account.awaiting_payment')); ?></p>
                        <p class="text-2xl font-heading font-bold text-warning mt-1"><?php echo e($stats['pending_payment']); ?></p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-4 sm:p-5">
                        <p class="text-xs text-secondary-text uppercase tracking-wider"><?php echo e(__('site.account.in_review')); ?></p>
                        <p class="text-2xl font-heading font-bold text-primary mt-1"><?php echo e($stats['in_review']); ?></p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-4 sm:p-5">
                        <p class="text-xs text-secondary-text uppercase tracking-wider"><?php echo e(__('site.account.completed')); ?></p>
                        <p class="text-2xl font-heading font-bold text-success mt-1"><?php echo e($stats['completed']); ?></p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-border shadow-sm">
                    <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-border">
                        <h2 class="font-heading font-semibold text-lg text-dark"><?php echo e(__('site.account.recent_orders')); ?></h2>
                        <a href="<?php echo e(route('account.orders.index')); ?>" class="text-sm font-medium text-primary hover:underline"><?php echo e(__('site.common.view_all')); ?></a>
                    </div>

                    <?php if($orders->isEmpty()): ?>
                        <div class="p-8 sm:p-10 text-center">
                            <p class="text-secondary-text mb-4"><?php echo e(__('site.account.no_orders_yet')); ?></p>
                            <a href="<?php echo e(route('services.index')); ?>" class="btn-primary inline-flex"><?php echo e(__('site.cart.browse_services')); ?></a>
                        </div>
                    <?php else: ?>
                        <div class="divide-y divide-border">
                            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo $__env->make('frontend.account.partials.order-row', ['order' => $order], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\frontend\account\dashboard.blade.php ENDPATH**/ ?>