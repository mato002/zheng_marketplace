<?php $__env->startSection('title', $category->meta_title ?: ($category->name . ' Services')); ?>
<?php $__env->startSection('meta_description', $category->meta_description ?: Str::limit(strip_tags($category->description ?? ''), 160) ?: 'Browse ' . $category->name . ' services on Zheng Marketplace.'); ?>
<?php $__env->startSection('robots', $services->total() > 0 ? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' : 'noindex, follow'); ?>

<?php $__env->startPush('structured_data'); ?>
<script type="application/ld+json">
<?php echo json_encode([
    '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'CollectionPage',
            'name' => $category->name . ' Services',
            'description' => $category->meta_description ?: $category->description,
            'url' => route('categories.show', $category->slug),
            'mainEntity' => [
                '@type' => 'ItemList',
                'numberOfItems' => $services->total(),
                'itemListElement' => $services->getCollection()->values()->map(fn ($service, $index) => [
                    '@type' => 'ListItem',
                    'position' => ($services->firstItem() ?? 1) + $index,
                    'url' => route('services.show', $service->slug),
                    'name' => $service->title,
                ])->all(),
            ],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Categories', 'item' => route('categories.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $category->name, 'item' => route('categories.show', $category->slug)],
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>

</script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border-b border-border py-8 sm:py-12">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
        <?php if($categoryImageUrl = \App\Support\StoredUpload::publicUrl($category->image)): ?>
            <img src="<?php echo e($categoryImageUrl); ?>" alt="<?php echo e($category->name); ?>" class="w-16 h-16 mr-6 object-contain hidden sm:block">
        <?php else: ?>
            <div class="w-16 h-16 bg-primary/10 text-primary rounded-xl flex items-center justify-center mr-6 hidden sm:flex">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            </div>
        <?php endif; ?>
        
        <div>
            <!-- Breadcrumbs (scrollable on mobile) -->
            <nav class="mb-2 overflow-x-auto hide-scrollbar">
                <ol class="flex items-center text-xs sm:text-sm text-secondary-text whitespace-nowrap">
                    <li><a href="<?php echo e(route('home')); ?>" class="hover:text-primary transition"><?php echo e(__('site.nav.home')); ?></a></li>
                    <li><span class="mx-1.5 sm:mx-2">/</span></li>
                    <li><a href="<?php echo e(route('categories.index')); ?>" class="hover:text-primary transition"><?php echo e(__('site.nav.categories')); ?></a></li>
                    <li><span class="mx-1.5 sm:mx-2">/</span></li>
                    <li class="text-primary-text font-medium truncate max-w-[160px] sm:max-w-xs"><?php echo e($category->name); ?></li>
                </ol>
            </nav>
            
            <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-2">
                <?php echo e(str_ends_with(strtolower($category->name), 'services') ? $category->name : $category->name . ' ' . __('site.categories.services_suffix')); ?>

            </h1>
            <?php if($category->description): ?>
                <p class="text-sm sm:text-base text-secondary-text max-w-2xl"><?php echo e($category->description); ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="py-8 sm:py-12 bg-secondary-bg flex-grow">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-6" data-reveal-stagger>
            <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php if (isset($component)) { $__componentOriginal004663b1dd80b24a32c7445e68e28fc7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal004663b1dd80b24a32c7445e68e28fc7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.service-listing-card','data' => ['service' => $service,'mediaRounded' => 'rounded-none']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('service-listing-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['service' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($service),'media-rounded' => 'rounded-none']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal004663b1dd80b24a32c7445e68e28fc7)): ?>
<?php $attributes = $__attributesOriginal004663b1dd80b24a32c7445e68e28fc7; ?>
<?php unset($__attributesOriginal004663b1dd80b24a32c7445e68e28fc7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal004663b1dd80b24a32c7445e68e28fc7)): ?>
<?php $component = $__componentOriginal004663b1dd80b24a32c7445e68e28fc7; ?>
<?php unset($__componentOriginal004663b1dd80b24a32c7445e68e28fc7); ?>
<?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-full py-16 text-center">
                    <div class="w-16 h-16 bg-white border border-border rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <h3 class="text-lg font-medium text-primary-text mb-1"><?php echo e(__('site.categories.empty_category')); ?></h3>
                    <p class="text-secondary-text"><?php echo e(__('site.categories.check_back')); ?></p>
                </div>
            <?php endif; ?>
        </div>

        <?php if($services->hasPages()): ?>
            <div class="mt-12">
                <?php echo e($services->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\frontend\categories\show.blade.php ENDPATH**/ ?>