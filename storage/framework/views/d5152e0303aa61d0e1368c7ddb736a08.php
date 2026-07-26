<?php $__env->startSection('title', __('site.countries.title')); ?>
<?php $__env->startSection('meta_description', __('site.countries.page_desc')); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border-b border-border py-12">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-heading font-bold text-dark mb-4"><?php echo e(__('site.countries.title')); ?></h1>
        <p class="text-secondary-text max-w-3xl"><?php echo e(__('site.countries.page_desc')); ?></p>
    </div>
</div>

<div class="py-12 bg-secondary-bg">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6" data-reveal-stagger>
            <?php $__empty_1 = true; $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('countries.show', strtolower($country->iso_code))); ?>" class="group block bg-white border border-border rounded-xl p-4 flex items-center hover:shadow-md hover:border-primary/30 transition duration-300">
                    <img src="https://flagcdn.com/w80/<?php echo e(strtolower($country->iso_code)); ?>.png" 
                         alt="<?php echo e($country->name); ?>" 
                         class="w-10 h-7 object-cover rounded shadow-sm mr-3 border border-border">
                    <h3 class="font-medium text-primary-text group-hover:text-primary transition truncate"><?php echo e($country->name); ?></h3>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-full py-12 text-center text-secondary-text">
                    <?php echo e(__('site.countries.empty')); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\frontend\countries\index.blade.php ENDPATH**/ ?>