<div class="relative" x-data="{ open: false }" @click.outside="open = false">
    <?php
        $current = app()->getLocale();
        $locales = \App\Support\LocaleManager::supported();
        $currentMeta = $locales[$current] ?? ['native' => strtoupper($current)];
    ?>

    <button
        type="button"
        @click="open = !open"
        class="flex items-center gap-1.5 p-2 rounded-lg text-secondary-text hover:text-primary hover:bg-primary/5 transition text-sm font-medium"
        :aria-expanded="open"
        aria-haspopup="listbox"
        title="<?php echo e(__('site.language')); ?>"
    >
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
        </svg>
        <span class="hidden sm:inline max-w-[5rem] truncate"><?php echo e($currentMeta['native']); ?></span>
        <svg class="w-3.5 h-3.5 shrink-0 opacity-60 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition
        role="listbox"
        aria-label="<?php echo e(__('site.select_language')); ?>"
        class="absolute right-0 mt-2 w-44 bg-white rounded-xl shadow-lg border border-border overflow-hidden z-[60]"
    >
        <?php $__currentLoopData = $locales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a
                href="<?php echo e(route('locale.switch', $code)); ?>"
                data-turbo="false"
                role="option"
                @click="open = false"
                aria-selected="<?php echo e($current === $code ? 'true' : 'false'); ?>"
                class="flex items-center justify-between px-4 py-2.5 text-sm transition <?php echo e($current === $code ? 'bg-primary/5 text-primary font-semibold' : 'text-primary-text hover:bg-secondary-bg'); ?>"
            >
                <span><?php echo e($meta['native']); ?></span>
                <?php if($current === $code): ?>
                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <?php endif; ?>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/components/language-switcher.blade.php ENDPATH**/ ?>