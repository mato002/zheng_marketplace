<?php if(session()->has('success')): ?>
    <div class="flash-message hidden" data-type="success" data-title="<?php echo e(__('site.flash.success')); ?>" data-message="<?php echo e(session('success')); ?>"></div>
<?php endif; ?>

<?php if(session()->has('error')): ?>
    <div class="flash-message hidden" data-type="error" data-title="<?php echo e(__('site.flash.error')); ?>" data-message="<?php echo e(session('error')); ?>"></div>
<?php endif; ?>

<?php if(session()->has('warning')): ?>
    <div class="flash-message hidden" data-type="warning" data-title="<?php echo e(__('site.flash.warning')); ?>" data-message="<?php echo e(session('warning')); ?>"></div>
<?php endif; ?>

<?php if(session()->has('info')): ?>
    <div class="flash-message hidden" data-type="info" data-title="<?php echo e(__('site.flash.info')); ?>" data-message="<?php echo e(session('info')); ?>"></div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/partials/flash.blade.php ENDPATH**/ ?>