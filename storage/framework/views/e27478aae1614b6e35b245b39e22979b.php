<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'service',
    'class' => 'w-12 h-12 object-contain mx-auto',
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
    'class' => 'w-12 h-12 object-contain mx-auto',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $fallback = 'https://cdn-icons-png.flaticon.com/512/8172/8172776.png';
    $src = $service->domain
        ? 'https://api.companyenrich.com/logo/' . ltrim($service->domain, '/')
        : $fallback;
?>

<img
    src="<?php echo e($src); ?>"
    alt="<?php echo e($service->title); ?> logo"
    <?php echo e($attributes->merge(['class' => $class])); ?>

    onerror="this.onerror=null; this.src='<?php echo e($fallback); ?>';"
>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\components\brand-logo.blade.php ENDPATH**/ ?>