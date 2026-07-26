<aside class="w-full lg:w-64 flex-shrink-0">
    <div class="bg-white rounded-2xl border border-border shadow-sm p-4 sm:p-5">
        <div class="flex items-center gap-3 mb-5 pb-5 border-b border-border">
            <?php if (isset($component)) { $__componentOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.user-avatar','data' => ['user' => auth()->user(),'size' => 'md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('user-avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user()),'size' => 'md']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e)): ?>
<?php $attributes = $__attributesOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e; ?>
<?php unset($__attributesOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e)): ?>
<?php $component = $__componentOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e; ?>
<?php unset($__componentOriginalaa6ddd3b8ee0acee5a2d1d7ac5c7e40e); ?>
<?php endif; ?>
            <div class="min-w-0">
                <p class="font-medium text-dark truncate"><?php echo e(auth()->user()->name); ?></p>
                <p class="text-xs text-secondary-text truncate"><?php echo e(auth()->user()->email); ?></p>
            </div>
        </div>
        <nav class="space-y-1">
            <a href="<?php echo e(route('account.dashboard')); ?>" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition <?php echo e(request()->routeIs('account.dashboard') ? 'bg-primary/10 text-primary' : 'text-secondary-text hover:bg-gray-50 hover:text-dark'); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <?php echo e(__('site.account.dashboard')); ?>

            </a>
            <a href="<?php echo e(route('account.orders.index')); ?>" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition <?php echo e(request()->routeIs('account.orders.*') ? 'bg-primary/10 text-primary' : 'text-secondary-text hover:bg-gray-50 hover:text-dark'); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <?php echo e(__('site.account.my_orders')); ?>

            </a>
            <a href="<?php echo e(route('account.wishlist')); ?>" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition <?php echo e(request()->routeIs('account.wishlist') ? 'bg-primary/10 text-primary' : 'text-secondary-text hover:bg-gray-50 hover:text-dark'); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                <?php echo e(__('site.account.wishlist')); ?>

            </a>
            <a href="<?php echo e(route('account.tickets.index')); ?>" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition <?php echo e(request()->routeIs('account.tickets.*') ? 'bg-primary/10 text-primary' : 'text-secondary-text hover:bg-gray-50 hover:text-dark'); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                <?php echo e(__('site.account.tickets')); ?>

            </a>
            <a href="<?php echo e(route('account.notifications')); ?>" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition <?php echo e(request()->routeIs('account.notifications') ? 'bg-primary/10 text-primary' : 'text-secondary-text hover:bg-gray-50 hover:text-dark'); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                <?php echo e(__('site.account.notifications')); ?>

                <?php if(($unread = auth()->user()->unreadNotifications()->count()) > 0): ?>
                    <span class="ml-auto text-[10px] font-bold bg-primary text-white rounded-full min-w-[1.25rem] h-5 px-1.5 flex items-center justify-center"><?php echo e($unread > 9 ? '9+' : $unread); ?></span>
                <?php endif; ?>
            </a>
            <a href="<?php echo e(route('profile.edit')); ?>" data-turbo="false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition <?php echo e(request()->routeIs('profile.*') ? 'bg-primary/10 text-primary' : 'text-secondary-text hover:bg-gray-50 hover:text-dark'); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <?php echo e(__('site.account.profile')); ?>

            </a>
            <?php if(auth()->user()->isAdmin()): ?>
                <a href="<?php echo e(route('admin.dashboard')); ?>" data-turbo="false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium text-secondary-text hover:bg-gray-50 hover:text-dark transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <?php echo e(__('site.account.admin_panel')); ?>

                </a>
            <?php elseif(auth()->user()->isSeller()): ?>
                <a href="<?php echo e(route('seller.dashboard')); ?>" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition <?php echo e(request()->routeIs('seller.*') ? 'bg-primary/10 text-primary' : 'text-secondary-text hover:bg-gray-50 hover:text-dark'); ?>">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <?php echo e(__('site.seller.title')); ?>

                </a>
            <?php endif; ?>
        </nav>
    </div>
</aside>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/frontend/account/partials/sidebar.blade.php ENDPATH**/ ?>