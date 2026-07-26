<!-- Desktop Sidebar — dark MJS admin style -->
<aside class="admin-sidebar absolute z-20 flex flex-col w-64 h-screen px-3 overflow-hidden bg-dark text-white/70 lg:static transition-transform duration-300 ease-in-out"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
       @click="if ($event.target.closest('a[data-turbo-frame]')) sidebarOpen = false">
    <div class="flex items-center justify-between lg:justify-center flex-shrink-0 px-2 py-6 bg-dark border-b border-white/10">
        <a href="<?php echo e(route('admin.dashboard')); ?>" data-turbo-frame="admin-content" class="inline-flex items-center min-w-0">
            <?php if (isset($component)) { $__componentOriginal0e3e854f1972cb532cc8b5bc0ace80b0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0e3e854f1972cb532cc8b5bc0ace80b0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site-logo','data' => ['variant' => 'light','class' => 'text-lg','imgClass' => 'h-8 w-8 flex-shrink-0 rounded object-cover']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'light','class' => 'text-lg','img-class' => 'h-8 w-8 flex-shrink-0 rounded object-cover']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0e3e854f1972cb532cc8b5bc0ace80b0)): ?>
<?php $attributes = $__attributesOriginal0e3e854f1972cb532cc8b5bc0ace80b0; ?>
<?php unset($__attributesOriginal0e3e854f1972cb532cc8b5bc0ace80b0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0e3e854f1972cb532cc8b5bc0ace80b0)): ?>
<?php $component = $__componentOriginal0e3e854f1972cb532cc8b5bc0ace80b0; ?>
<?php unset($__componentOriginal0e3e854f1972cb532cc8b5bc0ace80b0); ?>
<?php endif; ?>
        </a>
        <button @click="sidebarOpen = false" class="lg:hidden text-white/60 hover:text-white focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <div class="flex-1 min-h-0 overflow-y-auto pt-4 pb-8">
        <nav class="space-y-1">
            <?php if (isset($component)) { $__componentOriginal587edaf313e0ec074acea90d82299dd9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal587edaf313e0ec074acea90d82299dd9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-nav-link','data' => ['href' => route('admin.dashboard'),'active' => request()->routeIs('admin.dashboard')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.dashboard')),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.dashboard'))]); ?>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span class="mx-2 font-medium">Dashboard</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $attributes = $__attributesOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__attributesOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $component = $__componentOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__componentOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal587edaf313e0ec074acea90d82299dd9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal587edaf313e0ec074acea90d82299dd9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-nav-link','data' => ['href' => route('admin.users.index'),'active' => request()->routeIs('admin.users.*')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.users.index')),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.users.*'))]); ?>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span class="mx-2 font-medium">Users</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $attributes = $__attributesOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__attributesOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $component = $__componentOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__componentOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal587edaf313e0ec074acea90d82299dd9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal587edaf313e0ec074acea90d82299dd9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-nav-link','data' => ['href' => route('admin.services.index'),'active' => request()->routeIs('admin.services.*')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.services.index')),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.services.*'))]); ?>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <span class="mx-2 font-medium">Services</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $attributes = $__attributesOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__attributesOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $component = $__componentOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__componentOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal587edaf313e0ec074acea90d82299dd9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal587edaf313e0ec074acea90d82299dd9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-nav-link','data' => ['href' => route('admin.buy-requests.index'),'active' => request()->routeIs('admin.buy-requests.*')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.buy-requests.index')),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.buy-requests.*'))]); ?>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 0a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                <span class="mx-2 font-medium">Buy Requests</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $attributes = $__attributesOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__attributesOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $component = $__componentOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__componentOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal587edaf313e0ec074acea90d82299dd9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal587edaf313e0ec074acea90d82299dd9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-nav-link','data' => ['href' => route('admin.reviews.index'),'active' => request()->routeIs('admin.reviews.*')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.reviews.index')),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.reviews.*'))]); ?>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                <span class="mx-2 font-medium">Reviews</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $attributes = $__attributesOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__attributesOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $component = $__componentOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__componentOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal587edaf313e0ec074acea90d82299dd9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal587edaf313e0ec074acea90d82299dd9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-nav-link','data' => ['href' => route('admin.leads.index'),'active' => request()->routeIs('admin.leads.*')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.leads.index')),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.leads.*'))]); ?>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <span class="mx-2 font-medium">Leads & Inquiries</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $attributes = $__attributesOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__attributesOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $component = $__componentOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__componentOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal587edaf313e0ec074acea90d82299dd9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal587edaf313e0ec074acea90d82299dd9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-nav-link','data' => ['href' => route('admin.categories.index'),'active' => request()->routeIs('admin.categories.*')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.categories.index')),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.categories.*'))]); ?>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                <span class="mx-2 font-medium">Categories</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $attributes = $__attributesOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__attributesOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $component = $__componentOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__componentOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal587edaf313e0ec074acea90d82299dd9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal587edaf313e0ec074acea90d82299dd9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-nav-link','data' => ['href' => route('admin.countries.index'),'active' => request()->routeIs('admin.countries.*')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.countries.index')),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.countries.*'))]); ?>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="mx-2 font-medium">Countries</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $attributes = $__attributesOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__attributesOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $component = $__componentOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__componentOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal587edaf313e0ec074acea90d82299dd9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal587edaf313e0ec074acea90d82299dd9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-nav-link','data' => ['href' => route('admin.orders.index'),'active' => request()->routeIs('admin.orders.*')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.orders.index')),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.orders.*'))]); ?>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                <span class="mx-2 font-medium">Orders</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $attributes = $__attributesOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__attributesOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $component = $__componentOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__componentOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal587edaf313e0ec074acea90d82299dd9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal587edaf313e0ec074acea90d82299dd9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-nav-link','data' => ['href' => route('admin.tickets.index'),'active' => request()->routeIs('admin.tickets.*')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.tickets.index')),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.tickets.*'))]); ?>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span class="mx-2 font-medium">Support Tickets</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $attributes = $__attributesOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__attributesOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $component = $__componentOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__componentOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal587edaf313e0ec074acea90d82299dd9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal587edaf313e0ec074acea90d82299dd9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-nav-link','data' => ['href' => route('admin.moderation.index'),'active' => request()->routeIs('admin.moderation.*')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.moderation.index')),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.moderation.*'))]); ?>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="mx-2 font-medium">Moderation Queue</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $attributes = $__attributesOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__attributesOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $component = $__componentOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__componentOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal587edaf313e0ec074acea90d82299dd9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal587edaf313e0ec074acea90d82299dd9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-nav-link','data' => ['href' => route('admin.hero-slides.index'),'active' => request()->routeIs('admin.hero-slides.*')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.hero-slides.index')),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.hero-slides.*'))]); ?>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span class="mx-2 font-medium">Hero Slides</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $attributes = $__attributesOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__attributesOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $component = $__componentOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__componentOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal587edaf313e0ec074acea90d82299dd9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal587edaf313e0ec074acea90d82299dd9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-nav-link','data' => ['href' => route('admin.pages.index'),'active' => request()->routeIs('admin.pages.*')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.pages.index')),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.pages.*'))]); ?>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span class="mx-2 font-medium">Pages</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $attributes = $__attributesOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__attributesOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $component = $__componentOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__componentOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal587edaf313e0ec074acea90d82299dd9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal587edaf313e0ec074acea90d82299dd9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-nav-link','data' => ['href' => route('admin.settings.index'),'active' => request()->routeIs('admin.settings.*')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.settings.index')),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.settings.*'))]); ?>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span class="mx-2 font-medium">Settings</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $attributes = $__attributesOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__attributesOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal587edaf313e0ec074acea90d82299dd9)): ?>
<?php $component = $__componentOriginal587edaf313e0ec074acea90d82299dd9; ?>
<?php unset($__componentOriginal587edaf313e0ec074acea90d82299dd9); ?>
<?php endif; ?>
        </nav>
    </div>
</aside>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\layouts\sidebar.blade.php ENDPATH**/ ?>