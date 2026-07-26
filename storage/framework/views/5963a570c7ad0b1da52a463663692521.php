<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'user' => null,
    'size' => 'md',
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
    'user' => null,
    'size' => 'md',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $user ??= auth()->user();
    $sizes = [
        'sm' => 'w-8 h-8 text-xs',
        'md' => 'w-10 h-10 text-sm',
        'lg' => 'w-16 h-16 text-xl',
        'xl' => 'w-24 h-24 text-3xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $avatarUrl = $user?->avatarUrl();
    $initial = $user?->avatarInitial() ?? '?';
?>

<?php if($avatarUrl): ?>
    <img
        src="<?php echo e($avatarUrl); ?>"
        alt="<?php echo e($user->name); ?>"
        <?php echo e($attributes->class([$sizeClass, 'rounded-full object-cover border border-border shrink-0'])); ?>

    >
<?php else: ?>
    <span <?php echo e($attributes->class([$sizeClass, 'rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold uppercase shrink-0'])); ?>>
        <?php echo e($initial); ?>

    </span>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\components\user-avatar.blade.php ENDPATH**/ ?>