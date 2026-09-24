<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['service']));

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

foreach (array_filter((['service']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $featuredImageUrl = \App\Support\StoredUpload::publicUrl($service->featured_image);
    $serviceImage = $featuredImageUrl ?: $service->logo_url;
    $galleryMedia = collect();

    if ($featuredImageUrl) {
        $galleryMedia->push($featuredImageUrl);
    }

    foreach ($service->galleryImages as $galleryImage) {
        if ($galleryImageUrl = \App\Support\StoredUpload::publicUrl($galleryImage->image_path)) {
            $galleryMedia->push($galleryImageUrl);
        }
    }

    $galleryMedia = $galleryMedia->unique()->values()->take(3);
?>

<div x-data="{ open: false }" @keydown.escape.window="open = false">
    
    <button type="button" @click="open = true" class="text-xs sm:text-sm font-medium text-primary hover:underline">
        Quick View
    </button>

    
    <div x-show="open" x-cloak 
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">
        
        
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>
        
        
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4">
            
            
            <button type="button" @click="open = false" class="absolute top-4 right-4 z-10 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-gray-500 hover:text-gray-700 flex items-center justify-center shadow-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <div class="flex flex-col lg:flex-row">
                
                <div class="lg:w-1/2 p-6 lg:p-8">
                    <?php if($galleryMedia->isNotEmpty()): ?>
                        <div class="grid gap-3 <?php echo e($galleryMedia->count() === 1 ? 'grid-cols-1' : 'grid-cols-2'); ?>">
                            <?php $__currentLoopData = $galleryMedia; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imageUrl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <img src="<?php echo e($imageUrl); ?>" alt="<?php echo e($service->title); ?>" class="w-full aspect-[4/3] object-cover rounded-xl">
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="aspect-[4/3] bg-gray-100 rounded-xl flex items-center justify-center">
                            <?php if (isset($component)) { $__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand-logo','data' => ['service' => $service,'class' => 'w-20 h-20 object-contain']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['service' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($service),'class' => 'w-20 h-20 object-contain']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3)): ?>
<?php $attributes = $__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3; ?>
<?php unset($__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3)): ?>
<?php $component = $__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3; ?>
<?php unset($__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3); ?>
<?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                
                <div class="lg:w-1/2 p-6 lg:p-8 flex flex-col">
                    <div class="flex items-center gap-2 text-xs text-secondary-text mb-3">
                        <?php if($service->country): ?>
                            <span class="flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <?php echo e($service->country->name); ?>

                            </span>
                            <span class="text-gray-300">•</span>
                        <?php endif; ?>
                        <span><?php echo e($service->category->name ?? 'General'); ?></span>
                    </div>

                    <h3 class="text-xl font-heading font-bold text-primary-text mb-3"><?php echo e($service->title); ?></h3>

                    <div class="flex items-baseline gap-2 mb-4">
                        <?php if($service->price_type === 'fixed'): ?>
                            <span class="text-3xl font-heading font-bold text-primary">$<?php echo e(number_format($service->price, 2)); ?></span>
                        <?php else: ?>
                            <span class="text-xl font-heading font-bold text-primary"><?php echo e(__('site.services.contact_for_price')); ?></span>
                        <?php endif; ?>
                        <span class="text-sm text-secondary-text">• <?php echo e($service->delivery_time); ?></span>
                    </div>

                    <p class="text-sm text-secondary-text line-clamp-4 mb-6 flex-grow">
                        <?php echo e($service->description); ?>

                    </p>

                    <div class="space-y-3">
                        <a href="<?php echo e(route('services.show', $service->slug)); ?>" class="btn-primary w-full text-center">
                            <?php echo e(__('View Details')); ?>

                        </a>
                        <?php if($service->price_type === 'fixed' && $service->price > 0 && \App\Support\UsdtNetworks::paymentsEnabled()): ?>
                            <form action="<?php echo e(route('cart.store', $service)); ?>" method="POST" data-turbo="false">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full flex items-center justify-center gap-2 border border-border rounded-xl py-2.5 text-sm font-medium text-secondary-text hover:text-primary hover:border-primary/40 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    <?php echo e(__('Add to Cart')); ?>

                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/components/service-quick-view.blade.php ENDPATH**/ ?>