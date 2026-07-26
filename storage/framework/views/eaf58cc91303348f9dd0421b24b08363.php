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
            <?php echo e(__('Support Tickets')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <?php if(session('success')): ?>
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline"><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <?php if (isset($component)) { $__componentOriginal1e01b34cb65e657449d47fcfc3d707cb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1e01b34cb65e657449d47fcfc3d707cb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.data-toolbar','data' => ['resource' => 'tickets','paginator' => $tickets,'placeholder' => 'Search tickets, users or orders...']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.data-toolbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['resource' => 'tickets','paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tickets),'placeholder' => 'Search tickets, users or orders...']); ?>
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
                        <th scope="col" class="px-6 py-4">ID</th>
                        <th scope="col" class="px-6 py-4">Subject</th>
                        <th scope="col" class="px-6 py-4">User</th>
                        <th scope="col" class="px-6 py-4">Status</th>
                        <th scope="col" class="px-6 py-4">Priority</th>
                        <th scope="col" class="px-6 py-4">Last Updated</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="bg-white border-b border-border hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-primary-text">
                                #<?php echo e($ticket->id); ?>

                            </td>
                            <td class="px-6 py-4 font-medium text-primary-text">
                                <?php echo e(Str::limit($ticket->subject, 40)); ?>

                                <?php if($ticket->order_id): ?>
                                    <div class="text-xs text-secondary-text mt-0.5">Order #<?php echo e($ticket->order_id); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php echo e($ticket->user->name ?? 'Unknown User'); ?>

                            </td>
                            <td class="px-6 py-4">
                                <?php if($ticket->status === 'open'): ?>
                                    <span class="bg-warning/10 text-warning px-2.5 py-0.5 rounded-full text-xs font-medium border border-warning/20">Open</span>
                                <?php elseif($ticket->status === 'in_progress'): ?>
                                    <span class="bg-primary/10 text-primary px-2.5 py-0.5 rounded-full text-xs font-medium border border-primary/20">In Progress</span>
                                <?php elseif($ticket->status === 'resolved'): ?>
                                    <span class="bg-success/10 text-success px-2.5 py-0.5 rounded-full text-xs font-medium border border-success/20">Resolved</span>
                                <?php else: ?>
                                    <span class="bg-secondary-text/10 text-secondary-text px-2.5 py-0.5 rounded-full text-xs font-medium border border-border">Closed</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php if($ticket->priority === 'high'): ?>
                                    <span class="text-danger font-medium"><svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>High</span>
                                <?php elseif($ticket->priority === 'normal'): ?>
                                    <span class="text-secondary-text">Normal</span>
                                <?php else: ?>
                                    <span class="text-secondary-text text-xs">Low</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php echo e($ticket->updated_at->diffForHumans()); ?>

                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="<?php echo e(route('admin.tickets.show', $ticket)); ?>" class="text-primary hover:text-primary-hover font-medium">View</a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-secondary-text">
                                No support tickets found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($tickets->hasPages()): ?>
            <div class="px-6 py-4 border-t border-border">
                <?php echo e($tickets->links()); ?>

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
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\admin\tickets\index.blade.php ENDPATH**/ ?>