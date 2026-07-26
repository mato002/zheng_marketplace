<?php $__env->startSection('title', $page->title); ?>
<?php $__env->startSection('meta_description', Str::limit(strip_tags($page->content), 160)); ?>

<?php $__env->startPush('structured_data'); ?>
<script type="application/ld+json">
<?php echo json_encode([
    '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
    '@type' => 'WebPage',
    'name' => $page->title,
    'description' => Str::limit(strip_tags($page->content), 160),
    'url' => route('pages.show', $page->slug),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>

</script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border-b border-border py-8 sm:py-12">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-heading font-bold text-dark mb-4"><?php echo e($page->title); ?></h1>
        <div class="flex items-center text-sm text-secondary-text">
            <span>Last updated: <?php echo e($page->updated_at->format('F j, Y')); ?></span>
        </div>
    </div>
</div>

<div class="py-12 bg-secondary-bg flex-grow">
    <div class="max-w-[1024px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-sm border border-border p-8 sm:p-12 prose prose-lg prose-blue max-w-none">
            <?php echo Str::markdown($page->content); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\frontend\pages\show.blade.php ENDPATH**/ ?>