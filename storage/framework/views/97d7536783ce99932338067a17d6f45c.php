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
            <?php echo e(__('Content Moderation Queue')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <?php if(session('success')): ?>
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline"><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <div class="space-y-8" x-data="{ tab: '<?php echo e(request()->has('request_page') ? 'requests' : 'services'); ?>' }">
        <div class="border-b border-border">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <button @click="tab = 'services'" 
                        :class="tab === 'services' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition">
                    Pending Services
                    <?php if($pendingServices->count() > 0): ?>
                        <span class="ml-2 bg-primary/10 text-primary py-0.5 px-2.5 rounded-full text-xs"><?php echo e($pendingServices->total()); ?></span>
                    <?php endif; ?>
                </button>
                <button @click="tab = 'requests'" 
                        :class="tab === 'requests' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition">
                    Pending Buy Requests
                    <?php if($pendingBuyRequests->count() > 0): ?>
                        <span class="ml-2 bg-primary/10 text-primary py-0.5 px-2.5 rounded-full text-xs"><?php echo e($pendingBuyRequests->total()); ?></span>
                    <?php endif; ?>
                </button>
            </nav>
        </div>

        <!-- Services Tab -->
        <div x-show="tab === 'services'">
            <?php if (isset($component)) { $__componentOriginal1e01b34cb65e657449d47fcfc3d707cb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1e01b34cb65e657449d47fcfc3d707cb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.data-toolbar','data' => ['resource' => 'moderation-services','paginator' => $pendingServices,'placeholder' => 'Search pending services...']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.data-toolbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['resource' => 'moderation-services','paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pendingServices),'placeholder' => 'Search pending services...']); ?>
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
                                <th scope="col" class="px-6 py-4">Service</th>
                                <th scope="col" class="px-6 py-4">Price</th>
                                <th scope="col" class="px-6 py-4">Date Submitted</th>
                                <th scope="col" class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $pendingServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="bg-white border-b border-border hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-primary-text"><?php echo e($service->title); ?></div>
                                        <div class="text-xs text-secondary-text mt-1"><?php echo e($service->category->name ?? 'Uncategorized'); ?></div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-primary-text">
                                        $<?php echo e(number_format($service->price, 2)); ?>

                                    </td>
                                    <td class="px-6 py-4">
                                        <?php echo e($service->created_at->format('M d, Y')); ?>

                                    </td>
                                    <td class="px-6 py-4 text-right flex justify-end gap-2">
                                        <a href="<?php echo e(route('admin.services.show', $service)); ?>" target="_blank" class="px-3 py-1.5 bg-gray-100 text-secondary-text rounded hover:bg-gray-200 transition text-xs font-medium">Review</a>
                                        
                                        <form action="<?php echo e(route('admin.moderation.service.approve', $service)); ?>" method="POST" class="inline require-confirm" data-confirm-title="Approve service?" data-confirm-text="This service will go live on the storefront." data-confirm-button="Yes, approve" data-confirm-icon="question">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="px-3 py-1.5 bg-success/10 text-success rounded hover:bg-success hover:text-white transition text-xs font-medium border border-success/20">Approve</button>
                                        </form>
                                        
                                        <form action="<?php echo e(route('admin.moderation.service.reject', $service)); ?>" method="POST" class="inline require-confirm" data-confirm-title="Reject service?" data-confirm-text="This service will be rejected and will not go live." data-confirm-button="Yes, reject">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="px-3 py-1.5 bg-danger/10 text-danger rounded hover:bg-danger hover:text-white transition text-xs font-medium border border-danger/20">Reject</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-primary-text">No pending services</h3>
                                        <p class="mt-1 text-sm text-secondary-text">All caught up! There are no services waiting for moderation.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if($pendingServices->hasPages()): ?>
                    <div class="px-6 py-4 border-t border-border"><?php echo e($pendingServices->links()); ?></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Buy Requests Tab -->
        <div x-show="tab === 'requests'" style="display: none;">
            <?php if (isset($component)) { $__componentOriginal1e01b34cb65e657449d47fcfc3d707cb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1e01b34cb65e657449d47fcfc3d707cb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.data-toolbar','data' => ['resource' => 'moderation-requests','paginator' => $pendingBuyRequests,'placeholder' => 'Search pending buy requests...']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.data-toolbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['resource' => 'moderation-requests','paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pendingBuyRequests),'placeholder' => 'Search pending buy requests...']); ?>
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
                                <th scope="col" class="px-6 py-4">Request</th>
                                <th scope="col" class="px-6 py-4">Budget</th>
                                <th scope="col" class="px-6 py-4">Date Submitted</th>
                                <th scope="col" class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $pendingBuyRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="bg-white border-b border-border hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-primary-text"><?php echo e($request->title); ?></div>
                                        <div class="text-xs text-secondary-text mt-1"><?php echo e($request->category->name ?? 'Uncategorized'); ?></div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-primary-text">
                                        <?php if($request->budget_min || $request->budget_max): ?>
                                            $<?php echo e(number_format($request->budget_min, 2)); ?> - $<?php echo e(number_format($request->budget_max, 2)); ?>

                                        <?php else: ?>
                                            Flexible
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php echo e($request->created_at->format('M d, Y')); ?>

                                    </td>
                                    <td class="px-6 py-4 text-right flex justify-end gap-2">
                                        <a href="<?php echo e(route('admin.buy-requests.show', $request)); ?>" target="_blank" class="px-3 py-1.5 bg-gray-100 text-secondary-text rounded hover:bg-gray-200 transition text-xs font-medium">Review</a>
                                        
                                        <form action="<?php echo e(route('admin.moderation.buy-request.approve', $request)); ?>" method="POST" class="inline require-confirm" data-confirm-title="Approve buy request?" data-confirm-text="This request will go live on the storefront." data-confirm-button="Yes, approve" data-confirm-icon="question">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="px-3 py-1.5 bg-success/10 text-success rounded hover:bg-success hover:text-white transition text-xs font-medium border border-success/20">Approve</button>
                                        </form>
                                        
                                        <form action="<?php echo e(route('admin.moderation.buy-request.reject', $request)); ?>" method="POST" class="inline require-confirm" data-confirm-title="Reject buy request?" data-confirm-text="This request will be rejected and will not go live." data-confirm-button="Yes, reject">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="px-3 py-1.5 bg-danger/10 text-danger rounded hover:bg-danger hover:text-white transition text-xs font-medium border border-danger/20">Reject</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-primary-text">No pending requests</h3>
                                        <p class="mt-1 text-sm text-secondary-text">All caught up! There are no buy requests waiting for moderation.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if($pendingBuyRequests->hasPages()): ?>
                    <div class="px-6 py-4 border-t border-border"><?php echo e($pendingBuyRequests->links()); ?></div>
                <?php endif; ?>
            </div>
        </div>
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
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\admin\moderation\index.blade.php ENDPATH**/ ?>