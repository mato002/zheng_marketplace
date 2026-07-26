



<?php $__env->startSection('title', __('site.pay.order') . ' ' . $order->order_number); ?>

<?php $__env->startSection('robots', 'noindex, nofollow'); ?>



<?php $__env->startSection('content'); ?>

<div class="bg-secondary-bg py-8 sm:py-12 border-b border-border" x-data="{ copied: false }">

    <div class="max-w-2xl mx-auto px-4 sm:px-6">

        <div class="flex items-center justify-between gap-3 mb-6">

            <div>

                <p class="text-xs text-secondary-text uppercase tracking-wider font-medium"><?php echo e(__('site.pay.order')); ?></p>

                <h1 class="text-xl sm:text-2xl font-heading font-bold text-dark"><?php echo e($order->order_number); ?></h1>

            </div>

            <?php

                $statusStyles = [

                    'awaiting_payment' => 'bg-warning/10 text-warning border-warning/20',

                    'submitted' => 'bg-primary/10 text-primary border-primary/20',

                    'confirmed' => 'bg-success/10 text-success border-success/20',

                    'rejected' => 'bg-danger/10 text-danger border-danger/20',

                ];

            ?>

            <span class="px-3 py-1 rounded-full text-xs font-bold border <?php echo e($statusStyles[$order->payment_status] ?? 'bg-gray-100 text-secondary-text'); ?>">

                <?php echo e(__('site.pay.status.' . $order->payment_status)); ?>


            </span>

        </div>



        <?php if(session('success')): ?>

            <div class="mb-5 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-xl text-sm"><?php echo e(session('success')); ?></div>

        <?php endif; ?>



        <div class="bg-white rounded-2xl border border-border shadow-sm p-5 sm:p-8 mb-5">

            <div class="mb-6 pb-5 border-b border-border">

                <p class="text-xs text-secondary-text mb-3 uppercase tracking-wider font-medium"><?php echo e(__('site.pay.order_items')); ?></p>

                <div class="space-y-3">

                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <div class="flex justify-between gap-3 text-sm">

                            <div class="min-w-0">

                                <p class="font-medium text-dark"><?php echo e($item->title); ?></p>

                                <p class="text-xs text-secondary-text"><?php echo e(__('site.cart.qty')); ?> <?php echo e($item->quantity); ?> · $<?php echo e(number_format($item->unit_price, 2)); ?></p>

                            </div>

                            <p class="font-semibold text-dark">$<?php echo e(number_format($item->subtotal, 2)); ?></p>

                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

                <div class="flex justify-between items-end mt-4 pt-4 border-t border-border">

                    <div>

                        <p class="text-xs text-secondary-text"><?php echo e(__('site.pay.network')); ?></p>

                        <p class="font-medium text-dark"><?php echo e($network['label'] ?? $order->payment_network); ?></p>

                    </div>

                    <div class="text-right">

                        <p class="text-xs text-secondary-text mb-1"><?php echo e(__('site.pay.send_exactly')); ?></p>

                        <p class="text-2xl font-heading font-bold text-primary"><?php echo e(number_format((float) $order->payment_amount_usdt, 2)); ?> USDT</p>

                    </div>

                </div>

            </div>



            <?php if($order->isPaymentConfirmed()): ?>
                <?php $downloads = $order->downloadableItems(); ?>

                <div class="rounded-xl bg-success/10 border border-success/20 p-4">

                    <p class="font-semibold text-success mb-1 text-center"><?php echo e(__('site.pay.payment_confirmed')); ?></p>

                    <p class="text-sm text-secondary-text mb-4 text-center"><?php echo e(__('site.pay.payment_confirmed_desc')); ?></p>

                    <?php if($downloads->isNotEmpty()): ?>
                        <div class="space-y-2 mb-4">
                            <?php $__currentLoopData = $downloads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e($order->downloadUrl($item->id ? $item : null)); ?>"
                                   class="btn-primary w-full justify-center inline-flex">
                                    <?php echo e(__('site.pay.download_file')); ?>

                                    <?php if($downloads->count() > 1): ?>
                                        <span class="ml-1 opacity-90 truncate max-w-[12rem]">— <?php echo e($item->title); ?></span>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    <div class="flex flex-col sm:flex-row gap-2 justify-center">

                        <?php if(auth()->guard()->check()): ?>

                            <a href="<?php echo e(route('account.orders.show', $order)); ?>" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-border text-sm font-medium hover:bg-gray-50 transition"><?php echo e(__('site.pay.view_account')); ?></a>

                        <?php else: ?>

                            <a href="<?php echo e(route('orders.lookup')); ?>" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-border text-sm font-medium hover:bg-gray-50 transition"><?php echo e(__('site.pay.find_order')); ?></a>

                        <?php endif; ?>

                        <a href="<?php echo e(route('services.index')); ?>" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-border text-sm font-medium hover:bg-gray-50 transition"><?php echo e(__('site.pay.browse_services')); ?></a>

                    </div>

                </div>

            <?php else: ?>

                <div class="mb-5">

                    <label class="block text-xs font-medium text-secondary-text uppercase tracking-wider mb-2"><?php echo e(__('site.pay.deposit_address')); ?> (<?php echo e($network['short'] ?? 'USDT'); ?>)</label>

                    <div class="flex items-stretch gap-2">

                        <input type="text" readonly value="<?php echo e($order->payment_address); ?>" id="wallet-address" class="flex-1 rounded-lg border-border bg-secondary-bg text-sm font-mono text-dark">

                        <button type="button"

                            class="px-4 rounded-lg bg-dark text-white text-sm font-medium hover:bg-dark-surface transition"

                            @click="navigator.clipboard.writeText(document.getElementById('wallet-address').value); copied = true; setTimeout(() => copied = false, 2000)">

                            <span x-text="copied ? <?php echo \Illuminate\Support\Js::from(__('site.pay.copied'))->toHtml() ?> : <?php echo \Illuminate\Support\Js::from(__('site.pay.copy'))->toHtml() ?>"></span>

                        </button>

                    </div>

                </div>



                <div class="rounded-xl border border-warning/30 bg-warning/5 p-4 mb-6 text-sm text-secondary-text space-y-1">

                    <p class="font-semibold text-dark"><?php echo e(__('site.pay.important')); ?></p>

                    <ul class="list-disc pl-4 space-y-1">

                        <li>Send <strong>USDT only</strong> on <strong><?php echo e($network['label'] ?? $order->payment_network); ?></strong>.</li>

                        <li>Send the <strong>exact amount</strong>: <?php echo e(number_format((float) $order->payment_amount_usdt, 2)); ?> USDT.</li>

                        <li>After sending, paste your transaction hash below.</li>

                    </ul>

                </div>



                <?php if($order->payment_status === 'submitted'): ?>

                    <div class="rounded-xl border border-primary/20 bg-primary/5 p-4 mb-5">

                        <p class="text-sm font-semibold text-dark mb-1"><?php echo e(__('site.pay.tx_submitted')); ?></p>

                        <p class="text-xs text-secondary-text break-all font-mono mb-2"><?php echo e($order->tx_hash); ?></p>

                        <?php if($order->blockchain_verification_status === 'pending'): ?>
                            <p class="text-xs text-primary mb-2"><?php echo e(__('site.pay.blockchain_verifying')); ?></p>
                        <?php elseif($order->blockchain_verification_status === 'failed'): ?>
                            <p class="text-xs text-danger mb-2"><?php echo e(__('site.pay.blockchain_failed')); ?></p>
                        <?php elseif(in_array($order->blockchain_verification_status, ['skipped', 'unconfigured'], true)): ?>
                            <p class="text-xs text-secondary-text mb-2"><?php echo e(__('site.pay.blockchain_manual')); ?></p>
                        <?php endif; ?>

                        <?php if($order->explorerUrl()): ?>

                            <a href="<?php echo e($order->explorerUrl()); ?>" target="_blank" class="text-xs text-primary font-medium hover:underline"><?php echo e(__('site.pay.view_explorer')); ?></a>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>



                <form action="<?php echo e(route('checkout.submit-tx', $order->order_number)); ?>" method="POST" data-turbo="false" class="space-y-4">

                    <?php echo csrf_field(); ?>
                    <?php if(! empty($accessToken)): ?>
                        <input type="hidden" name="token" value="<?php echo e($accessToken); ?>">
                    <?php endif; ?>

                    <div>

                        <label class="block text-sm font-medium text-primary-text mb-2">

                            <?php echo e($order->payment_status === 'submitted' ? __('site.pay.update_tx_hash') : __('site.pay.tx_hash')); ?>


                        </label>

                        <input type="text" name="tx_hash" value="<?php echo e(old('tx_hash', $order->tx_hash)); ?>" required placeholder="<?php echo e(__('site.pay.tx_placeholder')); ?>" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm text-sm font-mono">

                        <?php $__errorArgs = ['tx_hash'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-danger text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>

                    <button type="submit" class="btn-primary w-full justify-center py-3.5">

                        <?php echo e($order->payment_status === 'submitted' ? __('site.pay.update_tx_btn') : __('site.pay.submit_tx_btn')); ?>


                    </button>

                </form>

            <?php endif; ?>

        </div>



        <?php if(auth()->guard()->check()): ?>

            <div class="text-center mb-4">

                <a href="<?php echo e(route('account.orders.show', $order)); ?>" class="text-sm text-primary hover:underline"><?php echo e(__('site.pay.track_order')); ?></a>

            </div>

        <?php endif; ?>



        <div class="text-center">

            <p class="text-xs text-secondary-text mb-2"><?php echo e(__('site.pay.need_help')); ?></p>

            <?php if (isset($component)) { $__componentOriginaldd77eb4e9a4085aaffcb79687a641e17 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldd77eb4e9a4085aaffcb79687a641e17 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.contact-channels','data' => ['class' => 'grid grid-cols-2 gap-2 max-w-md mx-auto']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('contact-channels'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'grid grid-cols-2 gap-2 max-w-md mx-auto']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldd77eb4e9a4085aaffcb79687a641e17)): ?>
<?php $attributes = $__attributesOriginaldd77eb4e9a4085aaffcb79687a641e17; ?>
<?php unset($__attributesOriginaldd77eb4e9a4085aaffcb79687a641e17); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldd77eb4e9a4085aaffcb79687a641e17)): ?>
<?php $component = $__componentOriginaldd77eb4e9a4085aaffcb79687a641e17; ?>
<?php unset($__componentOriginaldd77eb4e9a4085aaffcb79687a641e17); ?>
<?php endif; ?>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/frontend/checkout/pay.blade.php ENDPATH**/ ?>