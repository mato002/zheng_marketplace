<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'buttons',
    'class' => '',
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
    'variant' => 'buttons',
    'class' => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $channels = collect(\App\Support\ContactChannels::configured())
        ->where('enabled', true)
        ->values();

    $colors = [
        'telegram' => '#0088cc',
        'wechat' => '#07C160',
        'whatsapp' => '#25D366',
        'facebook' => '#1877F2',
        'instagram' => '#E4405F',
        'x' => '#111827',
        'linkedin' => '#0A66C2',
        'tiktok' => '#111827',
        'signal' => '#3A76F0',
        'discord' => '#5865F2',
        'skype' => '#00AFF0',
        'email' => '#F9561F',
        'phone' => '#334155',
        'other' => '#64748B',
    ];
    $iconSlugs = \App\Support\ContactChannels::ICON_SLUGS;
?>

<?php if($channels->isNotEmpty()): ?>
    <div <?php echo e($attributes->merge(['class' => $class])); ?>>
        <?php $__currentLoopData = $channels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $channel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $color = $colors[$channel['platform']] ?? $colors['other'];
                $initial = strtoupper(mb_substr($channel['label'], 0, 1));
                $iconSlug = $iconSlugs[$channel['platform']] ?? null;
            ?>

            <?php if($channel['url']): ?>
                <a
                    href="<?php echo e($channel['url']); ?>"
                    target="<?php echo e(str_starts_with($channel['url'], 'http') ? '_blank' : '_self'); ?>"
                    rel="noopener"
                    data-turbo="false"
                    <?php if($variant === 'icons'): ?>
                        class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold hover:opacity-85 transition"
                        style="background-color: <?php echo e($color); ?>"
                        title="<?php echo e($channel['label']); ?>"
                    <?php elseif($variant === 'links'): ?>
                        class="text-gray-500 hover:text-white transition"
                    <?php else: ?>
                        class="flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-medium text-white hover:opacity-90 transition shadow-sm"
                        style="background-color: <?php echo e($color); ?>"
                    <?php endif; ?>
                >
                    <?php if($variant !== 'links'): ?>
                        <?php if($iconSlug): ?>
                            <img src="https://cdn.simpleicons.org/<?php echo e($iconSlug); ?>/ffffff" alt="" class="w-4 h-4 object-contain" loading="lazy">
                        <?php elseif($channel['platform'] === 'email'): ?>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-16 11h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <?php elseif($channel['platform'] === 'phone'): ?>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.684l1.5 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.5a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <?php else: ?>
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-white/20 text-[10px] font-bold"><?php echo e($initial); ?></span>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php if($variant !== 'icons'): ?>
                        <?php echo e($channel['label']); ?>

                    <?php endif; ?>
                </a>
            <?php else: ?>
                <button
                    type="button"
                    x-data='{ copied: false, value: <?php echo json_encode($channel["value"], 15, 512) ?> }'
                    @click="navigator.clipboard.writeText(value); copied = true; setTimeout(() => copied = false, 1800)"
                    <?php if($variant === 'icons'): ?>
                        class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold hover:opacity-85 transition"
                        style="background-color: <?php echo e($color); ?>"
                        title="Copy <?php echo e($channel['label']); ?>: <?php echo e($channel['value']); ?>"
                    <?php elseif($variant === 'links'): ?>
                        class="text-gray-500 hover:text-white transition"
                        title="Copy <?php echo e($channel['value']); ?>"
                    <?php else: ?>
                        class="flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-medium text-white hover:opacity-90 transition shadow-sm"
                        style="background-color: <?php echo e($color); ?>"
                        title="Copy <?php echo e($channel['value']); ?>"
                    <?php endif; ?>
                >
                    <?php if($variant !== 'links'): ?>
                        <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-white/20 text-[10px] font-bold"><?php echo e($initial); ?></span>
                    <?php endif; ?>
                    <?php if($variant === 'icons'): ?>
                        <?php if($iconSlug): ?>
                            <img src="https://cdn.simpleicons.org/<?php echo e($iconSlug); ?>/ffffff" alt="" class="w-4 h-4 object-contain" loading="lazy">
                        <?php elseif($channel['platform'] === 'email'): ?>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-16 11h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 002 2v10a2 2 0 002 2z"></path></svg>
                        <?php elseif($channel['platform'] === 'phone'): ?>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.684l1.5 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.5a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <?php else: ?>
                            <?php echo e($initial); ?>

                        <?php endif; ?>
                        <span class="sr-only"><?php echo e($channel['label']); ?></span>
                    <?php else: ?>
                        <?php if($iconSlug): ?>
                            <img src="https://cdn.simpleicons.org/<?php echo e($iconSlug); ?>/ffffff" alt="" class="w-4 h-4 object-contain" loading="lazy">
                        <?php elseif($channel['platform'] === 'email'): ?>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-16 11h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <?php elseif($channel['platform'] === 'phone'): ?>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.684l1.5 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.5a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <?php endif; ?>
                        <span x-show="!copied"><?php echo e($channel['label']); ?></span>
                        <span x-show="copied" x-cloak>Copied!</span>
                        <?php if($variant === 'buttons'): ?>
                            <span class="text-white/75 text-xs truncate"><?php echo e($channel['value']); ?></span>
                        <?php endif; ?>
                    <?php endif; ?>
                </button>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/components/contact-channels.blade.php ENDPATH**/ ?>