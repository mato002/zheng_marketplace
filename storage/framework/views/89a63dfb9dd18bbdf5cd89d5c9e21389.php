<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'service',
    'mediaRounded' => 'rounded-t-2xl',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'service',
    'mediaRounded' => 'rounded-t-2xl',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $canPurchase = $service->price_type === 'fixed' && (float) $service->price > 0 && $service->status === 'active';
?>

<article <?php echo e($attributes->merge(['class' => 'product-card flex flex-col h-full group'])); ?>>
    <a href="<?php echo e(route('services.show', $service->slug)); ?>" class="block">
        <?php if (isset($component)) { $__componentOriginal42c839e2a9b958e1c882c712478fdb79 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal42c839e2a9b958e1c882c712478fdb79 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.service-card-media','data' => ['service' => $service,'rounded' => $mediaRounded]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('service-card-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['service' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($service),'rounded' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($mediaRounded)]); ?>
            <?php if($service->price_type === 'fixed'): ?>
                <div class="absolute top-3 left-3 bg-primary text-white font-bold px-2.5 py-1 rounded-lg text-xs shadow-brand">
                    $<?php echo e(number_format($service->price, 2)); ?>

                </div>
            <?php endif; ?>
            <?php if($service->is_featured): ?>
                <div class="absolute top-3 right-3 bg-warning text-white text-xs font-bold px-2 py-1 rounded uppercase tracking-wide shadow-sm">
                    Featured
                </div>
            <?php endif; ?>
            <?php if($service->isPayToDownload()): ?>
                <div class="absolute bottom-3 left-3 bg-dark/80 text-white text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wide">
                    Digital
                </div>
            <?php endif; ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal42c839e2a9b958e1c882c712478fdb79)): ?>
<?php $attributes = $__attributesOriginal42c839e2a9b958e1c882c712478fdb79; ?>
<?php unset($__attributesOriginal42c839e2a9b958e1c882c712478fdb79); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal42c839e2a9b958e1c882c712478fdb79)): ?>
<?php $component = $__componentOriginal42c839e2a9b958e1c882c712478fdb79; ?>
<?php unset($__componentOriginal42c839e2a9b958e1c882c712478fdb79); ?>
<?php endif; ?>
    </a>

    <div class="p-3 sm:p-5 flex flex-col flex-grow">
        <div class="flex items-center text-xs text-secondary-text mb-1.5 sm:mb-2.5 space-x-2">
            <?php if($service->country): ?>
                <span class="flex items-center text-dark font-medium truncate">
                    <svg class="w-3.5 h-3.5 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <?php echo e($service->country->name); ?>

                </span>
                <span class="text-gray-300">•</span>
            <?php endif; ?>
            <span class="truncate"><?php echo e($service->category->name ?? 'General'); ?></span>
        </div>

        <a href="<?php echo e(route('services.show', $service->slug)); ?>" class="block mb-1 sm:mb-2">
            <h3 class="font-heading font-semibold text-sm sm:text-lg text-primary-text line-clamp-2 group-hover:text-primary transition"><?php echo e($service->title); ?></h3>
        </a>

        <p class="text-xs sm:text-sm text-secondary-text line-clamp-2 mb-3 sm:mb-4 flex-grow hidden sm:block"><?php echo e($service->description); ?></p>

        <div class="mt-auto pt-3 sm:pt-4 border-t border-border space-y-2">
            <div class="text-[10px] sm:text-xs text-secondary-text flex items-center">
                <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1 sm:mr-1.5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="truncate"><?php echo e($service->delivery_time); ?></span>
            </div>

            <?php if($canPurchase): ?>
                <div class="flex gap-2">
                    <form action="<?php echo e(route('cart.store', $service)); ?>" method="POST" class="flex-1 min-w-0" data-turbo="false">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full flex items-center justify-center gap-1.5 bg-primary text-white py-2 sm:py-2.5 px-2 sm:px-3 rounded-lg sm:rounded-xl text-[11px] sm:text-sm font-medium hover:bg-primary-hover transition shadow-brand">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <span class="truncate">Add to Cart</span>
                        </button>
                    </form>
                    <a href="<?php echo e(route('services.show', $service->slug)); ?>" class="flex items-center justify-center px-2.5 sm:px-3 py-2 sm:py-2.5 rounded-lg sm:rounded-xl border border-border text-[11px] sm:text-sm font-medium text-secondary-text hover:text-primary hover:border-primary/40 transition whitespace-nowrap">
                        Details
                    </a>
                </div>
            <?php else: ?>
                <a href="<?php echo e(route('services.show', $service->slug)); ?>" class="flex items-center justify-center w-full py-2 sm:py-2.5 rounded-lg sm:rounded-xl border border-border text-xs sm:text-sm font-medium text-primary hover:border-primary/40 hover:bg-primary/5 transition">
                    View Details &rarr;
                </a>
            <?php endif; ?>
        </div>
    </div>
</article>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/components/service-listing-card.blade.php ENDPATH**/ ?>