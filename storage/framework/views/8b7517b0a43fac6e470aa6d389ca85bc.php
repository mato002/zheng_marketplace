<div class="mb-5 rounded-xl border border-primary/20 bg-primary/5 px-4 py-3 text-sm text-secondary-text">
    <p class="font-semibold text-primary-text"><?php echo e(__('Login security')); ?></p>
    <p class="mt-1">
        <?php echo e(__('Sign-in always requires your password plus a one-time email verification code. This cannot be turned off.')); ?>

    </p>
</div>

<?php echo $__env->make('profile.partials.active-sessions', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/profile/partials/security-overview.blade.php ENDPATH**/ ?>