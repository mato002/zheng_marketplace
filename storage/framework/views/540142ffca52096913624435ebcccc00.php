<?php $__env->startSection('robots', 'noindex, nofollow'); ?>

<?php $__env->startSection('content'); ?>
<?php ($accountNavLinks = \App\Support\AccountNavigation::links()); ?>
<div class="bg-white border-b border-border">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6">
        <div class="lg:hidden flex items-center gap-3 mb-4 pb-4 border-b border-border/70">
            <?php if (isset($component)) { $__componentOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.user-avatar','data' => ['user' => auth()->user(),'size' => 'md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('user-avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user()),'size' => 'md']); ?>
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
            <div class="min-w-0 flex-1">
                <p class="font-semibold text-dark truncate"><?php echo e(auth()->user()->name); ?></p>
                <p class="text-xs text-secondary-text truncate"><?php echo e(auth()->user()->email); ?></p>
            </div>
            <?php echo $__env->make('frontend.account.partials.logout-button', ['variant' => 'compact'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <?php if (! empty(trim($__env->yieldContent('account_breadcrumb')))): ?>
            <div class="mb-3">
                <?php echo $__env->yieldContent('account_breadcrumb'); ?>
            </div>
        <?php endif; ?>

        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-heading font-bold text-dark tracking-tight">
                    <?php echo $__env->yieldContent('account_title'); ?>
                </h1>
                <?php if (! empty(trim($__env->yieldContent('account_description')))): ?>
                    <p class="text-sm text-secondary-text mt-1.5 max-w-2xl"><?php echo $__env->yieldContent('account_description'); ?></p>
                <?php endif; ?>
            </div>

            <?php if (! empty(trim($__env->yieldContent('account_header_actions')))): ?>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <?php echo $__env->yieldContent('account_header_actions'); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php echo $__env->make('frontend.account.partials.navigation-mobile', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>

<div class="py-4 sm:py-6 lg:py-8 bg-secondary-bg flex-grow">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-5 lg:gap-8">
            <?php echo $__env->make('frontend.account.partials.navigation-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="flex-1 min-w-0">
                <?php echo $__env->yieldContent('account_content'); ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/frontend/account/layout.blade.php ENDPATH**/ ?>