<?php $__env->startSection('title', __('Profile')); ?>
<?php $__env->startSection('robots', 'noindex, nofollow'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border-b border-border py-6 sm:py-8">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark"><?php echo e(__('Profile')); ?></h1>
        <p class="text-sm text-secondary-text mt-2"><?php echo e(__('site.account.profile_desc')); ?></p>
    </div>
</div>

<div class="py-8 sm:py-12 bg-secondary-bg flex-grow">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            <?php echo $__env->make('frontend.account.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="flex-1 min-w-0 space-y-6">
                <?php if(session('status') === 'profile-updated'): ?>
                    <div class="bg-success/10 border border-success/20 text-success px-4 py-3 rounded-xl" role="alert">
                        <?php echo e(__('Your profile has been updated.')); ?>

                    </div>
                <?php endif; ?>

                <div class="p-5 sm:p-6 bg-white border border-border shadow-sm rounded-2xl">
                    <?php echo $__env->make('profile.partials.update-profile-information-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <div class="p-5 sm:p-6 bg-white border border-border shadow-sm rounded-2xl">
                    <?php echo $__env->make('profile.partials.security-overview', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="p-5 sm:p-6 bg-white border border-border shadow-sm rounded-2xl h-fit">
                        <?php echo $__env->make('profile.partials.update-password-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>

                    <div class="p-5 sm:p-6 bg-white border border-danger/20 shadow-sm rounded-2xl h-fit">
                        <?php echo $__env->make('profile.partials.delete-user-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\profile\edit.blade.php ENDPATH**/ ?>