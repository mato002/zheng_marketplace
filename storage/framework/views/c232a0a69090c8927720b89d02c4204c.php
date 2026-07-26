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
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a href="<?php echo e(route('admin.leads.index')); ?>" class="text-secondary-text hover:text-primary transition mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                    <?php echo e(__('Lead Details')); ?>

                </h2>
            </div>
            
            <form action="<?php echo e(route('admin.leads.destroy', $lead)); ?>" method="POST" class="require-confirm" data-confirm-title="Delete lead?" data-confirm-text="This inquiry will be permanently removed." data-confirm-button="Yes, delete">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="text-danger border border-danger/30 hover:bg-danger/10 px-4 py-2 rounded-lg transition font-medium text-sm">
                    Delete Lead
                </button>
            </form>
        </div>
     <?php $__env->endSlot(); ?>

    <?php if(session('success')): ?>
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline"><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Lead Content -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden p-6 mb-6">
                <div class="mb-6 pb-6 border-b border-border">
                    <h3 class="text-xs text-secondary-text uppercase tracking-wider font-semibold mb-1">Message</h3>
                    <div class="text-primary-text text-base whitespace-pre-line leading-relaxed p-4 bg-gray-50 rounded-lg border border-border">
                        <?php echo e($lead->message); ?>

                    </div>
                </div>

                <div>
                    <h3 class="text-xs text-secondary-text uppercase tracking-wider font-semibold mb-3">Regarding</h3>
                    <?php if($lead->service_id): ?>
                        <div class="flex items-center p-4 border border-border rounded-lg bg-secondary-bg">
                            <div class="flex-grow">
                                <div class="text-xs font-bold text-primary mb-1">SERVICE INQUIRY</div>
                                <a href="<?php echo e(route('services.show', $lead->service->slug ?? '#')); ?>" class="font-medium text-dark hover:underline" target="_blank">
                                    <?php echo e($lead->service->title ?? 'Deleted Service'); ?>

                                </a>
                            </div>
                        </div>
                    <?php elseif($lead->buy_request_id): ?>
                        <div class="flex items-center p-4 border border-border rounded-lg bg-secondary-bg">
                            <div class="flex-grow">
                                <div class="text-xs font-bold text-success mb-1">BUY REQUEST OFFER</div>
                                <a href="<?php echo e(route('buy-requests.show', $lead->buyRequest->id ?? '#')); ?>" class="font-medium text-dark hover:underline" target="_blank">
                                    <?php echo e($lead->buyRequest->title ?? 'Deleted Request'); ?>

                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="p-4 border border-border rounded-lg bg-secondary-bg text-dark font-medium">
                            General Inquiry / Contact Form
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar Details -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden p-6 sticky top-6">
                
                <form action="<?php echo e(route('admin.leads.update', $lead)); ?>" method="POST" class="mb-8">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <label class="block text-xs text-secondary-text uppercase tracking-wider font-semibold mb-2">Update Status</label>
                    <div class="flex space-x-2">
                        <select name="status" class="flex-grow border-border rounded-lg text-sm focus:ring-primary focus:border-primary">
                            <option value="new" <?php echo e($lead->status === 'new' ? 'selected' : ''); ?>>New</option>
                            <option value="contacted" <?php echo e($lead->status === 'contacted' ? 'selected' : ''); ?>>Contacted</option>
                            <option value="negotiating" <?php echo e($lead->status === 'negotiating' ? 'selected' : ''); ?>>Negotiating</option>
                            <option value="completed" <?php echo e($lead->status === 'completed' ? 'selected' : ''); ?>>Completed</option>
                            <option value="closed" <?php echo e($lead->status === 'closed' ? 'selected' : ''); ?>>Closed</option>
                        </select>
                        <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-hover transition">Save</button>
                    </div>
                </form>

                <h3 class="text-xs text-secondary-text uppercase tracking-wider font-semibold mb-4">Contact Information</h3>
                
                <div class="space-y-4">
                    <div>
                        <div class="text-xs text-secondary-text">Name</div>
                        <div class="font-medium text-dark"><?php echo e($lead->name); ?></div>
                    </div>
                    
                    <div>
                        <div class="text-xs text-secondary-text">Email Address</div>
                        <div class="font-medium text-dark">
                            <a href="mailto:<?php echo e($lead->email); ?>" class="text-primary hover:underline"><?php echo e($lead->email); ?></a>
                        </div>
                    </div>
                    
                    <div class="pt-4 border-t border-border">
                        <div class="text-xs text-secondary-text mb-1 flex items-center">
                            Preferred Contact Method
                            <?php if($lead->contact_method === 'telegram'): ?>
                                <span class="ml-2 text-[#0088cc]"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0a12 12 0 00-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 01.171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.5 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.888-.662 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg></span>
                            <?php elseif($lead->contact_method === 'whatsapp'): ?>
                                <span class="ml-2 text-[#25D366]"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg></span>
                            <?php endif; ?>
                        </div>
                        <div class="font-bold text-lg text-primary capitalize"><?php echo e($lead->contact_method); ?></div>
                        <div class="font-medium text-dark bg-gray-50 p-2 rounded border border-border mt-1"><?php echo e($lead->contact_details); ?></div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-border">
                    <div class="text-xs text-secondary-text mb-1">Submitted On</div>
                    <div class="font-medium text-dark"><?php echo e($lead->created_at->format('M d, Y h:i A')); ?></div>
                </div>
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
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\admin\leads\show.blade.php ENDPATH**/ ?>