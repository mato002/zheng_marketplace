<?php $__env->startSection('title', __('site.categories.title')); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border-b border-border py-12 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1622630998477-20aa696ecb05?q=80&w=2000&auto=format&fit=crop" class="w-full h-full object-cover opacity-10" alt="Background">
        <div class="absolute inset-0 bg-gradient-to-r from-white via-white/80 to-transparent"></div>
    </div>
    <div class="relative z-10 max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-heading font-bold text-dark mb-4"><?php echo e(__('site.categories.title')); ?></h1>
        <p class="text-secondary-text max-w-3xl"><?php echo e(__('site.categories.page_desc')); ?></p>
    </div>
</div>

<div class="py-12 bg-secondary-bg">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6" data-reveal-stagger>
            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('categories.show', $category->slug)); ?>" class="group block bg-white border border-border rounded-2xl p-6 text-center hover:shadow-md hover:border-primary/30 transition duration-300">
                    <?php if($categoryImageUrl = \App\Support\StoredUpload::publicUrl($category->image)): ?>
                        <img src="<?php echo e($categoryImageUrl); ?>" alt="<?php echo e($category->name); ?>" class="w-12 h-12 mx-auto mb-4 object-contain group-hover:scale-110 transition duration-300">
                    <?php else: ?>
                        <?php
                            $defaultIcons = [
                                'https://cdn-icons-png.flaticon.com/512/3501/3501061.png',
                                'https://cdn-icons-png.flaticon.com/512/2152/2152539.png',
                                'https://cdn-icons-png.flaticon.com/512/3260/3260867.png',
                                'https://cdn-icons-png.flaticon.com/512/5815/5815611.png',
                                'https://cdn-icons-png.flaticon.com/512/8172/8172776.png',
                                'https://cdn-icons-png.flaticon.com/512/2933/2933116.png'
                            ];
                            $randomIcon = $defaultIcons[$loop->index % count($defaultIcons)];
                        ?>
                        <div class="w-12 h-12 mx-auto mb-4 bg-primary/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition duration-300">
                            <img src="<?php echo e($randomIcon); ?>" alt="Icon" class="w-8 h-8 opacity-80">
                        </div>
                    <?php endif; ?>
                    <h3 class="font-medium text-primary-text"><?php echo e($category->name); ?></h3>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-full py-12 text-center text-secondary-text">
                    <?php echo e(__('site.categories.empty')); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\frontend\categories\index.blade.php ENDPATH**/ ?>