<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['variant' => 'sidebar']));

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

foreach (array_filter((['variant' => 'sidebar']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<form method="POST" action="<?php echo e(route('logout')); ?>" data-turbo="false" <?php echo e($attributes->except('variant')); ?>>
    <?php echo csrf_field(); ?>
    <button
        type="submit"
        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
            'inline-flex items-center gap-2 text-sm font-medium transition',
            'w-full px-3 py-2.5 rounded-xl text-danger hover:bg-danger/5' => $variant === 'sidebar',
            'px-3 py-2 rounded-lg text-danger hover:bg-danger/5 border border-danger/20 shrink-0' => $variant === 'compact',
        ]); ?>"
    >
        <?php if($variant === 'sidebar'): ?>
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
        <?php endif; ?>
        <?php echo e($variant === 'compact' ? __('Log Out') : __('Log Out')); ?>

    </button>
</form>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/frontend/account/partials/logout-button.blade.php ENDPATH**/ ?>