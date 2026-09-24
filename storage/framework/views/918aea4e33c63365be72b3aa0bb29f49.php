<?php $__env->startSection('title', __('site.services.title')); ?>
<?php $__env->startSection('meta_description', __('site.services.page_desc')); ?>
<?php $__env->startSection('robots', request()->hasAny(['q', 'category', 'country', 'page']) ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border-b border-border py-6 sm:py-8 lg:py-12 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1621416894569-0f39ed31d247?q=80&w=2000&auto=format&fit=crop" class="w-full h-full object-cover opacity-10" alt="Background">
        <div class="absolute inset-0 bg-gradient-to-r from-white via-white/80 to-transparent"></div>
    </div>
    <div class="relative z-10 max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-2 sm:mb-4"><?php echo e(__('site.services.page_title')); ?></h1>
        <p class="text-xs sm:text-base text-secondary-text max-w-2xl hidden sm:block"><?php echo e(__('site.services.page_desc')); ?></p>
    </div>
</div>

<div class="py-6 sm:py-10 bg-secondary-bg flex-grow" x-data="{ filterOpen: false }">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 sm:gap-8">
            
            <div class="lg:hidden">
                <button @click="filterOpen = true" class="w-full flex items-center justify-center gap-2 bg-white border border-border rounded-xl px-3 py-2.5 text-xs sm:text-sm font-medium text-dark shadow-sm active:bg-gray-50 transition">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    <?php echo e(__('site.services.filter')); ?>

                    <?php if(request()->hasAny(['q', 'category', 'country'])): ?>
                        <span class="bg-primary text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">
                            <?php echo e(collect(['q', 'category', 'country'])->filter(fn($k) => request($k))->count()); ?>

                        </span>
                    <?php endif; ?>
                </button>
            </div>

            <div x-show="filterOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/40 z-[60] lg:hidden" @click="filterOpen = false" style="display: none;"></div>

            <div x-show="filterOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full" class="fixed inset-x-0 bottom-0 z-[70] lg:hidden" style="display: none;">
                <div class="bg-white rounded-t-2xl shadow-2xl max-h-[85vh] flex flex-col">
                    <div class="flex justify-center pt-3 pb-1">
                        <div class="w-10 h-1 rounded-full bg-gray-300"></div>
                    </div>
                    <div class="flex items-center justify-between px-5 py-3 border-b border-border">
                        <h3 class="text-lg font-heading font-semibold text-dark"><?php echo e(__('site.services.filter')); ?></h3>
                        <button @click="filterOpen = false" class="p-2 -mr-2 text-secondary-text hover:text-dark transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <div class="overflow-y-auto flex-1 px-5 py-5">
                        <form action="<?php echo e(route('services.index')); ?>" method="GET" class="space-y-5" id="mobileFilterForm">
                            <div>
                                <label class="block text-sm font-medium text-secondary-text mb-2"><?php echo e(__('site.filters.search_keyword')); ?></label>
                                <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="<?php echo e(__('site.filters.search_placeholder_services')); ?>" class="form-input text-sm">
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
                            
                            
                            <div>
                                <label class="block text-sm font-medium text-secondary-text mb-2"><?php echo e(__('site.filters.price_range')); ?></label>
                                <div class="flex items-center gap-2">
                                    <input type="number" name="min_price" value="<?php echo e(request('min_price') ?? ''); ?>" class="form-input text-sm w-full" placeholder="Min">
                                    <span class="text-secondary-text">-</span>
                                    <input type="number" name="max_price" value="<?php echo e(request('max_price') ?? ''); ?>" class="form-input text-sm w-full" placeholder="Max">
                                </div>
                            </div>

                            
                            <div>
                                <label class="block text-sm font-medium text-secondary-text mb-2"><?php echo e(__('site.filters.delivery_time')); ?></label>
                                <select name="delivery_time" class="form-select text-sm">
                                    <option value=""><?php echo e(__('site.filters.any_delivery')); ?></option>
                                    <option value="1-3" <?php echo e(request('delivery_time') == '1-3' ? 'selected' : ''); ?>>1-3 days</option>
                                    <option value="3-7" <?php echo e(request('delivery_time') == '3-7' ? 'selected' : ''); ?>>3-7 days</option>
                                    <option value="7-14" <?php echo e(request('delivery_time') == '7-14' ? 'selected' : ''); ?>>7-14 days</option>
                                    <option value="14+" <?php echo e(request('delivery_time') == '14+' ? 'selected' : ''); ?>>14+ days</option>
                                </select>
                            </div>

                            
                            <div>
                                <label class="block text-sm font-medium text-secondary-text mb-2"><?php echo e(__('site.filters.minimum_rating')); ?></label>
                                <select name="min_rating" class="form-select text-sm">
                                    <option value=""><?php echo e(__('site.filters.any_rating')); ?></option>
                                    <option value="4" <?php echo e(request('min_rating') == '4' ? 'selected' : ''); ?>>4+ stars</option>
                                    <option value="3" <?php echo e(request('min_rating') == '3' ? 'selected' : ''); ?>>3+ stars</option>
                                    <option value="2" <?php echo e(request('min_rating') == '2' ? 'selected' : ''); ?>>2+ stars</option>
                                    <option value="1" <?php echo e(request('min_rating') == '1' ? 'selected' : ''); ?>>1+ stars</option>
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="px-5 py-4 border-t border-border flex gap-3 pb-safe">
                        <?php if(request()->hasAny(['q', 'category', 'country'])): ?>
                            <a href="<?php echo e(route('services.index')); ?>" class="flex-1 flex items-center justify-center border border-border rounded-xl py-3 text-sm font-medium text-secondary-text hover:bg-gray-50 transition"><?php echo e(__('site.filters.clear_all')); ?></a>
                        <?php endif; ?>
                        <button type="submit" form="mobileFilterForm" class="flex-1 bg-primary text-white rounded-xl py-3 text-sm font-medium hover:bg-primary-hover transition shadow-sm"><?php echo e(__('site.filters.apply_filters')); ?></button>
                    </div>
                </div>
            </div>

            <aside class="hidden lg:block w-full lg:w-1/4 xl:w-1/5 flex-shrink-0 lg:sticky lg:top-24 lg:self-start lg:z-10">
                <div class="bg-white rounded-xl shadow-sm border border-border p-6">
                    <h3 class="text-lg font-heading font-semibold text-dark flex items-center mb-6">
                        <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        <?php echo e(__('site.services.filter')); ?>

                    </h3>
                    
                    <form action="<?php echo e(route('services.index')); ?>" method="GET" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-secondary-text mb-2"><?php echo e(__('site.filters.search_keyword')); ?></label>
                            <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="<?php echo e(__('site.filters.search_placeholder_services')); ?>" class="form-input text-sm" @input.debounce.500="$el.form.requestSubmit()">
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
                        
                        
                        <div x-data="{ minPrice: <?php echo e(request('min_price') ?? 0); ?>, maxPrice: <?php echo e(request('max_price') ?? 5000); ?>">
                            <label class="block text-sm font-medium text-secondary-text mb-2"><?php echo e(__('site.filters.price_range')); ?></label>
                            <div class="flex items-center gap-2 mb-2">
                                <input type="number" name="min_price" :value="minPrice" @input="minPrice = $el.value" class="form-input text-sm w-full" placeholder="Min">
                                <span class="text-secondary-text">-</span>
                                <input type="number" name="max_price" :value="maxPrice" @input="maxPrice = $el.value" class="form-input text-sm w-full" placeholder="Max">
                            </div>
                            <button type="button" @click="$el.closest('form').requestSubmit()" class="text-xs text-primary hover:underline"><?php echo e(__('site.filters.apply_price')); ?></button>
                        </div>

                        
                        <div>
                            <label class="block text-sm font-medium text-secondary-text mb-2"><?php echo e(__('site.filters.delivery_time')); ?></label>
                            <select name="delivery_time" class="form-select text-sm" @change="$el.form.requestSubmit()">
                                <option value=""><?php echo e(__('site.filters.any_delivery')); ?></option>
                                <option value="1-3" <?php echo e(request('delivery_time') == '1-3' ? 'selected' : ''); ?>>1-3 days</option>
                                <option value="3-7" <?php echo e(request('delivery_time') == '3-7' ? 'selected' : ''); ?>>3-7 days</option>
                                <option value="7-14" <?php echo e(request('delivery_time') == '7-14' ? 'selected' : ''); ?>>7-14 days</option>
                                <option value="14+" <?php echo e(request('delivery_time') == '14+' ? 'selected' : ''); ?>>14+ days</option>
                            </select>
                        </div>

                        
                        <div>
                            <label class="block text-sm font-medium text-secondary-text mb-2"><?php echo e(__('site.filters.minimum_rating')); ?></label>
                            <select name="min_rating" class="form-select text-sm" @change="$el.form.requestSubmit()">
                                <option value=""><?php echo e(__('site.filters.any_rating')); ?></option>
                                <option value="4" <?php echo e(request('min_rating') == '4' ? 'selected' : ''); ?>>4+ stars</option>
                                <option value="3" <?php echo e(request('min_rating') == '3' ? 'selected' : ''); ?>>3+ stars</option>
                                <option value="2" <?php echo e(request('min_rating') == '2' ? 'selected' : ''); ?>>2+ stars</option>
                                <option value="1" <?php echo e(request('min_rating') == '1' ? 'selected' : ''); ?>>1+ stars</option>
                            </select>
                        </div>
                        
                        <div class="pt-4 border-t border-border">
                            <?php if(request()->hasAny(['q', 'category', 'country', 'min_price', 'max_price', 'delivery_time', 'min_rating'])): ?>
                                <a href="<?php echo e(route('services.index')); ?>" class="block text-center text-sm text-secondary-text hover:text-primary transition"><?php echo e(__('site.filters.clear_all_filters')); ?></a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </aside>

            <div class="w-full lg:w-3/4 xl:w-4/5">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4 sm:mb-6">
                    <p class="text-xs sm:text-sm text-secondary-text"><?php echo __('site.services.showing', ['count' => '<span class="font-medium text-dark">'.$services->total().'</span>']); ?></p>
                    
                    
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button type="button" @click="open = !open" class="flex items-center gap-2 text-xs sm:text-sm text-secondary-text hover:text-primary transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path></svg>
                            <span><?php echo e(__('site.filters.sort_by')); ?></span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <div x-show="open" x-cloak x-transition
                             class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-border overflow-hidden z-50">
                            <a href="<?php echo e(request()->fullUrlWithQuery(['sort' => 'price_asc'])); ?>" class="block px-4 py-2.5 text-sm hover:bg-secondary-bg transition <?php echo e(request('sort') == 'price_asc' ? 'text-primary font-medium' : 'text-secondary-text'); ?>">
                                <?php echo e(__('site.filters.price_low_high')); ?>

                            </a>
                            <a href="<?php echo e(request()->fullUrlWithQuery(['sort' => 'price_desc'])); ?>" class="block px-4 py-2.5 text-sm hover:bg-secondary-bg transition <?php echo e(request('sort') == 'price_desc' ? 'text-primary font-medium' : 'text-secondary-text'); ?>">
                                <?php echo e(__('site.filters.price_high_low')); ?>

                            </a>
                            <a href="<?php echo e(request()->fullUrlWithQuery(['sort' => 'newest'])); ?>" class="block px-4 py-2.5 text-sm hover:bg-secondary-bg transition <?php echo e(request('sort') == 'newest' || !request('sort') ? 'text-primary font-medium' : 'text-secondary-text'); ?>">
                                <?php echo e(__('site.filters.newest')); ?>

                            </a>
                            <a href="<?php echo e(request()->fullUrlWithQuery(['sort' => 'rating'])); ?>" class="block px-4 py-2.5 text-sm hover:bg-secondary-bg transition <?php echo e(request('sort') == 'rating' ? 'text-primary font-medium' : 'text-secondary-text'); ?>">
                                <?php echo e(__('site.filters.top_rated')); ?>

                            </a>
                            <a href="<?php echo e(request()->fullUrlWithQuery(['sort' => 'popular'])); ?>" class="block px-4 py-2.5 text-sm hover:bg-secondary-bg transition <?php echo e(request('sort') == 'popular' ? 'text-primary font-medium' : 'text-secondary-text'); ?>">
                                <?php echo e(__('site.filters.most_popular')); ?>

                            </a>
                        </div>
                    </div>
                </div>

                
                <template x-if="document.querySelector('.turbo-frame-loading')">
                    <div class="grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-6">
                        <?php if (isset($component)) { $__componentOriginalfd3a6f8f1730f577643b0c9e9ee5a212 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfd3a6f8f1730f577643b0c9e9ee5a212 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.skeleton-card','data' => ['count' => 6]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('skeleton-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['count' => 6]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfd3a6f8f1730f577643b0c9e9ee5a212)): ?>
<?php $attributes = $__attributesOriginalfd3a6f8f1730f577643b0c9e9ee5a212; ?>
<?php unset($__attributesOriginalfd3a6f8f1730f577643b0c9e9ee5a212); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfd3a6f8f1730f577643b0c9e9ee5a212)): ?>
<?php $component = $__componentOriginalfd3a6f8f1730f577643b0c9e9ee5a212; ?>
<?php unset($__componentOriginalfd3a6f8f1730f577643b0c9e9ee5a212); ?>
<?php endif; ?>
                    </div>
                </template>

                <div class="grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-6" data-reveal-stagger>
                    <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php if (isset($component)) { $__componentOriginal004663b1dd80b24a32c7445e68e28fc7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal004663b1dd80b24a32c7445e68e28fc7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.service-listing-card','data' => ['service' => $service]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('service-listing-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['service' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($service)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal004663b1dd80b24a32c7445e68e28fc7)): ?>
<?php $attributes = $__attributesOriginal004663b1dd80b24a32c7445e68e28fc7; ?>
<?php unset($__attributesOriginal004663b1dd80b24a32c7445e68e28fc7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal004663b1dd80b24a32c7445e68e28fc7)): ?>
<?php $component = $__componentOriginal004663b1dd80b24a32c7445e68e28fc7; ?>
<?php unset($__componentOriginal004663b1dd80b24a32c7445e68e28fc7); ?>
<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-span-full py-16 text-center bg-white rounded-xl border border-border shadow-sm">
                            <div class="w-24 h-24 mx-auto mb-6 relative">
                                <div class="absolute inset-0 bg-primary/10 rounded-full animate-pulse"></div>
                                <div class="absolute inset-2 bg-primary/5 rounded-full"></div>
                                <svg class="absolute inset-0 m-auto w-12 h-12 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-heading font-semibold text-primary-text mb-2"><?php echo e(__('site.services.empty_title')); ?></h3>
                            <p class="text-secondary-text mb-6 max-w-md mx-auto"><?php echo e(__('site.filters.adjust_filters')); ?></p>
                            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                                <a href="<?php echo e(route('services.index')); ?>" class="btn-primary inline-flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                    <?php echo e(__('site.filters.clear_all_filters')); ?>

                                </a>
                                <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl border border-border text-sm font-medium text-secondary-text hover:text-primary hover:border-primary/40 transition">
                                    <?php echo e(__('site.nav.browse_all')); ?>

                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if($services->hasPages()): ?>
                    <div class="mt-8 sm:mt-12">
                        <?php echo e($services->links()); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/frontend/services/index.blade.php ENDPATH**/ ?>