<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(\App\Models\Setting::get('site_name', config('app.name', 'Zheng Marketplace'))); ?> - Admin</title>

        <?php if($favicon = \App\Models\Setting::faviconUrl()): ?>
            <link rel="icon" href="<?php echo e(route('favicon')); ?>" type="<?php echo e(\App\Models\Setting::faviconMimeType()); ?>">
            <link rel="shortcut icon" href="<?php echo e(route('favicon')); ?>">
        <?php endif; ?>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="admin-layout font-sans text-primary-text bg-secondary-bg antialiased" x-data="{ sidebarOpen: false }">
        <div class="flex h-screen overflow-hidden">
            <!-- Sidebar -->
            <?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Main Content Area -->
            <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden">
                <!-- Page Content (Turbo Frame) -->
                <turbo-frame id="admin-content" data-turbo-action="advance" class="turbo-frame-shell grow block">
                    <span class="hidden" data-page-title="<?php echo e(config('app.name', 'Zheng Marketplace')); ?> - Admin"></span>

                    
                    <?php echo $__env->make('layouts.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <main class="w-full p-4 sm:p-6 lg:p-8">
                        <?php echo e($slot); ?>

                    </main>
                    <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </turbo-frame>
            </div>
        </div>
        <?php if (isset($component)) { $__componentOriginal190ce2be3250be3a2fbf776ae95e6ab0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal190ce2be3250be3a2fbf776ae95e6ab0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.quick-create-modals','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.quick-create-modals'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal190ce2be3250be3a2fbf776ae95e6ab0)): ?>
<?php $attributes = $__attributesOriginal190ce2be3250be3a2fbf776ae95e6ab0; ?>
<?php unset($__attributesOriginal190ce2be3250be3a2fbf776ae95e6ab0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal190ce2be3250be3a2fbf776ae95e6ab0)): ?>
<?php $component = $__componentOriginal190ce2be3250be3a2fbf776ae95e6ab0; ?>
<?php unset($__componentOriginal190ce2be3250be3a2fbf776ae95e6ab0); ?>
<?php endif; ?>
    </body>
</html>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/layouts/app.blade.php ENDPATH**/ ?>