<section>
    <header class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-medium text-primary-text">
                <?php echo e(__('Active sessions')); ?>

            </h2>
            <p class="mt-1 text-sm text-secondary-text">
                <?php echo e(__('Devices currently signed in to your account. End any session you do not recognize.')); ?>

            </p>
        </div>

        <?php if($databaseSessionsEnabled && $sessions->where('is_current', false)->isNotEmpty()): ?>
            <form method="POST" action="<?php echo e(route('profile.sessions.destroy-others')); ?>" class="require-confirm" data-confirm-title="End other sessions?" data-confirm-text="All other devices will be signed out immediately." data-confirm-button="Yes, end them">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="text-sm font-medium text-danger hover:underline whitespace-nowrap">
                    <?php echo e(__('End all other sessions')); ?>

                </button>
            </form>
        <?php endif; ?>
    </header>

    <?php if(session('status') === 'session-revoked'): ?>
        <p class="mt-4 text-sm text-success"><?php echo e(__('Session ended.')); ?></p>
    <?php endif; ?>

    <?php if(session('status') === 'other-sessions-revoked'): ?>
        <p class="mt-4 text-sm text-success">
            <?php echo e(trans_choice(':count other session ended.|:count other sessions ended.', (int) session('revoked_count', 0), ['count' => (int) session('revoked_count', 0)])); ?>

        </p>
    <?php endif; ?>

    <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['class' => 'mt-4','messages' => $errors->get('sessions')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mt-4','messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('sessions'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>

    <?php if (! ($databaseSessionsEnabled)): ?>
        <div class="mt-4 rounded-lg border border-warning/30 bg-warning/5 px-4 py-3 text-sm text-secondary-text">
            <?php echo e(__('Active session tracking requires database sessions. Set SESSION_DRIVER=database in your environment.')); ?>

        </div>
    <?php else: ?>
        <div class="mt-5 space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex flex-col sm:flex-row sm:items-center gap-3 rounded-xl border border-border bg-secondary-bg/40 px-4 py-3">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm font-semibold text-primary-text"><?php echo e($session->device); ?></p>
                            <?php if($session->is_current): ?>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide bg-success/10 text-success border border-success/20">
                                    <?php echo e(__('This device')); ?>

                                </span>
                            <?php endif; ?>
                        </div>
                        <p class="text-xs text-secondary-text mt-0.5">
                            <?php echo e($session->ip_address ?: __('Unknown IP')); ?>

                            · <?php echo e(__('Last active')); ?> <?php echo e($session->last_active_for_humans); ?>

                        </p>
                    </div>
                    <?php if (! ($session->is_current)): ?>
                        <form method="POST" action="<?php echo e(route('profile.sessions.destroy', $session->id)); ?>" class="require-confirm" data-confirm-title="End this session?" data-confirm-text="That device will be signed out immediately." data-confirm-button="Yes, end it">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="text-sm font-medium text-danger hover:bg-danger/10 px-3 py-2 rounded-lg transition">
                                <?php echo e(__('End session')); ?>

                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="rounded-xl border border-dashed border-border px-4 py-8 text-center text-sm text-secondary-text">
                    <?php echo e(__('No active sessions found.')); ?>

                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\profile\partials\active-sessions.blade.php ENDPATH**/ ?>