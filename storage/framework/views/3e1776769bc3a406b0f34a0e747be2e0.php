<?php $__env->startSection('title', __('site.contact.title')); ?>
<?php $__env->startSection('meta_description', __('site.contact.page_desc')); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-secondary-bg py-16 sm:py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-12" data-reveal>
            <h1 class="text-4xl font-heading font-bold text-dark mb-4"><?php echo e(__('site.contact.page_title')); ?></h1>
            <p class="text-lg text-secondary-text"><?php echo e(__('site.contact.page_desc')); ?></p>
        </div>

        <?php if(session('success')): ?>
            <div class="mb-8 bg-success/10 border border-success/20 text-success px-6 py-4 rounded-xl text-center font-medium">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="bg-white rounded-3xl shadow-xl border border-border overflow-hidden" data-reveal="scale">
            <div class="grid grid-cols-1 md:grid-cols-5">
                
                <div class="md:col-span-2 bg-dark text-white p-8 sm:p-10 flex flex-col justify-between">
                    <div>
                        <h3 class="text-2xl font-heading font-bold mb-6"><?php echo e(__('site.contact.direct_communication')); ?></h3>
                        <p class="text-gray-400 mb-8 leading-relaxed">
                            <?php echo e(__('site.contact.direct_communication_desc')); ?>

                        </p>

                        <?php if (isset($component)) { $__componentOriginaldd77eb4e9a4085aaffcb79687a641e17 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldd77eb4e9a4085aaffcb79687a641e17 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.contact-channels','data' => ['class' => 'grid grid-cols-1 gap-3']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('contact-channels'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'grid grid-cols-1 gap-3']); ?>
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

                <div class="md:col-span-3 p-8 sm:p-10">
                    <form action="<?php echo e(route('contact.submit')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        
                        <?php if(request('service_id')): ?>
                            <input type="hidden" name="service_id" value="<?php echo e(request('service_id')); ?>">
                            <div class="mb-6 p-4 bg-primary/10 border border-primary/20 rounded-lg text-primary-text font-medium text-sm">
                                <?php echo e(__('site.contact.inquiring_service')); ?>

                            </div>
                        <?php endif; ?>

                        <?php if(request('buy_request_id')): ?>
                            <input type="hidden" name="buy_request_id" value="<?php echo e(request('buy_request_id')); ?>">
                            <div class="mb-6 p-4 bg-success/10 border border-success/20 text-success-text font-medium text-sm">
                                <?php echo e(__('site.contact.submitting_offer')); ?>

                            </div>
                        <?php endif; ?>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-primary-text mb-2"><?php echo e(__('site.contact.your_name')); ?></label>
                                <input type="text" name="name" id="name" value="<?php echo e(old('name')); ?>" required class="form-input">
                                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger text-xs mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-primary-text mb-2"><?php echo e(__('site.contact.email_address')); ?></label>
                                <input type="email" name="email" id="email" value="<?php echo e(old('email')); ?>" required class="form-input">
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger text-xs mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="contact_method" class="block text-sm font-medium text-primary-text mb-2"><?php echo e(__('site.contact.how_reply')); ?></label>
                                <select name="contact_method" id="contact_method" required class="form-select">
                                    <?php $__currentLoopData = collect(\App\Support\ContactChannels::configured())->where('enabled', true)->unique('platform'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $channel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($channel['platform']); ?>" <?php echo e(old('contact_method') === $channel['platform'] ? 'selected' : ''); ?>><?php echo e($channel['label']); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <option value="email" <?php echo e(old('contact_method') === 'email' ? 'selected' : ''); ?>><?php echo e(__('site.checkout.email')); ?></option>
                                </select>
                                <?php $__errorArgs = ['contact_method'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger text-xs mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            
                            <div>
                                <label for="contact_details" class="block text-sm font-medium text-primary-text mb-2"><?php echo e(__('site.contact.username_phone')); ?></label>
                                <input type="text" name="contact_details" id="contact_details" value="<?php echo e(old('contact_details')); ?>" required class="form-input" placeholder="<?php echo e(__('site.contact.username_placeholder')); ?>">
                                <?php $__errorArgs = ['contact_details'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger text-xs mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <div class="mb-8">
                            <label for="message" class="block text-sm font-medium text-primary-text mb-2"><?php echo e(__('site.contact.your_message')); ?></label>
                            <textarea name="message" id="message" rows="5" required class="form-textarea"><?php echo e(old('message')); ?></textarea>
                            <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger text-xs mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <button type="submit" class="w-full btn-primary text-lg py-4">
                            <?php echo e(__('site.contact.send_message')); ?>

                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\frontend\contact.blade.php ENDPATH**/ ?>