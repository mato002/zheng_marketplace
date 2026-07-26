<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'buyRequest',
    'rounded' => 'rounded-t-xl sm:rounded-t-2xl',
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
    'buyRequest',
    'rounded' => 'rounded-t-xl sm:rounded-t-2xl',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $featuredUrl = \App\Support\StoredUpload::publicUrl($buyRequest->featured_image);
    $fallback = 'https://cdn-icons-png.flaticon.com/512/8172/8172776.png';
    $domain = $buyRequest->resolvedDomain();
    $logoUrl = $domain
        ? 'https://api.companyenrich.com/logo/' . ltrim($domain, '/')
        : null;
    $categoryUrl = \App\Support\StoredUpload::publicUrl($buyRequest->category?->image);
    $imageUrl = $featuredUrl ?: $logoUrl ?: $categoryUrl ?: $fallback;
?>

<div <?php echo e($attributes->merge(['class' => "relative aspect-[4/3] w-full overflow-hidden bg-gray-100 border-b border-border/50 {$rounded}"])); ?>>
    <img
        src="<?php echo e($imageUrl); ?>"
        alt="<?php echo e($buyRequest->title); ?>"
        class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
        loading="lazy"
        onerror="this.onerror=null; this.src='<?php echo e($fallback); ?>';"
    >
    <?php echo e($slot); ?>

</div>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\components\buy-request-card-media.blade.php ENDPATH**/ ?>