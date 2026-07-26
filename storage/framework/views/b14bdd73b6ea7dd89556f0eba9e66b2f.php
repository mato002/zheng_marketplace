<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['active' => false]));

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

foreach (array_filter((['active' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
$classes = ($active ?? false)
    ? 'admin-nav-link flex items-center px-4 py-3 mx-0 rounded-lg text-sm font-heading font-medium text-white bg-primary transition duration-300'
    : 'admin-nav-link flex items-center px-4 py-3 mx-0 rounded-lg text-sm font-heading font-medium text-white/75 hover:text-white hover:bg-primary transition duration-300';
?>

<a <?php echo e($attributes->merge(['class' => $classes, 'data-turbo-frame' => 'admin-content'])); ?>>
    <?php echo e($slot); ?>

</a>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/components/admin-nav-link.blade.php ENDPATH**/ ?>