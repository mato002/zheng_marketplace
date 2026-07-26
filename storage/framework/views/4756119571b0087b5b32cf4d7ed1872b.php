<?php $__env->startSection('title', __('site.account.notifications')); ?>
<?php $__env->startSection('robots', 'noindex, nofollow'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border-b border-border py-6 sm:py-8">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark"><?php echo e(__('site.account.notifications')); ?></h1>
            <p class="text-sm text-secondary-text mt-2"><?php echo e(__('site.account.notifications_desc')); ?></p>
        </div>
        <?php if(auth()->user()->unreadNotifications->isNotEmpty()): ?>
            <form method="POST" action="<?php echo e(route('account.notifications.read-all')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="text-sm font-medium text-primary hover:underline"><?php echo e(__('site.account.mark_all_read')); ?></button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="py-8 sm:py-12 bg-secondary-bg flex-grow">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            <?php echo $__env->make('frontend.account.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="flex-1 min-w-0 space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <form method="POST" action="<?php echo e(route('account.notifications.read', $notification->id)); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full text-left bg-white rounded-2xl border <?php echo e($notification->read_at ? 'border-border' : 'border-primary/30 bg-primary/[0.02]'); ?> p-4 sm:p-5 hover:border-primary/40 transition">
                            <p class="font-medium text-dark"><?php echo e(data_get($notification->data, 'message', __('site.account.notification_default'))); ?></p>
                            <p class="text-xs text-secondary-text mt-1"><?php echo e($notification->created_at->diffForHumans()); ?></p>
                        </button>
                    </form>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="bg-white rounded-2xl border border-border p-8 text-center text-secondary-text">
                        <?php echo e(__('site.account.notifications_empty')); ?>

                    </div>
                <?php endif; ?>

                <?php echo e($notifications->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\frontend\account\notifications.blade.php ENDPATH**/ ?>