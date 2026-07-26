

<?php $__env->startSection('title', __('site.account.wishlist')); ?>

<?php $__env->startSection('account_title', __('site.account.wishlist')); ?>
<?php $__env->startSection('account_description', __('site.account.wishlist_desc')); ?>

<?php $__env->startSection('account_content'); ?>
<?php if($items->isEmpty()): ?>
    <div class="bg-white rounded-2xl border border-border p-8 text-center text-secondary-text">
        <?php echo e(__('site.account.wishlist_empty')); ?>

    </div>
<?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $service = $item->service; ?>
            <?php if(! $service) continue; ?>
            <div class="bg-white rounded-2xl border border-border overflow-hidden">
                <a href="<?php echo e(route('services.show', $service->slug)); ?>" class="block">
                    <div class="aspect-[16/10] bg-gray-100">
                        <?php if($service->featured_image): ?>
                            <img src="<?php echo e(\App\Support\StoredUpload::publicUrl($service->featured_image)); ?>" alt="" class="w-full h-full object-cover">
                        <?php endif; ?>
                    </div>
                    <div class="p-4">
                        <p class="font-medium text-dark line-clamp-2"><?php echo e($service->title); ?></p>
                        <p class="text-sm text-secondary-text mt-1">
                            <?php if($service->price_type === 'fixed'): ?>
                                $<?php echo e(number_format((float) $service->price, 2)); ?>

                            <?php else: ?>
                                <?php echo e(__('site.services.contact_for_price')); ?>

                            <?php endif; ?>
                        </p>
                    </div>
                </a>
                <div class="px-4 pb-4">
                    <form method="POST" action="<?php echo e(route('account.wishlist.destroy', $service)); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="text-sm text-danger hover:underline"><?php echo e(__('site.account.wishlist_remove')); ?></button>
                    </form>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="mt-6"><?php echo e($items->links()); ?></div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.account.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/frontend/account/wishlist.blade.php ENDPATH**/ ?>