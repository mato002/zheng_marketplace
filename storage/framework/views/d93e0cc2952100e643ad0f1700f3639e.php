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
            <?php echo e(__('Leads & Contact Inquiries')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <?php if(session('success')): ?>
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline"><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <?php if (isset($component)) { $__componentOriginal1e01b34cb65e657449d47fcfc3d707cb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1e01b34cb65e657449d47fcfc3d707cb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.data-toolbar','data' => ['resource' => 'leads','paginator' => $leads,'placeholder' => 'Search leads, contacts or messages...']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.data-toolbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['resource' => 'leads','paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($leads),'placeholder' => 'Search leads, contacts or messages...']); ?>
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
                        <th scope="col" class="px-6 py-4">Date</th>
                        <th scope="col" class="px-6 py-4">Name</th>
                        <th scope="col" class="px-6 py-4">Contact</th>
                        <th scope="col" class="px-6 py-4">Regarding</th>
                        <th scope="col" class="px-6 py-4">Status</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="bg-white border-b border-border hover:bg-gray-50 transition <?php echo e($lead->status === 'new' ? 'bg-primary/5' : ''); ?>">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php echo e($lead->created_at->format('M d, Y')); ?>

                            </td>
                            <td class="px-6 py-4 font-medium text-primary-text">
                                <?php echo e($lead->name); ?>

                            </td>
                            <td class="px-6 py-4">
                                <span class="capitalize font-medium text-dark"><?php echo e($lead->contact_method); ?></span>
                                <div class="text-xs"><?php echo e($lead->contact_details); ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <?php if($lead->service_id): ?>
                                    Service: <?php echo e(Str::limit($lead->service->title ?? 'Unknown', 20)); ?>

                                <?php elseif($lead->buy_request_id): ?>
                                    Buy Request: <?php echo e(Str::limit($lead->buyRequest->title ?? 'Unknown', 20)); ?>

                                <?php else: ?>
                                    General Inquiry
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php if($lead->status === 'new'): ?>
                                    <span class="bg-primary/10 text-primary px-2.5 py-0.5 rounded-full text-xs font-bold border border-primary/20">New</span>
                                <?php elseif($lead->status === 'contacted'): ?>
                                    <span class="bg-success/10 text-success px-2.5 py-0.5 rounded-full text-xs font-medium border border-success/20">Contacted</span>
                                <?php elseif($lead->status === 'closed'): ?>
                                    <span class="bg-gray-100 text-gray-600 px-2.5 py-0.5 rounded-full text-xs font-medium border border-border">Closed</span>
                                <?php else: ?>
                                    <span class="bg-danger/10 text-danger px-2.5 py-0.5 rounded-full text-xs font-medium border border-danger/20">Spam</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end space-x-2">
                                    <a href="<?php echo e(route('admin.leads.show', $lead)); ?>" class="text-primary hover:text-primary-hover p-2 hover:bg-primary/10 rounded-lg transition font-medium">
                                        View Details
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-secondary-text">
                                No leads found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($leads->hasPages()): ?>
            <div class="px-6 py-4 border-t border-border">
                <?php echo e($leads->links()); ?>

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
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\admin\leads\index.blade.php ENDPATH**/ ?>