<?php $__env->startSection('title', __('site.account.orders_title')); ?>
<?php $__env->startSection('robots', 'noindex, nofollow'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border-b border-border py-6 sm:py-8">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark"><?php echo e(__('site.account.orders_title')); ?></h1>
        <p class="text-sm text-secondary-text mt-2"><?php echo e(__('site.account.orders_desc')); ?></p>
    </div>
</div>

<div class="py-8 sm:py-12 bg-secondary-bg flex-grow">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            <?php echo $__env->make('frontend.account.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap gap-2 mb-5">
                    <?php
                        $filters = [
                            '' => __('site.account.filter_all'),
                            'awaiting_payment' => __('site.account.filter_awaiting'),
                            'submitted' => __('site.account.filter_in_review'),
                            'paid' => __('site.account.filter_paid'),
                        ];
                    ?>
                    <?php $__currentLoopData = $filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('account.orders.index', $value ? ['status' => $value] : [])); ?>"
                           class="px-3 py-1.5 rounded-full text-xs font-medium border transition <?php echo e(request('status', '') === $value ? 'bg-primary text-white border-primary' : 'bg-white text-secondary-text border-border hover:border-primary/40'); ?>">
                            <?php echo e($label); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="bg-white rounded-2xl border border-border shadow-sm">
                    <?php if($orders->isEmpty()): ?>
                        <div class="p-8 sm:p-10 text-center">
                            <p class="text-secondary-text mb-4"><?php echo e(__('site.account.no_orders_filter')); ?></p>
                            <a href="<?php echo e(route('services.index')); ?>" class="btn-primary inline-flex"><?php echo e(__('site.cart.browse_services')); ?></a>
                        </div>
                    <?php else: ?>
                        <div class="divide-y divide-border">
                            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo $__env->make('frontend.account.partials.order-row', ['order' => $order], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php if($orders->hasPages()): ?>
                            <div class="px-5 py-4 border-t border-border">
                                <?php echo e($orders->links()); ?>

                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\frontend\account\orders\index.blade.php ENDPATH**/ ?>