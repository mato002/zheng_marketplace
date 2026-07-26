

<?php $__env->startSection('title', __('site.account.tickets')); ?>

<?php $__env->startSection('account_title', __('site.account.tickets')); ?>
<?php $__env->startSection('account_description', __('site.account.tickets_desc')); ?>

<?php $__env->startSection('account_header_actions'); ?>
    <a href="<?php echo e(route('account.tickets.create')); ?>" class="btn-primary"><?php echo e(__('site.account.new_ticket')); ?></a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('account_content'); ?>
<div class="space-y-4">
    <?php $__empty_1 = true; $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(route('account.tickets.show', $ticket)); ?>" class="block bg-white rounded-2xl border border-border p-5 hover:border-primary/40 transition">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <p class="font-medium text-dark"><?php echo e($ticket->subject); ?></p>
                    <p class="text-xs text-secondary-text mt-1">#<?php echo e($ticket->id); ?> · <?php echo e($ticket->created_at->format('M d, Y')); ?></p>
                </div>
                <span class="text-xs font-semibold uppercase tracking-wide px-2.5 py-1 rounded-full bg-gray-100 text-secondary-text"><?php echo e($ticket->status); ?></span>
            </div>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="bg-white rounded-2xl border border-border p-8 text-center text-secondary-text">
            <?php echo e(__('site.account.no_tickets')); ?>

        </div>
    <?php endif; ?>

    <?php echo e($tickets->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.account.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/frontend/account/tickets/index.blade.php ENDPATH**/ ?>