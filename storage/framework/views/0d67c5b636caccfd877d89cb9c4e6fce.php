<?php ($user = auth()->user()); ?>

<aside class="hidden lg:block w-64 xl:w-72 flex-shrink-0">
    <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sticky top-24">
        <div class="flex items-center gap-3 pb-5 mb-5 border-b border-border">
            <?php if (isset($component)) { $__componentOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.user-avatar','data' => ['user' => $user,'size' => 'md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('user-avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user),'size' => 'md']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e)): ?>
<?php $attributes = $__attributesOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e; ?>
<?php unset($__attributesOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e)): ?>
<?php $component = $__componentOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e; ?>
<?php unset($__componentOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e); ?>
<?php endif; ?>
            <div class="min-w-0">
                <p class="font-semibold text-dark truncate"><?php echo e($user->name); ?></p>
                <p class="text-xs text-secondary-text truncate"><?php echo e($user->email); ?></p>
            </div>
        </div>

        <nav class="space-y-1" aria-label="<?php echo e(__('site.account.title')); ?>">
            <?php $__currentLoopData = $accountNavLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a
                    href="<?php echo e($link['route']); ?>"
                    <?php if(! ($link['turbo'] ?? true)): ?> data-turbo="false" <?php endif; ?>
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition <?php echo e($link['active'] ? 'bg-primary/10 text-primary' : 'text-secondary-text hover:bg-gray-50 hover:text-dark'); ?>"
                >
                    <span class="truncate"><?php echo e($link['label']); ?></span>
                    <?php if(! empty($link['badge'])): ?>
                        <span class="ml-auto text-[10px] font-bold bg-primary text-white rounded-full min-w-[1.25rem] h-5 px-1.5 flex items-center justify-center">
                            <?php echo e($link['badge'] > 9 ? '9+' : $link['badge']); ?>

                        </span>
                    <?php endif; ?>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>

        <div class="mt-4 pt-4 border-t border-border">
            <?php echo $__env->make('frontend.account.partials.logout-button', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</aside>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/frontend/account/partials/navigation-sidebar.blade.php ENDPATH**/ ?>