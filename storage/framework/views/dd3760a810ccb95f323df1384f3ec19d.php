

<?php $__env->startSection('title', __('site.cart.title')); ?>
<?php $__env->startSection('meta_description', __('site.cart.subtitle')); ?>
<?php $__env->startSection('robots', 'noindex, nofollow'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border-b border-border py-6 sm:py-8">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark"><?php echo e(__('site.cart.title')); ?></h1>
        <p class="text-sm text-secondary-text mt-2"><?php echo e(__('site.cart.subtitle')); ?></p>
    </div>
</div>

<div class="py-8 sm:py-12 bg-secondary-bg flex-grow">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if($lines->isEmpty()): ?>
            <div class="bg-white rounded-2xl border border-border shadow-sm p-10 sm:p-14 text-center">
                <div class="w-16 h-16 bg-secondary-bg border border-border rounded-full flex items-center justify-center mx-auto mb-5">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h2 class="text-xl font-heading font-semibold text-dark mb-2"><?php echo e(__('site.cart.empty_title')); ?></h2>
                <p class="text-secondary-text mb-6"><?php echo e(__('site.cart.empty_desc')); ?></p>
                <a href="<?php echo e(route('services.index')); ?>" class="btn-primary inline-flex"><?php echo e(__('site.cart.browse_services')); ?></a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
                <div class="lg:col-span-2 space-y-4">
                    <?php $__currentLoopData = $lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $service = $line['service']; ?>
                        <div class="bg-white rounded-2xl border border-border shadow-sm p-4 sm:p-5">
                            <div class="flex gap-4">
                                <a href="<?php echo e(route('services.show', $service->slug)); ?>" class="flex-shrink-0 w-20 h-20 sm:w-24 sm:h-24 rounded-xl overflow-hidden border border-border bg-gray-50">
                                    <?php if (isset($component)) { $__componentOriginal42c839e2a9b958e1c882c712478fdb79 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal42c839e2a9b958e1c882c712478fdb79 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.service-card-media','data' => ['service' => $service,'rounded' => 'rounded-xl','class' => 'w-full h-full']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('service-card-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['service' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($service),'rounded' => 'rounded-xl','class' => 'w-full h-full']); ?>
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
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <a href="<?php echo e(route('services.show', $service->slug)); ?>" class="font-heading font-semibold text-dark hover:text-primary transition line-clamp-2"><?php echo e($service->title); ?></a>
                                            <p class="text-xs text-secondary-text mt-1"><?php echo e($service->delivery_time); ?></p>
                                        </div>
                                        <p class="font-heading font-bold text-dark flex-shrink-0">$<?php echo e(number_format($line['line_total'], 2)); ?></p>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-3 mt-4 pt-4 border-t border-border">
                                        <form action="<?php echo e(route('cart.update', $service)); ?>" method="POST" class="flex items-center gap-2">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <label class="text-xs text-secondary-text"><?php echo e(__('site.cart.qty')); ?></label>
                                            <select name="quantity" onchange="this.form.requestSubmit()" class="form-select text-sm py-1.5 w-16">
                                                <?php for($i = 1; $i <= 10; $i++): ?>
                                                    <option value="<?php echo e($i); ?>" <?php echo e($line['quantity'] == $i ? 'selected' : ''); ?>><?php echo e($i); ?></option>
                                                <?php endfor; ?>
                                            </select>
                                        </form>

                                        <form action="<?php echo e(route('cart.destroy', $service)); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="text-xs font-medium text-danger hover:underline"><?php echo e(__('site.cart.remove')); ?></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sm:p-6 sticky top-24">
                        <h2 class="font-heading font-semibold text-lg text-dark mb-4"><?php echo e(__('site.cart.order_summary')); ?></h2>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between text-secondary-text">
                                <span><?php echo e(__('site.cart.items')); ?> (<?php echo e($lines->sum('quantity')); ?>)</span>
                                <span>$<?php echo e(number_format($subtotal, 2)); ?></span>
                            </div>
                            <div class="flex justify-between text-secondary-text">
                                <span><?php echo e(__('site.cart.payment')); ?></span>
                                <span>USDT</span>
                            </div>
                            <div class="border-t border-border pt-3 flex justify-between items-center">
                                <span class="font-semibold text-dark"><?php echo e(__('site.cart.total')); ?></span>
                                <div class="text-right">
                                    <p class="text-2xl font-heading font-bold text-dark">$<?php echo e(number_format($subtotal, 2)); ?></p>
                                    <p class="text-xs text-secondary-text">≈ <?php echo e(number_format($subtotal, 2)); ?> USDT</p>
                                </div>
                            </div>
                        </div>

                        <a href="<?php echo e(route('checkout.create')); ?>" class="btn-primary w-full justify-center mt-6 py-3.5">
                            <?php echo e(__('site.cart.proceed_checkout')); ?>
                        </a>
                        <a href="<?php echo e(route('services.index')); ?>" class="block text-center text-sm text-secondary-text hover:text-primary mt-4 transition"><?php echo e(__('site.cart.continue_shopping')); ?></a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\frontend\cart\index.blade.php ENDPATH**/ ?>