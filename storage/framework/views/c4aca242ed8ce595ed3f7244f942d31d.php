<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                    <?php echo e(__('Hero Slides')); ?>

                </h2>
                <p class="mt-1 text-sm text-secondary-text">Manage the rotating banners on the homepage.</p>
            </div>
            <a href="<?php echo e(route('admin.hero-slides.create')); ?>" class="inline-flex justify-center px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm text-sm whitespace-nowrap">
                + Add Slide
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <?php if(session('success')): ?>
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline"><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
                <div class="relative h-52 bg-dark">
                    <?php if($slide->imageUrl()): ?>
                        <img src="<?php echo e($slide->imageUrl()); ?>" alt="" class="w-full h-full object-cover opacity-70">
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-dark via-dark/30 to-transparent"></div>
                    <div class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-semibold <?php echo e($slide->is_active ? 'bg-success text-white' : 'bg-gray-700 text-gray-200'); ?>">
                        <?php echo e($slide->is_active ? 'Visible' : 'Hidden'); ?>

                    </div>
                    <div class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-xs font-semibold bg-white/90 text-primary-text">
                        Order <?php echo e($slide->sort_order); ?>

                    </div>
                    <div class="absolute bottom-4 left-4 right-4">
                        <h3 class="font-heading font-bold text-xl text-white"><?php echo e($slide->title); ?></h3>
                        <?php if($slide->highlighted_text): ?>
                            <p class="font-heading font-bold text-xl text-primary"><?php echo e($slide->highlighted_text); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="p-5">
                    <p class="text-sm text-secondary-text min-h-10"><?php echo e($slide->description ?: 'No description.'); ?></p>
                    <div class="mt-5 pt-4 border-t border-border flex flex-wrap items-center justify-between gap-3">
                        <form action="<?php echo e(route('admin.hero-slides.toggle', $slide)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium border border-border hover:bg-gray-50 transition">
                                <span class="relative inline-flex h-4 w-7 rounded-full <?php echo e($slide->is_active ? 'bg-success' : 'bg-gray-300'); ?>">
                                    <span class="absolute top-0.5 h-3 w-3 rounded-full bg-white shadow transition-all <?php echo e($slide->is_active ? 'left-3.5' : 'left-0.5'); ?>"></span>
                                </span>
                                <?php echo e($slide->is_active ? 'Hide' : 'Show'); ?>

                            </button>
                        </form>

                        <div class="flex items-center gap-2">
                            <a href="<?php echo e(route('admin.hero-slides.edit', $slide)); ?>" class="px-3 py-2 text-sm font-medium text-primary bg-primary/10 rounded-lg hover:bg-primary/20 transition">Edit</a>
                            <form action="<?php echo e(route('admin.hero-slides.destroy', $slide)); ?>" method="POST" class="require-confirm" data-confirm-title="Delete hero slide?" data-confirm-text="This slide and its uploaded image will be permanently removed.">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="px-3 py-2 text-sm font-medium text-danger bg-danger/10 rounded-lg hover:bg-danger/20 transition">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="xl:col-span-2 bg-white rounded-xl border border-border p-12 text-center">
                <p class="text-secondary-text mb-4">No hero slides yet. The homepage will use its default fallback heading.</p>
                <a href="<?php echo e(route('admin.hero-slides.create')); ?>" class="inline-flex px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium text-sm">Add your first slide</a>
            </div>
        <?php endif; ?>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\admin\hero-slides\index.blade.php ENDPATH**/ ?>