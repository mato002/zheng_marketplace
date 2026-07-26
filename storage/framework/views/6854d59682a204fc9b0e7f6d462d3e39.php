<?php $__env->startSection('title', __('Profile')); ?>

<?php $__env->startSection('account_title', __('Profile')); ?>
<?php $__env->startSection('account_description', __('site.account.profile_desc')); ?>

<?php $__env->startSection('account_content'); ?>
<div class="space-y-6">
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

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="p-5 sm:p-6 bg-white border border-border shadow-sm rounded-2xl h-fit">
            <?php echo $__env->make('profile.partials.update-password-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <div class="p-5 sm:p-6 bg-white border border-danger/20 shadow-sm rounded-2xl h-fit">
            <?php echo $__env->make('profile.partials.delete-user-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.account.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/profile/edit.blade.php ENDPATH**/ ?>