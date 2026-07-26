<?php
    $mobileLinkClasses = fn (bool $active) => $active
        ? 'bg-primary text-white border-primary shadow-sm'
        : 'bg-white text-secondary-text border-border hover:border-primary/30 hover:text-dark';
?>

<nav class="lg:hidden border-t border-border bg-white sticky top-16 sm:top-20 z-40" aria-label="<?php echo e(__('site.account.title')); ?>">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex gap-2 overflow-x-auto hide-scrollbar py-3 -mx-1 px-1">
            <?php $__currentLoopData = $accountNavLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a
                    href="<?php echo e($link['route']); ?>"
                    <?php if(! ($link['turbo'] ?? true)): ?> data-turbo="false" <?php endif; ?>
                    class="relative inline-flex shrink-0 items-center gap-1.5 rounded-full border px-3.5 py-2 text-xs font-semibold whitespace-nowrap transition <?php echo e($mobileLinkClasses($link['active'])); ?>"
                >
                    <?php echo e($link['label']); ?>

                    <?php if(! empty($link['badge'])): ?>
                        <span class="min-w-[1.125rem] h-[1.125rem] px-1 rounded-full bg-danger text-white text-[10px] font-bold inline-flex items-center justify-center">
                            <?php echo e($link['badge'] > 9 ? '9+' : $link['badge']); ?>

                        </span>
                    <?php endif; ?>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</nav>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/frontend/account/partials/navigation-mobile.blade.php ENDPATH**/ ?>