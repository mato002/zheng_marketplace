

<?php $__env->startSection('title', __('site.checkout.title')); ?>
<?php $__env->startSection('meta_description', __('site.checkout.subtitle')); ?>
<?php $__env->startSection('robots', 'noindex, nofollow'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-secondary-bg py-8 sm:py-12 border-b border-border">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-2"><?php echo e(__('site.checkout.title')); ?></h1>
        <p class="text-secondary-text text-sm sm:text-base mb-8"><?php echo e(__('site.checkout.subtitle')); ?></p>

        <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sm:p-8 mb-6">
            <div class="mb-6 pb-5 border-b border-border space-y-3">
                <p class="text-xs uppercase tracking-wider text-secondary-text font-medium"><?php echo e(__('site.checkout.order_items')); ?> (<?php echo e($lines->count()); ?>)</p>
                <?php $__currentLoopData = $lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex justify-between items-start gap-4 text-sm">
                        <div class="min-w-0">
                            <p class="font-medium text-dark line-clamp-2"><?php echo e($line['service']->title); ?></p>
                            <p class="text-xs text-secondary-text mt-0.5"><?php echo e(__('site.cart.qty')); ?> <?php echo e($line['quantity']); ?> · $<?php echo e(number_format($line['service']->price, 2)); ?> <?php echo e(__('site.checkout.each')); ?></p>
                        </div>
                        <p class="font-semibold text-dark whitespace-nowrap">$<?php echo e(number_format($line['line_total'], 2)); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <div class="flex justify-between items-end pt-3 border-t border-border">
                    <span class="text-sm text-secondary-text"><?php echo e(__('site.checkout.total_due')); ?></span>
                    <div class="text-right">
                        <p class="text-2xl font-heading font-bold text-dark">$<?php echo e(number_format($total, 2)); ?></p>
                        <p class="text-xs text-secondary-text">≈ <?php echo e(number_format($total, 2)); ?> USDT</p>
                    </div>
                </div>
            </div>

            <form action="<?php echo e(route('checkout.store')); ?>" method="POST" class="space-y-5">
                <?php echo csrf_field(); ?>

                <div>
                    <label class="block text-sm font-medium text-primary-text mb-2"><?php echo e(__('site.checkout.your_name')); ?></label>
                    <input type="text" name="guest_name" value="<?php echo e(old('guest_name', auth()->user()->name ?? '')); ?>" required class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm text-sm">
                    <?php $__errorArgs = ['guest_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-danger text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label class="block text-sm font-medium text-primary-text mb-2"><?php echo e(__('site.checkout.email')); ?></label>
                    <input type="email" name="guest_email" value="<?php echo e(old('guest_email', auth()->user()->email ?? '')); ?>" required class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm text-sm">
                    <?php $__errorArgs = ['guest_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-danger text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <?php if(auth()->guard()->guest()): ?>
                        <p class="text-xs text-secondary-text mt-1"><?php echo e(__('site.checkout.email_hint')); ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label class="block text-sm font-medium text-primary-text mb-2"><?php echo e(__('site.checkout.telegram')); ?> <span class="text-secondary-text font-normal">(<?php echo e(__('site.checkout.optional')); ?>)</span></label>
                    <input type="text" name="guest_telegram" value="<?php echo e(old('guest_telegram')); ?>" placeholder="@username" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm text-sm">
                    <?php $__errorArgs = ['guest_telegram'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-danger text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label class="block text-sm font-medium text-primary-text mb-3"><?php echo e(__('site.checkout.usdt_network')); ?></label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <?php $__currentLoopData = $networks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $network): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="relative flex cursor-pointer rounded-xl border border-border p-3.5 hover:border-primary/40 transition has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                                <input type="radio" name="payment_network" value="<?php echo e($key); ?>" class="mt-1 text-primary focus:ring-primary" <?php echo e(old('payment_network', $loop->first ? $key : '') === $key ? 'checked' : ''); ?> required>
                                <span class="ml-3">
                                    <span class="block text-sm font-semibold text-dark"><?php echo e($network['short']); ?></span>
                                    <span class="block text-xs text-secondary-text"><?php echo e($network['chain']); ?></span>
                                </span>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php $__errorArgs = ['payment_network'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-danger text-xs mt-2"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <button type="submit" class="btn-primary w-full justify-center py-3.5 text-base">
                    <?php echo e(__('site.checkout.place_order')); ?>
                </button>
            </form>
        </div>

        <div class="text-center">
            <a href="<?php echo e(route('cart.index')); ?>" class="text-sm text-primary hover:underline"><?php echo e(__('site.checkout.back_to_cart')); ?></a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\frontend\checkout\create.blade.php ENDPATH**/ ?>