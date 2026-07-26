<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'default', // default | light
    'imgClass' => 'h-8 w-8 sm:h-9 sm:w-9 flex-shrink-0 rounded object-cover',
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
    'variant' => 'default', // default | light
    'imgClass' => 'h-8 w-8 sm:h-9 sm:w-9 flex-shrink-0 rounded object-cover',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $siteName = \App\Models\Setting::get('site_name', 'Zheng Marketplace');
    $logoUrl = \App\Models\Setting::logoUrl();

    $defaultTextClass = $variant === 'light' ? 'text-white' : 'text-navy';
?>

<span <?php echo e($attributes->class(['inline-flex items-center gap-2 font-heading font-extrabold tracking-tight', $defaultTextClass])); ?>>
    <?php if($logoUrl): ?>
        <img src="<?php echo e($logoUrl); ?>" alt="" class="<?php echo e($imgClass); ?>">
    <?php endif; ?>
    <span class="leading-none">
        <?php echo e($siteName); ?>

    </span>
</span>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\components\site-logo.blade.php ENDPATH**/ ?>