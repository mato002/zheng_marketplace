<?php $__env->startSection('title', $ticket->subject); ?>
<?php $__env->startSection('robots', 'noindex, nofollow'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border-b border-border py-6 sm:py-8">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <a href="<?php echo e(route('account.tickets.index')); ?>" class="inline-flex items-center text-sm text-secondary-text hover:text-primary mb-3 transition">
            ← <?php echo e(__('site.account.tickets')); ?>

        </a>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark"><?php echo e($ticket->subject); ?></h1>
            <span class="text-xs font-semibold uppercase tracking-wide px-2.5 py-1 rounded-full bg-gray-100 text-secondary-text"><?php echo e($ticket->status); ?></span>
        </div>
    </div>
</div>

<div class="py-8 sm:py-12 bg-secondary-bg flex-grow">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            <?php echo $__env->make('frontend.account.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="flex-1 min-w-0 space-y-6">
                <?php if(session('success')): ?>
                    <div class="bg-success/10 border border-success/20 text-success px-4 py-3 rounded-xl"><?php echo e(session('success')); ?></div>
                <?php endif; ?>

                <div class="bg-white rounded-2xl border border-border overflow-hidden">
                    <div class="p-5 sm:p-6 space-y-5 max-h-[560px] overflow-y-auto">
                        <?php $__currentLoopData = $ticket->messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex gap-3 <?php echo e($message->user_id === auth()->id() ? 'flex-row-reverse' : ''); ?>">
                                <div class="w-9 h-9 rounded-full bg-primary/10 flex items-center justify-center shrink-0 text-sm font-bold text-primary">
                                    <?php echo e(substr($message->user->name ?? '?', 0, 1)); ?>

                                </div>
                                <div class="max-w-[85%] <?php echo e($message->user_id === auth()->id() ? 'text-right' : ''); ?>">
                                    <p class="text-xs text-secondary-text mb-1"><?php echo e($message->user->name ?? 'Support'); ?> · <?php echo e($message->created_at->format('M d, H:i')); ?></p>
                                    <div class="inline-block text-left p-3 rounded-xl <?php echo e($message->user_id === auth()->id() ? 'bg-primary text-white' : 'bg-gray-100 text-dark'); ?>">
                                        <?php echo nl2br(e($message->message)); ?>

                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <?php if(! in_array($ticket->status, ['closed', 'resolved'], true)): ?>
                        <form method="POST" action="<?php echo e(route('account.tickets.reply', $ticket)); ?>" class="p-4 border-t border-border bg-gray-50">
                            <?php echo csrf_field(); ?>
                            <textarea name="message" rows="3" class="block w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm" required placeholder="<?php echo e(__('site.account.ticket_reply_placeholder')); ?>"></textarea>
                            <div class="mt-3 flex justify-end">
                                <button type="submit" class="btn-primary"><?php echo e(__('site.account.send_reply')); ?></button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\frontend\account\tickets\show.blade.php ENDPATH**/ ?>