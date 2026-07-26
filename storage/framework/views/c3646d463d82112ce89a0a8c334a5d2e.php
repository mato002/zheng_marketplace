<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name',
    'filter',
    'selected' => null,
    'selectClass' => 'min-w-[130px] text-sm border-border rounded-lg focus:border-primary focus:ring-primary',
    'fullWidth' => false,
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
    'name',
    'filter',
    'selected' => null,
    'selectClass' => 'min-w-[130px] text-sm border-border rounded-lg focus:border-primary focus:ring-primary',
    'fullWidth' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $createType = $filter['quick_create'] ?? \App\Support\AdminQuickCreate::typeForField($name);
    $selectId = 'admin_filter_'.$name;
?>

<div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex items-stretch gap-1', 'w-full' => $fullWidth]); ?>">
    <select
        id="<?php echo e($selectId); ?>"
        name="<?php echo e($name); ?>"
        aria-label="<?php echo e($filter['label']); ?>"
        <?php if($createType): ?> data-quick-select="<?php echo e($createType); ?>" <?php endif; ?>
        class="<?php echo \Illuminate\Support\Arr::toCssClasses([$selectClass, 'w-full' => $fullWidth, 'min-w-0 flex-1' => $createType && ! $fullWidth]); ?>"
        <?php echo e($attributes); ?>

    >
        <option value="">All <?php echo e($filter['label']); ?></option>
        <?php $__currentLoopData = $filter['options']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($value); ?>" <?php if((string) ($selected ?? request($name)) === (string) $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <?php if($createType): ?>
        <button
            type="button"
            title="Add <?php echo e($createType); ?>"
            class="inline-flex items-center justify-center w-9 flex-shrink-0 rounded-lg border border-primary/30 bg-primary/5 text-primary hover:bg-primary hover:text-white transition"
            x-on:click.prevent="$store.quickCreate.open('<?php echo e($createType); ?>', '<?php echo e($selectId); ?>')"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </button>
    <?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\components\admin\entity-filter-select.blade.php ENDPATH**/ ?>