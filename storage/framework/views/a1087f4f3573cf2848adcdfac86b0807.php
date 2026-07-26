<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
            <?php echo e(__('Orders')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <?php if(session('success')): ?>
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline"><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <?php if (isset($component)) { $__componentOriginal1e01b34cb65e657449d47fcfc3d707cb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1e01b34cb65e657449d47fcfc3d707cb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.data-toolbar','data' => ['resource' => 'orders','paginator' => $orders,'placeholder' => 'Search orders, customers or transactions...']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.data-toolbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['resource' => 'orders','paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($orders),'placeholder' => 'Search orders, customers or transactions...']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1e01b34cb65e657449d47fcfc3d707cb)): ?>
<?php $attributes = $__attributesOriginal1e01b34cb65e657449d47fcfc3d707cb; ?>
<?php unset($__attributesOriginal1e01b34cb65e657449d47fcfc3d707cb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1e01b34cb65e657449d47fcfc3d707cb)): ?>
<?php $component = $__componentOriginal1e01b34cb65e657449d47fcfc3d707cb; ?>
<?php unset($__componentOriginal1e01b34cb65e657449d47fcfc3d707cb); ?>
<?php endif; ?>

    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-secondary-text">
                <thead class="text-xs text-primary-text uppercase bg-gray-50 border-b border-border">
                    <tr>
                        <th scope="col" class="px-6 py-4">Order</th>
                        <th scope="col" class="px-6 py-4">Buyer</th>
                        <th scope="col" class="px-6 py-4">Amount</th>
                        <th scope="col" class="px-6 py-4">Network</th>
                        <th scope="col" class="px-6 py-4">Payment</th>
                        <th scope="col" class="px-6 py-4">Status</th>
                        <th scope="col" class="px-6 py-4">Date</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="bg-white border-b border-border hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-primary-text">
                                <?php echo e($order->order_number ?? '#'.$order->id); ?>

                            </td>
                            <td class="px-6 py-4">
                                <?php echo e($order->customerName()); ?>

                                <?php if($order->customerEmail()): ?>
                                    <div class="text-xs text-secondary-text"><?php echo e($order->customerEmail()); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 font-semibold text-primary-text">
                                $<?php echo e(number_format($order->amount, 2)); ?>

                                <?php if($order->payment_method === 'usdt'): ?>
                                    <div class="text-xs font-normal text-secondary-text">USDT</div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 uppercase text-xs font-medium">
                                <?php echo e($order->payment_network ?? '—'); ?>

                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide border
                                    <?php echo e($order->payment_status === 'confirmed' ? 'bg-success/10 text-success border-success/20' : ''); ?>

                                    <?php echo e($order->payment_status === 'submitted' ? 'bg-primary/10 text-primary border-primary/20' : ''); ?>

                                    <?php echo e($order->payment_status === 'awaiting_payment' ? 'bg-warning/10 text-warning border-warning/20' : ''); ?>

                                    <?php echo e($order->payment_status === 'rejected' ? 'bg-danger/10 text-danger border-danger/20' : ''); ?>

                                "><?php echo e(str_replace('_', ' ', $order->payment_status ?? 'n/a')); ?></span>
                            </td>
                            <td class="px-6 py-4 capitalize text-xs"><?php echo e($order->status); ?></td>
                            <td class="px-6 py-4">
                                <?php echo e($order->created_at->format('M d, Y')); ?>

                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="text-primary hover:text-primary-hover font-medium">View Details</a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-secondary-text">
                                No orders found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($orders->hasPages()): ?>
            <div class="px-6 py-4 border-t border-border">
                <?php echo e($orders->links()); ?>

            </div>
        <?php endif; ?>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\admin\orders\index.blade.php ENDPATH**/ ?>