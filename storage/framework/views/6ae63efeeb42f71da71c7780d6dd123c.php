<?php $__env->startSection('title', __('site.account.orders_title')); ?>

<?php $__env->startSection('account_title', __('site.account.orders_title')); ?>
<?php $__env->startSection('account_description', __('site.account.orders_desc')); ?>

<?php $__env->startSection('account_content'); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.account.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/frontend/account/orders/index.blade.php ENDPATH**/ ?>