<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'service',
    'variant' => 'primary',
    'showBuyNow' => true,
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
    'variant' => 'primary',
    'showBuyNow' => true,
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
    $wishlisted = auth()->check()
        && \App\Models\Wishlist::where('user_id', auth()->id())->where('service_id', $service->id)->exists();
?>

<div <?php echo e($attributes->merge(['class' => 'space-y-2'])); ?>>
<?php if($canPurchase): ?>
    <div class="flex flex-col sm:flex-row gap-2">
        <form action="<?php echo e(route('cart.store', $service)); ?>" method="POST" class="flex-1" data-turbo="false">
            <?php echo csrf_field(); ?>
            <button type="submit" class="w-full flex items-center justify-center border border-primary text-primary bg-white py-2.5 sm:py-3.5 px-4 rounded-xl text-sm font-medium hover:bg-primary/5 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <?php echo e(__('site.purchase.add_to_cart')); ?>

            </button>
        </form>
        <?php if($showBuyNow): ?>
            <a href="<?php echo e(route('checkout.quick', $service)); ?>" class="flex-1 flex items-center justify-center bg-primary text-white py-2.5 sm:py-3.5 px-4 rounded-xl text-sm font-medium hover:bg-primary-hover transition shadow-brand">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <?php echo e(__('site.purchase.buy_now')); ?>

            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if(auth()->guard()->check()): ?>
    <?php if($wishlisted): ?>
        <form method="POST" action="<?php echo e(route('account.wishlist.destroy', $service)); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl border border-border text-sm text-secondary-text hover:bg-gray-50 transition">
                <?php echo e(__('site.purchase.remove_wishlist')); ?>

            </button>
        </form>
    <?php else: ?>
        <form method="POST" action="<?php echo e(route('account.wishlist.store', $service)); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl border border-border text-sm text-secondary-text hover:bg-gray-50 transition">
                <?php echo e(__('site.purchase.add_wishlist')); ?>

            </button>
        </form>
    <?php endif; ?>
<?php else: ?>
    <a href="<?php echo e(route('login')); ?>" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl border border-border text-sm text-secondary-text hover:bg-gray-50 transition">
        <?php echo e(__('site.purchase.add_wishlist')); ?>

    </a>
<?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\components\purchase-actions.blade.php ENDPATH**/ ?>