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
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center min-w-0">
                <a href="<?php echo e(route('admin.pages.index')); ?>" class="text-secondary-text hover:text-primary transition mr-4 flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div class="min-w-0">
                    <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight truncate">
                        <?php echo e($page->title); ?>

                    </h2>
                    <p class="text-sm text-secondary-text mt-0.5 font-mono">/p/<?php echo e($page->slug); ?></p>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <?php if($page->is_active): ?>
                    <span class="bg-success/10 text-success px-2.5 py-0.5 rounded-full text-xs font-medium border border-success/20">Published</span>
                <?php else: ?>
                    <span class="bg-secondary-text/10 text-secondary-text px-2.5 py-0.5 rounded-full text-xs font-medium border border-border">Hidden</span>
                <?php endif; ?>
                <?php if($page->is_active): ?>
                    <a href="<?php echo e($page->publicUrl()); ?>" target="_blank" class="px-3 py-2 text-sm font-medium text-secondary-text hover:text-primary border border-border rounded-lg hover:bg-gray-50 transition">Open public</a>
                <?php endif; ?>
                <a href="<?php echo e(route('admin.pages.edit', $page)); ?>" class="px-3 py-2 text-sm font-medium bg-primary text-white rounded-lg hover:bg-primary-hover transition">Edit</a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 max-w-6xl">
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-border p-6 sm:p-8">
            <h3 class="text-sm font-semibold text-secondary-text uppercase tracking-wider mb-4">Content preview</h3>
            <div class="prose prose-sm sm:prose max-w-none text-primary-text">
                <?php echo Str::markdown($page->content); ?>

            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-border p-6">
                <h3 class="text-sm font-semibold text-secondary-text uppercase tracking-wider mb-4">Details</h3>
                <dl class="space-y-4 text-sm">
                    <div>
                        <dt class="text-secondary-text">Status</dt>
                        <dd class="mt-1 font-medium text-primary-text"><?php echo e($page->is_active ? 'Published' : 'Hidden from website'); ?></dd>
                    </div>
                    <div>
                        <dt class="text-secondary-text">Slug</dt>
                        <dd class="mt-1 font-mono text-primary-text break-all"><?php echo e($page->slug); ?></dd>
                    </div>
                    <div>
                        <dt class="text-secondary-text">Created</dt>
                        <dd class="mt-1 font-medium text-primary-text"><?php echo e($page->created_at->format('M d, Y H:i')); ?></dd>
                    </div>
                    <div>
                        <dt class="text-secondary-text">Last updated</dt>
                        <dd class="mt-1 font-medium text-primary-text"><?php echo e($page->updated_at->format('M d, Y H:i')); ?></dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-border p-6">
                <h3 class="text-sm font-semibold text-secondary-text uppercase tracking-wider mb-4">Actions</h3>
                <div class="flex flex-col gap-2">
                    <a href="<?php echo e(route('admin.pages.edit', $page)); ?>" class="w-full text-center px-4 py-2.5 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium text-sm">Edit page</a>
                    <form action="<?php echo e(route('admin.pages.visibility', $page)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <button type="submit" class="w-full px-4 py-2.5 border rounded-lg transition font-medium text-sm <?php echo e($page->is_active ? 'border-warning/30 text-warning hover:bg-warning/10' : 'border-success/30 text-success hover:bg-success/10'); ?>">
                            <?php echo e($page->is_active ? 'Hide from website' : 'Publish on website'); ?>

                        </button>
                    </form>
                    <?php if($page->is_active): ?>
                        <a href="<?php echo e($page->publicUrl()); ?>" target="_blank" class="w-full text-center px-4 py-2.5 border border-border text-primary-text rounded-lg hover:bg-gray-50 transition font-medium text-sm">View on site</a>
                    <?php endif; ?>
                    <form action="<?php echo e(route('admin.pages.destroy', $page)); ?>" method="POST" class="require-confirm" data-confirm-title="Delete page?" data-confirm-text="“<?php echo e($page->title); ?>” will be permanently removed." data-confirm-button="Yes, delete">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="w-full px-4 py-2.5 border border-danger/30 text-danger rounded-lg hover:bg-danger/10 transition font-medium text-sm">Delete page</button>
                    </form>
                </div>
            </div>
        </div>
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
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\admin\pages\show.blade.php ENDPATH**/ ?>