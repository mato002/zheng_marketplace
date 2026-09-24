<?php $__env->startSection('title', __('site.buy_requests.title')); ?>
<?php $__env->startSection('meta_description', __('site.buy_requests.page_desc')); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border-b border-border py-6 sm:py-8 lg:py-12">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-2 sm:mb-4"><?php echo e(__('site.buy_requests.page_title')); ?></h1>
        <p class="text-xs sm:text-base text-secondary-text max-w-2xl hidden sm:block"><?php echo e(__('site.buy_requests.page_desc')); ?></p>
        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('buy-requests.create')); ?>" class="inline-flex mt-4 btn-primary"><?php echo e(__('site.buy_requests.post_request')); ?></a>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="inline-flex mt-4 text-sm font-medium text-primary hover:underline"><?php echo e(__('site.buy_requests.sign_in_to_post')); ?></a>
        <?php endif; ?>
    </div>
</div>

<div class="py-6 sm:py-10 bg-secondary-bg flex-grow" x-data="{ filterOpen: false }">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 sm:gap-8">
            
            <!-- Mobile Filter Trigger Button -->
            <div class="lg:hidden">
                <button @click="filterOpen = true" class="w-full flex items-center justify-center gap-2 bg-white border border-border rounded-xl px-3 py-2.5 text-xs sm:text-sm font-medium text-dark shadow-sm active:bg-gray-50 transition">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    <?php echo e(__('site.buy_requests.filter')); ?>

                    <?php if(request()->hasAny(['q', 'category', 'country'])): ?>
                        <span class="bg-primary text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">
                            <?php echo e(collect(['q', 'category', 'country'])->filter(fn($k) => request($k))->count()); ?>

                        </span>
                    <?php endif; ?>
                </button>
            </div>

            <!-- Mobile Bottom Sheet Overlay -->
            <div x-show="filterOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/40 z-[60] lg:hidden" @click="filterOpen = false" style="display: none;"></div>

            <!-- Mobile Bottom Sheet Panel -->
            <div x-show="filterOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full" class="fixed inset-x-0 bottom-0 z-[70] lg:hidden" style="display: none;">
                <div class="bg-white rounded-t-2xl shadow-2xl max-h-[85vh] flex flex-col">
                    <!-- Handle bar -->
                    <div class="flex justify-center pt-3 pb-1">
                        <div class="w-10 h-1 rounded-full bg-gray-300"></div>
                    </div>
                    <!-- Header -->
                    <div class="flex items-center justify-between px-5 py-3 border-b border-border">
                        <h3 class="text-lg font-heading font-semibold text-dark"><?php echo e(__('site.buy_requests.filter')); ?></h3>
                        <button @click="filterOpen = false" class="p-2 -mr-2 text-secondary-text hover:text-dark transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <!-- Filter Form -->
                    <div class="overflow-y-auto flex-1 px-5 py-5">
                        <form action="<?php echo e(route('buy-requests.index')); ?>" method="GET" class="space-y-5" id="mobileFilterForm">
                            <div>
                                <label class="block text-sm font-medium text-secondary-text mb-2"><?php echo e(__('site.filters.search_keyword')); ?></label>
                                <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="<?php echo e(__('site.filters.search_placeholder_requests')); ?>" class="form-input text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-secondary-text mb-2"><?php echo e(__('site.filters.category')); ?></label>
                                <select name="category" class="form-select text-sm">
                                    <option value=""><?php echo e(__('site.filters.all_categories')); ?></option>
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($cat->slug); ?>" <?php echo e(request('category') == $cat->slug ? 'selected' : ''); ?>><?php echo e($cat->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-secondary-text mb-2"><?php echo e(__('site.filters.country_origin')); ?></label>
                                <select name="country" class="form-select text-sm">
                                    <option value=""><?php echo e(__('site.filters.all_countries')); ?></option>
                                    <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($c->iso_code); ?>" <?php echo e(request('country') == $c->iso_code ? 'selected' : ''); ?>><?php echo e($c->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </form>
                    </div>
                    <!-- Footer Actions -->
                    <div class="px-5 py-4 border-t border-border flex gap-3 pb-safe">
                        <?php if(request()->hasAny(['q', 'category', 'country'])): ?>
                            <a href="<?php echo e(route('buy-requests.index')); ?>" class="flex-1 flex items-center justify-center border border-border rounded-xl py-3 text-sm font-medium text-secondary-text hover:bg-gray-50 transition"><?php echo e(__('site.filters.clear_all')); ?></a>
                        <?php endif; ?>
                        <button type="submit" form="mobileFilterForm" class="flex-1 bg-primary text-white rounded-xl py-3 text-sm font-medium hover:bg-primary-hover transition shadow-sm"><?php echo e(__('site.filters.apply_filters')); ?></button>
                    </div>
                </div>
            </div>

            <!-- Desktop Sidebar Filters -->
            <aside class="hidden lg:block w-full lg:w-1/4 xl:w-1/5 flex-shrink-0 lg:sticky lg:top-24 lg:self-start lg:z-10">
                <div class="bg-white rounded-xl shadow-sm border border-border p-6">
                    <h3 class="text-lg font-heading font-semibold text-dark flex items-center mb-6">
                        <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        <?php echo e(__('site.buy_requests.filter')); ?>

                    </h3>
                    
                    <form action="<?php echo e(route('buy-requests.index')); ?>" method="GET" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-secondary-text mb-2"><?php echo e(__('site.filters.search_keyword')); ?></label>
                            <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="<?php echo e(__('site.filters.search_placeholder_requests')); ?>" class="form-input text-sm" @input.debounce.500="$el.form.requestSubmit()">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-secondary-text mb-2"><?php echo e(__('site.filters.category')); ?></label>
                            <select name="category" class="form-select text-sm" @change="$el.form.requestSubmit()">
                                <option value=""><?php echo e(__('site.filters.all_categories')); ?></option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($cat->slug); ?>" <?php echo e(request('category') == $cat->slug ? 'selected' : ''); ?>><?php echo e($cat->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-secondary-text mb-2"><?php echo e(__('site.filters.country_origin')); ?></label>
                            <select name="country" class="form-select text-sm" @change="$el.form.requestSubmit()">
                                <option value=""><?php echo e(__('site.filters.all_countries')); ?></option>
                                <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($c->iso_code); ?>" <?php echo e(request('country') == $c->iso_code ? 'selected' : ''); ?>><?php echo e($c->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="pt-4 border-t border-border">
                            <?php if(request()->hasAny(['q', 'category', 'country'])): ?>
                                <a href="<?php echo e(route('buy-requests.index')); ?>" class="block text-center text-sm text-secondary-text hover:text-primary transition"><?php echo e(__('site.filters.clear_all_filters')); ?></a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="w-full lg:w-3/4 xl:w-4/5">
                
                <div class="flex justify-between items-center mb-4 sm:mb-6">
                    <p class="text-xs sm:text-sm text-secondary-text"><?php echo __('site.buy_requests.showing', ['count' => '<span class="font-medium text-dark">'.$buyRequests->total().'</span>']); ?></p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-6" data-reveal-stagger>
                    <?php $__empty_1 = true; $__currentLoopData = $buyRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e(route('buy-requests.show', $request->id)); ?>" class="product-card flex flex-col h-full group">
                            <?php if (isset($component)) { $__componentOriginalb95b02cf6f4a7bdaf0af07e9e1921571 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb95b02cf6f4a7bdaf0af07e9e1921571 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.buy-request-card-media','data' => ['buyRequest' => $request,'rounded' => 'rounded-t-2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('buy-request-card-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['buy-request' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($request),'rounded' => 'rounded-t-2xl']); ?>
                                <div class="absolute top-2 left-2 sm:top-3 sm:left-3 bg-primary/95 text-white text-[9px] sm:text-xs font-bold px-1.5 sm:px-2.5 py-0.5 sm:py-1 rounded sm:rounded-lg uppercase tracking-wide shadow-brand">
                                    <?php echo e(__('site.home.buying')); ?>

                                </div>
                                <?php if($request->budget): ?>
                                    <div class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-white/95 text-primary-text font-semibold px-1.5 sm:px-2.5 py-0.5 sm:py-1 rounded sm:rounded-lg text-[10px] sm:text-xs shadow-sm max-w-[55%] truncate">
                                        <?php echo e($request->budget); ?>

                                    </div>
                                <?php endif; ?>
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb95b02cf6f4a7bdaf0af07e9e1921571)): ?>
<?php $attributes = $__attributesOriginalb95b02cf6f4a7bdaf0af07e9e1921571; ?>
<?php unset($__attributesOriginalb95b02cf6f4a7bdaf0af07e9e1921571); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb95b02cf6f4a7bdaf0af07e9e1921571)): ?>
<?php $component = $__componentOriginalb95b02cf6f4a7bdaf0af07e9e1921571; ?>
<?php unset($__componentOriginalb95b02cf6f4a7bdaf0af07e9e1921571); ?>
<?php endif; ?>
                            <div class="p-3 sm:p-5 flex flex-col flex-grow">
                                <div class="flex items-center text-xs text-secondary-text mb-1.5 sm:mb-2.5 space-x-2">
                                    <?php if($request->country): ?>
                                        <span class="flex items-center text-dark font-medium"><svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> <?php echo e($request->country->name); ?></span>
                                        <span class="text-gray-300">•</span>
                                    <?php endif; ?>
                                    <span class="truncate"><?php echo e($request->category->name ?? __('site.common.general')); ?></span>
                                </div>
                                <h3 class="font-heading font-semibold text-sm sm:text-lg text-primary-text mb-1 sm:mb-2 line-clamp-2 group-hover:text-primary transition"><?php echo e($request->title); ?></h3>
                                <p class="text-xs sm:text-sm text-secondary-text line-clamp-2 mb-3 sm:mb-5 hidden sm:block flex-grow"><?php echo e($request->description); ?></p>
                                <div class="flex items-center justify-between mt-auto pt-3 sm:pt-4 border-t border-border">
                                    <span class="text-[10px] sm:text-xs text-secondary-text"><?php echo e(__('site.buy_requests.looking_to_buy')); ?></span>
                                    <span class="text-primary font-medium text-xs sm:text-sm group-hover:underline"><?php echo e(__('site.buy_requests.submit_offer_arrow')); ?></span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-span-full py-16 text-center bg-white rounded-xl border border-border shadow-sm">
                            <div class="w-16 h-16 bg-secondary-bg border border-border rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <h3 class="text-lg font-medium text-primary-text mb-1"><?php echo e(__('site.buy_requests.empty_title')); ?></h3>
                            <p class="text-secondary-text mb-6"><?php echo e(__('site.filters.adjust_filters')); ?></p>
                            <a href="<?php echo e(route('buy-requests.index')); ?>" class="btn-primary inline-flex"><?php echo e(__('site.filters.clear_all_filters')); ?></a>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if($buyRequests->hasPages()): ?>
                    <div class="mt-8 sm:mt-12">
                        <?php echo e($buyRequests->links()); ?>

                    </div>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/frontend/buy_requests/index.blade.php ENDPATH**/ ?>