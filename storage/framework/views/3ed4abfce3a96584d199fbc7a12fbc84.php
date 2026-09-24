<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'count' => 1,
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
    'count' => 1,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="space-y-3 sm:space-y-6">
    <?php for($i = 0; $i < $count; $i++): ?>
        <div class="bg-white rounded-xl border border-border p-3 sm:p-5 animate-pulse">
            
            <div class="aspect-[4/3] bg-gray-200 rounded-t-xl mb-3 sm:mb-4"></div>
            
            
            <div class="space-y-2 sm:space-y-3">
                <div class="flex items-center gap-2">
                    <div class="h-3 w-3 bg-gray-200 rounded-full"></div>
                    <div class="h-3 w-20 bg-gray-200 rounded"></div>
                </div>
                <div class="h-4 sm:h-5 bg-gray-200 rounded w-3/4"></div>
                <div class="h-3 sm:h-4 bg-gray-200 rounded w-full"></div>
                <div class="h-3 sm:h-4 bg-gray-200 rounded w-1/2"></div>
            </div>
            
            
            <div class="mt-3 sm:mt-4 pt-3 sm:pt-4 border-t border-border">
                <div class="h-8 sm:h-10 bg-gray-200 rounded-lg"></div>
            </div>
        </div>
    <?php endfor; ?>
</div>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/components/skeleton-card.blade.php ENDPATH**/ ?>