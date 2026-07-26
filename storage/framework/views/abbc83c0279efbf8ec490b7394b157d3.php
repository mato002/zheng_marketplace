<?php $__env->startSection('title', __('site.orders.lookup_title')); ?>
<?php $__env->startSection('robots', 'noindex, nofollow'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-secondary-bg py-8 sm:py-12 border-b border-border">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-2"><?php echo e(__('site.orders.lookup_title')); ?></h1>
        <p class="text-secondary-text text-sm sm:text-base mb-8"><?php echo e(__('site.orders.lookup_desc')); ?></p>

        <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sm:p-8 mb-6">
            <form action="<?php echo e(route('orders.lookup.store')); ?>" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-sm font-medium text-primary-text mb-2" for="guest_email"><?php echo e(__('site.orders.lookup_email')); ?></label>
                    <input id="guest_email" type="email" name="guest_email" value="<?php echo e(old('guest_email', $lookupEmail ?? '')); ?>" required class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm text-sm">
                    <?php $__errorArgs = ['guest_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-danger text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label class="block text-sm font-medium text-primary-text mb-2" for="order_number"><?php echo e(__('site.orders.lookup_order_number')); ?></label>
                    <input id="order_number" type="text" name="order_number" value="<?php echo e(old('order_number')); ?>" placeholder="ZM-XXXXXXXX" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm text-sm font-mono uppercase">
                    <p class="text-xs text-secondary-text mt-1"><?php echo e(__('site.orders.lookup_order_optional')); ?></p>
                    <?php $__errorArgs = ['order_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-danger text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <button type="submit" class="btn-primary w-full justify-center py-3"><?php echo e(__('site.orders.lookup_submit')); ?></button>
            </form>
        </div>

        <?php if(isset($orders)): ?>
            <div class="space-y-4">
                <h2 class="font-heading font-semibold text-lg text-dark"><?php echo e(__('site.orders.lookup_results')); ?></h2>
                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $isPaid = $order->isPaymentConfirmed();
                        $downloads = $order->downloadableItems();
                    ?>
                    <div class="bg-white rounded-2xl border border-border shadow-sm p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                            <div>
                                <p class="font-heading font-bold text-dark"><?php echo e($order->order_number); ?></p>
                                <p class="text-xs text-secondary-text mt-1"><?php echo e($order->created_at->format('M d, Y · H:i')); ?> · $<?php echo e(number_format($order->amount, 2)); ?></p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold border
                                <?php echo e($order->payment_status === 'confirmed' ? 'bg-success/10 text-success border-success/20' : 'bg-gray-100 text-secondary-text border-border'); ?>">
                                <?php echo e(__('site.pay.status.' . $order->payment_status)); ?>

                            </span>
                        </div>

                        <div class="space-y-2 mb-4">
                            <?php $__currentLoopData = $order->resolvedItems(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex justify-between gap-3 text-sm">
                                    <p class="text-dark min-w-0 truncate"><?php echo e($item->title); ?></p>
                                    <p class="text-secondary-text whitespace-nowrap">$<?php echo e(number_format($item->subtotal, 2)); ?></p>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-2">
                            <a href="<?php echo e(route('checkout.pay', $order->order_number)); ?>" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-border text-sm font-medium hover:bg-gray-50 transition">
                                <?php echo e($isPaid ? __('site.orders.view_order') : __('site.account.complete_payment')); ?>

                            </a>
                            <?php if($isPaid): ?>
                                <?php $__currentLoopData = $downloads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e($order->downloadUrl($item->id ? $item : null)); ?>" class="btn-primary inline-flex justify-center">
                                        <?php echo e(__('site.pay.download_file')); ?>

                                        <?php if($downloads->count() > 1): ?>
                                            <span class="ml-1 opacity-90 truncate max-w-[10rem]">— <?php echo e($item->title); ?></span>
                                        <?php endif; ?>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <div>
                    <?php echo e($orders->links()); ?>

                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\frontend\orders\lookup.blade.php ENDPATH**/ ?>