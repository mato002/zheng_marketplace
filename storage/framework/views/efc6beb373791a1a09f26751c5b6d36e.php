<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" dir="<?php echo e(\App\Support\LocaleManager::currentMeta()['dir'] ?? 'ltr'); ?>">
    <head>
        <?php echo $__env->make('partials.seo-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <style>
            .hide-scrollbar::-webkit-scrollbar {
                display: none;
            }
            .hide-scrollbar {
                -ms-overflow-style: none;  /* IE and Edge */
                scrollbar-width: none;  /* Firefox */
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-secondary-bg flex flex-col min-h-screen text-primary-text pb-20 lg:pb-0">
        
        <!-- Header / Navigation -->
        <header class="glass-nav sticky top-0 z-50 transition-all duration-300 w-full">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16 sm:h-20">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center">
                        <a href="<?php echo e(route('home')); ?>" data-turbo-frame="main-content" class="flex items-center font-heading font-extrabold text-xl sm:text-2xl tracking-tight">
                            <?php if (isset($component)) { $__componentOriginal0e3e854f1972cb532cc8b5bc0ace80b0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0e3e854f1972cb532cc8b5bc0ace80b0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site-logo','data' => ['class' => 'text-xl sm:text-2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-xl sm:text-2xl']); ?>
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
                    </div>

                    <!-- Desktop Navigation -->
                    <nav class="hidden lg:flex space-x-4 sm:space-x-6 items-center site-desktop-nav">
                        <a href="<?php echo e(route('home')); ?>" data-turbo-frame="main-content" data-nav-match="/" class="text-secondary-text hover:text-primary font-medium transition whitespace-nowrap text-sm <?php echo e(request()->routeIs('home') ? 'text-primary' : ''); ?>"><?php echo e(__('site.nav.home')); ?></a>
                        <a href="<?php echo e(route('services.index')); ?>" data-turbo-frame="main-content" data-nav-match="/services,/checkout,/pay,/cart" class="text-secondary-text hover:text-primary font-medium transition whitespace-nowrap text-sm <?php echo e(request()->routeIs('services.*', 'checkout.*', 'cart.*') ? 'text-primary' : ''); ?>"><?php echo e(__('site.nav.services')); ?></a>
                        <a href="<?php echo e(route('buy-requests.index')); ?>" data-turbo-frame="main-content" data-nav-match="/buy-requests" class="text-secondary-text hover:text-primary font-medium transition whitespace-nowrap text-sm <?php echo e(request()->routeIs('buy-requests.*') ? 'text-primary' : ''); ?>"><?php echo e(__('site.nav.buy_requests')); ?></a>
                        <a href="<?php echo e(route('categories.index')); ?>" data-turbo-frame="main-content" data-nav-match="/categories" class="text-secondary-text hover:text-primary font-medium transition whitespace-nowrap text-sm <?php echo e(request()->routeIs('categories.*') ? 'text-primary' : ''); ?>"><?php echo e(__('site.nav.categories')); ?></a>
                        <a href="<?php echo e(route('countries.index')); ?>" data-turbo-frame="main-content" data-nav-match="/countries" class="text-secondary-text hover:text-primary font-medium transition whitespace-nowrap text-sm <?php echo e(request()->routeIs('countries.*') ? 'text-primary' : ''); ?>"><?php echo e(__('site.nav.countries')); ?></a>
                    </nav>

                    <!-- Desktop Actions -->
                    <div class="hidden lg:flex items-center space-x-2 sm:space-x-3">
                        <?php if (isset($component)) { $__componentOriginal8d3bff7d7383a45350f7495fc470d934 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d3bff7d7383a45350f7495fc470d934 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.language-switcher','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('language-switcher'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d3bff7d7383a45350f7495fc470d934)): ?>
<?php $attributes = $__attributesOriginal8d3bff7d7383a45350f7495fc470d934; ?>
<?php unset($__attributesOriginal8d3bff7d7383a45350f7495fc470d934); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d3bff7d7383a45350f7495fc470d934)): ?>
<?php $component = $__componentOriginal8d3bff7d7383a45350f7495fc470d934; ?>
<?php unset($__componentOriginal8d3bff7d7383a45350f7495fc470d934); ?>
<?php endif; ?>
                        <a href="<?php echo e(route('cart.index')); ?>" data-turbo-frame="main-content" data-nav-match="/cart" class="relative p-2 text-secondary-text hover:text-primary transition rounded-lg hover:bg-primary/5" title="<?php echo e(__('site.nav.cart')); ?>">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <?php if(($cartCount ?? 0) > 0): ?>
                                <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 flex items-center justify-center bg-primary text-white text-[10px] font-bold rounded-full"><?php echo e($cartCount > 9 ? '9+' : $cartCount); ?></span>
                            <?php endif; ?>
                        </a>
                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(route('account.dashboard')); ?>" data-turbo="false" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-secondary-text hover:text-primary hover:bg-primary/5 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                <span class="max-w-[100px] truncate"><?php echo e(auth()->user()->name); ?></span>
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" data-turbo="false" class="text-sm font-medium text-secondary-text hover:text-primary px-3 py-2 transition"><?php echo e(__('site.nav.sign_in')); ?></a>
                            <a href="<?php echo e(route('register')); ?>" data-turbo="false" class="text-sm font-medium text-primary border border-primary/30 hover:bg-primary/5 px-3 py-2 rounded-lg transition"><?php echo e(__('site.nav.register')); ?></a>
                        <?php endif; ?>
                        <a href="<?php echo e(route('contact.show')); ?>" data-turbo-frame="main-content" class="btn-primary text-sm px-4 py-2">
                            <?php echo e(__('site.nav.contact_us')); ?>

                        </a>
                    </div>

                    <!-- Mobile Actions -->
                    <div class="flex items-center gap-1 lg:hidden">
                        <?php if (isset($component)) { $__componentOriginal8d3bff7d7383a45350f7495fc470d934 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d3bff7d7383a45350f7495fc470d934 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.language-switcher','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('language-switcher'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d3bff7d7383a45350f7495fc470d934)): ?>
<?php $attributes = $__attributesOriginal8d3bff7d7383a45350f7495fc470d934; ?>
<?php unset($__attributesOriginal8d3bff7d7383a45350f7495fc470d934); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d3bff7d7383a45350f7495fc470d934)): ?>
<?php $component = $__componentOriginal8d3bff7d7383a45350f7495fc470d934; ?>
<?php unset($__componentOriginal8d3bff7d7383a45350f7495fc470d934); ?>
<?php endif; ?>
                        <a href="<?php echo e(route('cart.index')); ?>" data-turbo-frame="main-content" class="relative p-2 text-primary-text hover:text-primary">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <?php if(($cartCount ?? 0) > 0): ?>
                                <span class="absolute top-0 right-0 min-w-[16px] h-4 px-1 flex items-center justify-center bg-primary text-white text-[9px] font-bold rounded-full"><?php echo e($cartCount > 9 ? '9+' : $cartCount); ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="<?php echo e(auth()->check() ? route('account.dashboard') : route('login')); ?>" data-turbo="false" class="text-primary-text hover:text-primary p-2">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </a>
                    </div>
                </div>
            </div>

        </header>

        <!-- Main Content (Turbo Frame) -->
        <turbo-frame id="main-content" data-turbo-action="advance" class="turbo-frame-shell flex-grow w-full block">
            <span class="hidden" data-page-title="<?php echo e(\App\Support\Seo::pageTitle(trim($__env->yieldContent('title')) ?: null)); ?>"></span>
            <main class="w-full">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
            <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </turbo-frame>

        <!-- Footer -->
        <footer class="bg-dark text-white pt-16 pb-8">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-8 md:gap-12 mb-12">
                    <!-- Brand -->
                    <div class="col-span-2 lg:col-span-1">
                        <a href="<?php echo e(route('home')); ?>" data-turbo-frame="main-content" class="flex items-center mb-4 md:mb-6 font-heading font-extrabold text-2xl tracking-tight">
                            <?php if (isset($component)) { $__componentOriginal0e3e854f1972cb532cc8b5bc0ace80b0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0e3e854f1972cb532cc8b5bc0ace80b0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site-logo','data' => ['variant' => 'light','class' => 'text-2xl text-white','imgClass' => 'h-9 w-9 flex-shrink-0 rounded object-cover']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'light','class' => 'text-2xl text-white','img-class' => 'h-9 w-9 flex-shrink-0 rounded object-cover']); ?>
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
                        <p class="text-gray-400 text-sm leading-relaxed mb-6">
                            <?php echo e(\App\Models\Setting::get('footer_text', 'Your trusted partner for verified digital identities.')); ?>

                        </p>
                        
                        <?php if (isset($component)) { $__componentOriginaldd77eb4e9a4085aaffcb79687a641e17 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldd77eb4e9a4085aaffcb79687a641e17 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.contact-channels','data' => ['variant' => 'icons','class' => 'flex items-center flex-wrap gap-3 mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('contact-channels'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'icons','class' => 'flex items-center flex-wrap gap-3 mt-2']); ?>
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
                    
                    <div>
                        <h4 class="font-heading font-semibold text-lg mb-4"><?php echo e(__('site.footer.quick_links')); ?></h4>
                        <ul class="space-y-3 text-sm text-gray-400">
                            <li><a href="<?php echo e(route('services.index')); ?>" data-turbo-frame="main-content" class="hover:text-primary transition"><?php echo e(__('site.footer.all_services')); ?></a></li>
                            <li><a href="<?php echo e(route('buy-requests.index')); ?>" data-turbo-frame="main-content" class="hover:text-primary transition"><?php echo e(__('site.nav.buy_requests')); ?></a></li>
                            <li><a href="<?php echo e(route('categories.index')); ?>" data-turbo-frame="main-content" class="hover:text-primary transition"><?php echo e(__('site.nav.categories')); ?></a></li>
                            <li><a href="<?php echo e(route('countries.index')); ?>" data-turbo-frame="main-content" class="hover:text-primary transition"><?php echo e(__('site.nav.countries')); ?></a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-heading font-semibold text-lg mb-4"><?php echo e(__('site.footer.top_categories')); ?></h4>
                        <ul class="space-y-3 text-sm text-gray-400">
                            <?php $__currentLoopData = $footerCategories ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $footerCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><a href="<?php echo e(route('categories.show', $footerCategory->slug)); ?>" data-turbo-frame="main-content" class="hover:text-primary transition"><?php echo e($footerCategory->name); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-heading font-semibold text-lg mb-4"><?php echo e(__('site.footer.support')); ?></h4>
                        <ul class="space-y-3 text-sm text-gray-400">
                            <li><a href="<?php echo e(route('contact.show')); ?>" data-turbo-frame="main-content" class="hover:text-primary transition"><?php echo e(__('site.nav.contact_us')); ?></a></li>
                            <li><a href="<?php echo e(route('orders.lookup')); ?>" data-turbo-frame="main-content" class="hover:text-primary transition"><?php echo e(__('site.footer.find_order')); ?></a></li>
                            <?php if(auth()->guard()->check()): ?>
                                <li><a href="<?php echo e(route('account.dashboard')); ?>" data-turbo="false" class="hover:text-primary transition"><?php echo e(__('site.nav.my_account')); ?></a></li>
                            <?php endif; ?>
                            <?php if(isset($footerPages)): ?>
                                <?php $__currentLoopData = $footerPages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fPage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><a href="<?php echo e(route('pages.show', $fPage->slug)); ?>" data-turbo-frame="main-content" class="hover:text-primary transition"><?php echo e($fPage->title); ?></a></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
                    <p>
                        <a href="https://mathiasodhiambo.netlify.app/" target="_blank" rel="noopener" data-turbo="false" class="hover:text-white transition">
                            &copy; <?php echo e(date('Y')); ?> <?php echo e(\App\Models\Setting::get('site_name', 'Zheng Marketplace')); ?>. <?php echo e(__('site.footer.all_rights')); ?>

                        </a>
                    </p>
                    <?php if (isset($component)) { $__componentOriginaldd77eb4e9a4085aaffcb79687a641e17 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldd77eb4e9a4085aaffcb79687a641e17 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.contact-channels','data' => ['variant' => 'links','class' => 'flex flex-wrap justify-center gap-x-6 gap-y-2 mt-4 md:mt-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('contact-channels'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'links','class' => 'flex flex-wrap justify-center gap-x-6 gap-y-2 mt-4 md:mt-0']); ?>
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
        </footer>

        <!-- Mobile Bottom Navigation Bar -->
        <div class="site-mobile-nav lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-border z-50 px-2 sm:px-6 pb-safe pt-1 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]" x-data="{ moreOpen: false }" @click="if ($event.target.closest('a[data-turbo-frame]')) moreOpen = false">
            <!-- More Menu — less-used pages -->
            <div x-show="moreOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4" @click.away="moreOpen = false" class="absolute bottom-full left-0 right-0 bg-white border-t border-border rounded-t-2xl shadow-lg px-4 py-5 mb-0" style="display: none;">
                <div class="grid grid-cols-2 gap-3 text-center">
                    <a href="<?php echo e(route('countries.index')); ?>" data-turbo-frame="main-content" data-nav-match="/countries" class="flex flex-col items-center gap-1.5 p-3 rounded-xl hover:bg-secondary-bg transition <?php echo e(request()->routeIs('countries.*') ? 'bg-primary/5' : ''); ?>">
                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-xs font-medium text-primary-text"><?php echo e(__('site.nav.countries')); ?></span>
                    </a>
                    <a href="<?php echo e(route('contact.show')); ?>" data-turbo-frame="main-content" data-nav-match="/contact" class="flex flex-col items-center gap-1.5 p-3 rounded-xl hover:bg-secondary-bg transition <?php echo e(request()->routeIs('contact.*') ? 'bg-primary/5' : ''); ?>">
                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <span class="text-xs font-medium text-primary-text"><?php echo e(__('site.nav.contact')); ?></span>
                    </a>
                </div>
            </div>

            <div class="flex justify-between items-center h-16">
                <!-- Home -->
                <a href="<?php echo e(route('home')); ?>" data-turbo-frame="main-content" data-nav-match="/" class="site-nav-item flex flex-col items-center justify-center w-full h-full text-xs font-medium <?php echo e(request()->routeIs('home') ? 'text-primary' : 'text-secondary-text hover:text-primary-text'); ?>">
                    <svg class="w-6 h-6 mb-1" fill="<?php echo e(request()->routeIs('home') ? 'currentColor' : 'none'); ?>" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <?php echo e(__('site.nav.home')); ?>

                </a>
                
                <!-- Services -->
                <a href="<?php echo e(route('services.index')); ?>" data-turbo-frame="main-content" data-nav-match="/services,/checkout,/pay,/cart" class="site-nav-item flex flex-col items-center justify-center w-full h-full text-xs font-medium <?php echo e(request()->routeIs('services.*', 'checkout.*', 'cart.*') ? 'text-primary' : 'text-secondary-text hover:text-primary-text'); ?>">
                    <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <?php echo e(__('site.nav.services')); ?>

                </a>
                
                <!-- Buy Requests FAB -->
                <div class="flex flex-col items-center justify-center w-full h-full relative">
                    <a href="<?php echo e(route('buy-requests.index')); ?>" data-turbo-frame="main-content" data-nav-match="/buy-requests" class="site-nav-fab absolute -top-6 flex items-center justify-center w-14 h-14 bg-primary text-white rounded-full shadow-lg shadow-primary/40 hover:bg-primary-hover transition transform hover:scale-105 <?php echo e(request()->routeIs('buy-requests.*') ? 'ring-2 ring-primary ring-offset-2' : ''); ?>">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </a>
                    <span data-nav-label="/buy-requests" class="text-[10px] font-medium mt-8 <?php echo e(request()->routeIs('buy-requests.*') ? 'text-primary' : 'text-secondary-text'); ?>"><?php echo e(__('site.nav.requests')); ?></span>
                </div>
                
                <!-- Categories -->
                <a href="<?php echo e(route('categories.index')); ?>" data-turbo-frame="main-content" data-nav-match="/categories" class="site-nav-item flex flex-col items-center justify-center w-full h-full text-xs font-medium <?php echo e(request()->routeIs('categories.*') ? 'text-primary' : 'text-secondary-text hover:text-primary-text'); ?>">
                    <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <?php echo e(__('site.nav.categories')); ?>

                </a>
                
                <!-- More -->
                <button @click="moreOpen = !moreOpen" type="button" data-nav-match="/countries,/contact" class="site-nav-more flex flex-col items-center justify-center w-full h-full text-xs font-medium focus:outline-none <?php echo e(request()->routeIs('countries.*', 'contact.*') ? 'text-primary' : 'text-secondary-text hover:text-primary-text'); ?>" :class="moreOpen ? 'text-primary' : ''">
                    <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"></path></svg>
                    <?php echo e(__('site.nav.more')); ?>

                </button>
            </div>
        </div>
    </body>
</html>
<?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views\layouts\public.blade.php ENDPATH**/ ?>