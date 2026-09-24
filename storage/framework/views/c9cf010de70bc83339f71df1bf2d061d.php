<?php $__env->startSection('title', $service->meta_title ?: $service->title); ?>
<?php $__env->startSection('meta_description', $service->meta_description ?: Str::limit(strip_tags($service->description), 160)); ?>
<?php $__env->startSection('og_type', 'product'); ?>
<?php $__env->startSection('og_image', \App\Support\StoredUpload::publicUrl($service->featured_image) ?: ($service->logo_url ?: ($service->domain ? 'https://api.companyenrich.com/logo/' . $service->domain : ''))); ?>

<?php
    $approvedReviews = $service->reviews;
    $featuredImageUrl = \App\Support\StoredUpload::publicUrl($service->featured_image);
    $serviceImage = $featuredImageUrl ?: $service->logo_url;
    $galleryMedia = collect();

    if ($featuredImageUrl) {
        $galleryMedia->push($featuredImageUrl);
    }

    foreach ($service->galleryImages as $galleryImage) {
        if ($galleryImageUrl = \App\Support\StoredUpload::publicUrl($galleryImage->image_path)) {
            $galleryMedia->push($galleryImageUrl);
        }
    }

    $galleryMedia = $galleryMedia->unique()->values();
    $productSchema = \App\Support\ProductSchema::forService($service, $approvedReviews, $galleryMedia, $serviceImage);
    
    // Rating breakdown calculations
    $totalReviews = $approvedReviews->count();
    $averageRating = $totalReviews > 0 ? $approvedReviews->avg('rating') : 0;
    $ratingBreakdown = [
        5 => $approvedReviews->where('rating', 5)->count(),
        4 => $approvedReviews->where('rating', 4)->count(),
        3 => $approvedReviews->where('rating', 3)->count(),
        2 => $approvedReviews->where('rating', 2)->count(),
        1 => $approvedReviews->where('rating', 1)->count(),
    ];
?>

<?php $__env->startPush('structured_data'); ?>
<script type="application/ld+json">
<?php echo json_encode(array_filter($productSchema, fn ($value) => $value !== null && $value !== ''), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>

</script>
<script type="application/ld+json">
<?php echo json_encode([
    '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => array_values(array_filter([
        ['@type' => 'ListItem', 'position' => 1, 'name' => __('site.nav.home'), 'item' => route('home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => __('site.nav.services'), 'item' => route('services.index')],
        $service->category ? ['@type' => 'ListItem', 'position' => 3, 'name' => $service->category->name, 'item' => route('categories.show', $service->category->slug)] : null,
        ['@type' => 'ListItem', 'position' => $service->category ? 4 : 3, 'name' => $service->title, 'item' => route('services.show', $service->slug)],
    ])),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>

</script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-secondary-bg py-6 sm:py-12 border-b border-border">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs (scrollable on mobile) -->
        <nav class="mb-4 sm:mb-6 -mx-4 px-4 sm:mx-0 sm:px-0 overflow-x-auto hide-scrollbar">
            <ol class="flex items-center text-xs sm:text-sm text-secondary-text whitespace-nowrap">
                <li><a href="<?php echo e(route('home')); ?>" class="hover:text-primary transition"><?php echo e(__('site.nav.home')); ?></a></li>
                <li><span class="mx-1.5 sm:mx-2">/</span></li>
                <li><a href="<?php echo e(route('services.index')); ?>" class="hover:text-primary transition"><?php echo e(__('site.nav.services')); ?></a></li>
                <li><span class="mx-1.5 sm:mx-2">/</span></li>
                <?php if($service->category): ?>
                    <li><a href="<?php echo e(route('categories.show', $service->category->slug)); ?>" class="hover:text-primary transition"><?php echo e($service->category->name); ?></a></li>
                    <li><span class="mx-1.5 sm:mx-2">/</span></li>
                <?php endif; ?>
                <li class="text-dark font-medium truncate max-w-[160px] sm:max-w-xs"><?php echo e($service->title); ?></li>
            </ol>
        </nav>

        <div class="flex flex-col lg:flex-row gap-6 lg:gap-10">
            
            <!-- Left Column: Main Details -->
            <div class="w-full lg:w-2/3 xl:w-8/12">
                <h1 class="text-xl sm:text-2xl lg:text-4xl font-heading font-bold text-dark mb-2 sm:mb-4 leading-tight"><?php echo e($service->title); ?></h1>
                
                <div class="flex flex-wrap items-center gap-2 sm:gap-4 text-xs sm:text-sm text-secondary-text mb-4 sm:mb-8">
                    <?php if($service->country): ?>
                        <a href="<?php echo e(route('countries.show', strtolower($service->country->iso_code))); ?>" class="flex items-center text-dark font-medium bg-white px-2 sm:px-3 py-1 sm:py-1.5 rounded-full border border-border hover:border-primary/40 hover:text-primary transition">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1 sm:mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <?php echo e($service->country->name); ?>

                        </a>
                    <?php endif; ?>
                    <span class="flex items-center">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1 sm:mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        <?php echo e($service->category->name ?? __('site.common.general')); ?>

                    </span>
                    <span class="flex items-center text-success font-medium">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <?php echo e(__('site.services.verified_listing')); ?>

                    </span>
                </div>

                <!-- Mobile Price + CTA Card (shown above content on small screens) -->
                <div class="lg:hidden bg-white rounded-xl border border-border p-4 shadow-sm mb-5">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <span class="text-xs font-medium text-secondary-text uppercase tracking-wider block mb-0.5"><?php echo e(__('site.common.price')); ?></span>
                            <?php if($service->price_type === 'fixed'): ?>
                                <div class="text-2xl font-heading font-bold text-dark">$<?php echo e(number_format($service->price, 2)); ?></div>
                            <?php else: ?>
                                <div class="text-lg font-heading font-bold text-dark"><?php echo e(__('site.services.contact_for_price')); ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-secondary-text"><?php echo e(__('site.common.delivery')); ?></div>
                            <div class="text-sm font-medium text-dark"><?php echo e($service->delivery_time); ?></div>
                        </div>
                    </div>
                    <?php if($service->isPayToDownload()): ?>
                        <div class="mb-3 rounded-lg border border-primary/20 bg-primary/5 px-3 py-2.5 flex items-start gap-2">
                            <svg class="w-4 h-4 text-primary mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            <p class="text-xs text-secondary-text leading-snug"><span class="font-semibold text-dark"><?php echo e(__('site.services.pay_unlock_short')); ?></span> — <?php echo e(__('site.services.pay_unlock_desc')); ?></p>
                        </div>
                    <?php endif; ?>
                    <div class="space-y-2">
                        <?php if($service->price_type === 'fixed' && $service->price > 0 && \App\Support\UsdtNetworks::paymentsEnabled()): ?>
                            <?php if (isset($component)) { $__componentOriginal7706b863c902132be1f636b970615031 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7706b863c902132be1f636b970615031 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.purchase-actions','data' => ['service' => $service,'class' => '!flex-col']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('purchase-actions'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['service' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($service),'class' => '!flex-col']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7706b863c902132be1f636b970615031)): ?>
<?php $attributes = $__attributesOriginal7706b863c902132be1f636b970615031; ?>
<?php unset($__attributesOriginal7706b863c902132be1f636b970615031); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7706b863c902132be1f636b970615031)): ?>
<?php $component = $__componentOriginal7706b863c902132be1f636b970615031; ?>
<?php unset($__componentOriginal7706b863c902132be1f636b970615031); ?>
<?php endif; ?>
                        <?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginaldd77eb4e9a4085aaffcb79687a641e17 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldd77eb4e9a4085aaffcb79687a641e17 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.contact-channels','data' => ['class' => 'grid grid-cols-2 gap-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('contact-channels'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'grid grid-cols-2 gap-2']); ?>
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

                <!-- Service image gallery -->
                <div
                    class="mb-5 sm:mb-10"
                    x-data="{
                        images: <?php echo \Illuminate\Support\Js::from($galleryMedia->all())->toHtml() ?>,
                        active: null,
                        open(index) { this.active = index },
                        close() { this.active = null },
                        previous() { this.active = (this.active - 1 + this.images.length) % this.images.length },
                        next() { this.active = (this.active + 1) % this.images.length }
                    }"
                    x-on:keydown.escape.window="close()"
                    x-on:keydown.left.window="if (active !== null && images.length > 1) previous()"
                    x-on:keydown.right.window="if (active !== null && images.length > 1) next()"
                >
                    <?php if($galleryMedia->isNotEmpty()): ?>
                        <div class="grid gap-2 sm:gap-3 <?php echo e($galleryMedia->count() === 1 ? 'grid-cols-1' : ($galleryMedia->count() === 2 ? 'grid-cols-2' : 'grid-cols-2 sm:grid-cols-3')); ?>">
                            <?php $__currentLoopData = $galleryMedia->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imageUrl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button
                                    type="button"
                                    x-on:click="open(<?php echo e($loop->index); ?>)"
                                    class="relative group overflow-hidden rounded-xl border border-border bg-gray-100 shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 <?php echo e($galleryMedia->count() === 1 ? 'aspect-video' : 'aspect-[4/3]'); ?>"
                                    aria-label="Open image <?php echo e($loop->iteration); ?> of <?php echo e($galleryMedia->count()); ?>"
                                >
                                    <img
                                        src="<?php echo e($imageUrl); ?>"
                                        alt="<?php echo e($service->title); ?> image <?php echo e($loop->iteration); ?>"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                        <?php echo e($loop->first ? '' : 'loading=lazy'); ?>

                                    >
                                    <span class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition"></span>
                                    <?php if($loop->iteration === 6 && $galleryMedia->count() > 6): ?>
                                        <span class="absolute inset-0 bg-black/60 text-white flex items-center justify-center text-xl sm:text-2xl font-bold">
                                            +<?php echo e($galleryMedia->count() - 6); ?> more
                                        </span>
                                    <?php endif; ?>
                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="h-48 sm:h-56 rounded-xl sm:rounded-2xl bg-gray-50 flex items-center justify-center border border-border shadow-sm">
                            <?php if (isset($component)) { $__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand-logo','data' => ['service' => $service,'class' => 'w-20 h-20 sm:w-28 sm:h-28 object-contain mx-auto']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['service' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($service),'class' => 'w-20 h-20 sm:w-28 sm:h-28 object-contain mx-auto']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3)): ?>
<?php $attributes = $__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3; ?>
<?php unset($__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3)): ?>
<?php $component = $__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3; ?>
<?php unset($__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3); ?>
<?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div
                        x-cloak
                        x-show="active !== null"
                        x-transition.opacity
                        class="fixed inset-0 z-[100] bg-black/90 p-4 sm:p-8 flex items-center justify-center"
                        role="dialog"
                        aria-modal="true"
                        aria-label="Service image viewer"
                        x-on:click.self="close()"
                    >
                        <button type="button" x-on:click="close()" class="absolute top-4 right-4 sm:top-6 sm:right-6 w-11 h-11 rounded-full bg-white/10 text-white hover:bg-white/20 flex items-center justify-center" aria-label="Close image viewer">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                        <button x-cloak x-show="images.length > 1" type="button" x-on:click="previous()" class="absolute left-3 sm:left-6 w-11 h-11 rounded-full bg-white/10 text-white hover:bg-white/20 flex items-center justify-center" aria-label="Previous image">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <img x-bind:src="active !== null ? images[active] : ''" alt="<?php echo e($service->title); ?>" class="max-w-full max-h-full object-contain rounded-lg">
                        <button x-cloak x-show="images.length > 1" type="button" x-on:click="next()" class="absolute right-3 sm:right-6 w-11 h-11 rounded-full bg-white/10 text-white hover:bg-white/20 flex items-center justify-center" aria-label="Next image">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <span x-show="active !== null" class="absolute bottom-4 sm:bottom-6 text-sm text-white/80" x-text="`${active + 1} / ${images.length}`"></span>
                    </div>
                </div>

                <!-- Content Sections -->
                <div class="bg-white rounded-xl sm:rounded-2xl border border-border p-4 sm:p-8 shadow-sm space-y-6 sm:space-y-10" data-reveal>
                    
                    <section>
                        <h2 class="text-lg sm:text-2xl font-heading font-bold text-dark mb-2 sm:mb-4"><?php echo e(__('site.services.description')); ?></h2>
                        <div class="prose prose-sm sm:prose-blue max-w-none text-secondary-text leading-relaxed">
                            <?php echo nl2br(e($service->description)); ?>

                        </div>
                    </section>

                    <?php if($service->requirements): ?>
                        <hr class="border-border">
                        <section>
                            <h2 class="text-lg sm:text-2xl font-heading font-bold text-dark mb-2 sm:mb-4"><?php echo e(__('site.services.requirements')); ?></h2>
                            <div class="bg-blue-50/50 border border-blue-100 rounded-lg sm:rounded-xl p-3 sm:p-6 prose prose-sm sm:prose-blue max-w-none text-secondary-text">
                                <?php echo nl2br(e($service->requirements)); ?>

                            </div>
                        </section>
                    <?php endif; ?>
                </div>

                <!-- Reviews Section -->
                <div class="mt-6 sm:mt-10 bg-white rounded-xl sm:rounded-2xl border border-border p-4 sm:p-8 shadow-sm" data-reveal>
                    <h2 class="text-lg sm:text-2xl font-heading font-bold text-dark mb-4 sm:mb-6"><?php echo e(__('site.services.reviews')); ?></h2>
                    
                    <?php if($totalReviews > 0): ?>
                        
                        <div class="flex flex-col sm:flex-row gap-6 sm:gap-8 mb-6 sm:mb-8 p-4 sm:p-6 bg-secondary-bg rounded-xl border border-border">
                            <div class="flex flex-col items-center justify-center min-w-[120px]">
                                <div class="text-4xl sm:text-5xl font-heading font-bold text-dark"><?php echo e(number_format($averageRating, 1)); ?></div>
                                <?php if (isset($component)) { $__componentOriginal077a61d60611f096a94f8e1725d6bb16 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal077a61d60611f096a94f8e1725d6bb16 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.rating-stars','data' => ['rating' => $averageRating,'size' => 'md','class' => 'my-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('rating-stars'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rating' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($averageRating),'size' => 'md','class' => 'my-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal077a61d60611f096a94f8e1725d6bb16)): ?>
<?php $attributes = $__attributesOriginal077a61d60611f096a94f8e1725d6bb16; ?>
<?php unset($__attributesOriginal077a61d60611f096a94f8e1725d6bb16); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal077a61d60611f096a94f8e1725d6bb16)): ?>
<?php $component = $__componentOriginal077a61d60611f096a94f8e1725d6bb16; ?>
<?php unset($__componentOriginal077a61d60611f096a94f8e1725d6bb16); ?>
<?php endif; ?>
                                <div class="text-xs sm:text-sm text-secondary-text"><?php echo e($totalReviews); ?> <?php echo e(__('site.services.reviews')); ?></div>
                            </div>
                            
                            <div class="flex-1 space-y-2 sm:space-y-3">
                                <?php for($i = 5; $i >= 1; $i--): ?>
                                    <div class="flex items-center gap-2 sm:gap-3">
                                        <span class="text-xs sm:text-sm text-secondary-text w-6"><?php echo e($i); ?></span>
                                        <div class="flex-1 h-2 sm:h-2.5 bg-gray-200 rounded-full overflow-hidden">
                                            <div class="h-full bg-warning rounded-full" style="width: <?php echo e($totalReviews > 0 ? ($ratingBreakdown[$i] / $totalReviews * 100) : 0); ?>%"></div>
                                        </div>
                                        <span class="text-xs sm:text-sm text-secondary-text w-8 text-right"><?php echo e($ratingBreakdown[$i]); ?></span>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($approvedReviews->count() > 0): ?>
                        <div class="space-y-4 sm:space-y-6 mb-6 sm:mb-10">
                            <?php $__currentLoopData = $approvedReviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="border-b border-border pb-4 sm:pb-6 last:border-0 last:pb-0" x-data="{ 
                                    helpfulCount: <?php echo e($review->helpful_count); ?>, 
                                    notHelpfulCount: <?php echo e($review->not_helpful_count); ?>,
                                    hasVoted: false,
                                    async vote(isHelpful) {
                                        if (this.hasVoted) return;
                                        
                                        try {
                                            const response = await fetch(`/reviews/<?php echo e($review->id); ?>/vote`, {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                                    'Accept': 'application/json'
                                                },
                                                body: JSON.stringify({ is_helpful: isHelpful })
                                            });
                                            
                                            const data = await response.json();
                                            
                                            if (data.success) {
                                                this.helpfulCount = data.helpful_count;
                                                this.notHelpfulCount = data.not_helpful_count;
                                                this.hasVoted = true;
                                            } else {
                                                alert(data.message || 'Unable to vote');
                                            }
                                        } catch (error) {
                                            console.error('Error voting:', error);
                                        }
                                    }
                                }">
                                    <div class="flex items-center justify-between mb-1.5 sm:mb-2">
                                        <div class="font-semibold text-dark text-sm sm:text-base"><?php echo e($review->reviewer_name); ?></div>
                                        <div class="flex items-center text-warning">
                                            <?php if (isset($component)) { $__componentOriginal077a61d60611f096a94f8e1725d6bb16 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal077a61d60611f096a94f8e1725d6bb16 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.rating-stars','data' => ['rating' => $review->rating,'size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('rating-stars'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rating' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($review->rating),'size' => 'sm']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal077a61d60611f096a94f8e1725d6bb16)): ?>
<?php $attributes = $__attributesOriginal077a61d60611f096a94f8e1725d6bb16; ?>
<?php unset($__attributesOriginal077a61d60611f096a94f8e1725d6bb16); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal077a61d60611f096a94f8e1725d6bb16)): ?>
<?php $component = $__componentOriginal077a61d60611f096a94f8e1725d6bb16; ?>
<?php unset($__componentOriginal077a61d60611f096a94f8e1725d6bb16); ?>
<?php endif; ?>
                                        </div>
                                    </div>
                                    <p class="text-secondary-text text-xs sm:text-sm"><?php echo e($review->comment); ?></p>
                                    <div class="text-[10px] sm:text-xs text-gray-400 mt-1.5 sm:mt-2"><?php echo e($review->created_at->diffForHumans()); ?></div>
                                    
                                    
                                    <div class="flex items-center gap-4 mt-3">
                                        <button type="button" @click="vote(true)" :disabled="hasVoted" 
                                                class="flex items-center gap-1.5 text-xs text-secondary-text hover:text-primary transition disabled:opacity-50 disabled:cursor-not-allowed"
                                                :class="hasVoted ? 'text-primary' : ''">
                                            <svg class="w-4 h-4" :class="hasVoted ? 'fill-current' : 'fill-none'" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                                            </svg>
                                            <span>Helpful (<?php echo e($review->helpful_count); ?>)</span>
                                        </button>
                                        <button type="button" @click="vote(false)" :disabled="hasVoted"
                                                class="flex items-center gap-1.5 text-xs text-secondary-text hover:text-danger transition disabled:opacity-50 disabled:cursor-not-allowed">
                                            <svg class="w-4 h-4" :class="hasVoted ? 'fill-current' : 'fill-none'" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.736 3h4.018a2 2 0 01.485.06l3.76.94m-7 10v5a2 2 0 002 2h.096c.5 0 .905-.405.905-.904 0-.715.211-1.413.608-2.008L17 13V4m-7 10h2m5-10h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5"></path>
                                            </svg>
                                            <span>Not helpful (<?php echo e($review->not_helpful_count); ?>)</span>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <p class="text-secondary-text text-sm mb-6 sm:mb-10"><?php echo e(__('site.services.no_reviews')); ?></p>
                    <?php endif; ?>

                    <div class="bg-secondary-bg rounded-lg sm:rounded-xl p-4 sm:p-6 border border-border">
                        <h3 class="font-heading font-semibold text-base sm:text-lg text-dark mb-3 sm:mb-4"><?php echo e(__('site.services.write_review')); ?></h3>
                        
                        <?php if(session('success')): ?>
                            <div class="mb-4 sm:mb-6 bg-green-50 text-green-700 p-3 sm:p-4 rounded-lg border border-green-200 text-sm">
                                <?php echo e(session('success')); ?>

                            </div>
                        <?php endif; ?>

                        <?php if($errors->any()): ?>
                            <div class="mb-4 sm:mb-6 bg-red-50 text-red-700 p-3 sm:p-4 rounded-lg border border-red-200 text-sm">
                                <ul class="list-disc list-inside space-y-1">
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="<?php echo e(route('services.reviews.store', $service)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="space-y-3 sm:space-y-0 sm:grid sm:grid-cols-2 sm:gap-4 mb-3 sm:mb-4">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-secondary-text mb-1"><?php echo e(__('site.services.your_name')); ?></label>
                                    <input type="text" name="reviewer_name" value="<?php echo e(old('reviewer_name')); ?>" required class="w-full border-border rounded-lg focus:ring-primary focus:border-primary shadow-sm text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-secondary-text mb-1"><?php echo e(__('site.services.rating')); ?></label>
                                    <select name="rating" required class="w-full border-border rounded-lg focus:ring-primary focus:border-primary shadow-sm text-dark text-sm">
                                        <option value="5"><?php echo e(__('site.services.rating_5')); ?></option>
                                        <option value="4"><?php echo e(__('site.services.rating_4')); ?></option>
                                        <option value="3"><?php echo e(__('site.services.rating_3')); ?></option>
                                        <option value="2"><?php echo e(__('site.services.rating_2')); ?></option>
                                        <option value="1"><?php echo e(__('site.services.rating_1')); ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 sm:mb-4">
                                <label class="block text-xs sm:text-sm font-medium text-secondary-text mb-1"><?php echo e(__('site.services.comment')); ?></label>
                                <textarea name="comment" rows="3" required class="w-full border-border rounded-lg focus:ring-primary focus:border-primary shadow-sm text-sm"><?php echo e(old('comment')); ?></textarea>
                            </div>
                            <button type="submit" class="btn-primary w-full sm:w-auto"><?php echo e(__('site.services.submit_review')); ?></button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Action Card (desktop only) -->
            <div class="hidden lg:block w-full lg:w-1/3 xl:w-4/12">
                <div class="bg-white rounded-2xl shadow-card border border-border p-6 sm:p-8 sticky top-28">
                    
                    <?php if($service->price_type === 'fixed'): ?>
                        <div class="mb-6">
                            <span class="text-sm font-medium text-secondary-text uppercase tracking-wider block mb-1"><?php echo e(__('site.common.price')); ?></span>
                            <div class="text-4xl font-heading font-bold text-dark">$<?php echo e(number_format($service->price, 2)); ?></div>
                        </div>
                    <?php else: ?>
                        <div class="mb-6">
                            <span class="text-sm font-medium text-secondary-text uppercase tracking-wider block mb-1"><?php echo e(__('site.common.price')); ?></span>
                            <div class="text-3xl font-heading font-bold text-dark"><?php echo e(__('site.services.contact_for_price')); ?></div>
                        </div>
                    <?php endif; ?>

                    <div class="flex items-center text-secondary-text mb-6 bg-secondary-bg p-3 rounded-lg border border-border/50">
                        <svg class="w-5 h-5 mr-3 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-medium"><?php echo e(__('site.common.delivery')); ?>: <?php echo e($service->delivery_time); ?></span>
                    </div>

                    <?php if($service->isPayToDownload()): ?>
                        <div class="mb-6 rounded-xl border border-primary/20 bg-primary/5 p-4">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </div>
                                <div>
                                    <p class="font-heading font-semibold text-dark text-sm"><?php echo e(__('site.services.pay_unlock_short')); ?></p>
                                    <p class="text-xs text-secondary-text mt-1 leading-relaxed"><?php echo e(__('site.services.pay_unlock_full')); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="space-y-4 mb-8">
                        <h4 class="font-semibold text-dark border-b border-border pb-2"><?php echo e(__('site.services.guarantees')); ?></h4>
                        <ul class="space-y-3 text-sm text-secondary-text">
                            <li class="flex items-start">
                                <svg class="w-5 h-5 mr-2 text-success flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <?php echo e(__('site.services.vetted_verified')); ?>

                            </li>
                            <?php if($service->isPayToDownload()): ?>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-success flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <?php echo e(__('site.services.instant_delivery')); ?>

                                </li>
                            <?php else: ?>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-success flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <?php echo e(__('site.services.direct_otc')); ?>

                                </li>
                            <?php endif; ?>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 mr-2 text-success flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <?php echo e(__('site.services.priority_support')); ?>

                            </li>
                        </ul>
                    </div>

                    <div class="space-y-3">
                        <?php if($service->price_type === 'fixed' && $service->price > 0 && \App\Support\UsdtNetworks::paymentsEnabled()): ?>
                            <?php if (isset($component)) { $__componentOriginal7706b863c902132be1f636b970615031 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7706b863c902132be1f636b970615031 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.purchase-actions','data' => ['service' => $service]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('purchase-actions'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['service' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($service)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7706b863c902132be1f636b970615031)): ?>
<?php $attributes = $__attributesOriginal7706b863c902132be1f636b970615031; ?>
<?php unset($__attributesOriginal7706b863c902132be1f636b970615031); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7706b863c902132be1f636b970615031)): ?>
<?php $component = $__componentOriginal7706b863c902132be1f636b970615031; ?>
<?php unset($__componentOriginal7706b863c902132be1f636b970615031); ?>
<?php endif; ?>
                        <?php endif; ?>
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
                        <p class="text-center text-xs text-gray-400 mt-4"><?php echo e(__('site.services.secured_by')); ?></p>
                    </div>
                </div>
            </div>

        </div>

        <?php if($relatedServices->isNotEmpty()): ?>
            <section class="mt-10 sm:mt-16" data-reveal>
                <div class="flex items-end justify-between gap-4 mb-5 sm:mb-8">
                    <div>
                        <h2 class="text-xl sm:text-3xl font-heading font-bold text-dark"><?php echo e(__('site.services.related', ['category' => $service->category?->name ?? __('site.nav.services')])); ?></h2>
                        <p class="text-sm text-secondary-text mt-1"><?php echo e(__('site.services.related_desc')); ?></p>
                    </div>
                    <?php if($service->category): ?>
                        <a href="<?php echo e(route('categories.show', $service->category->slug)); ?>" class="hidden sm:inline text-sm font-medium text-primary hover:underline"><?php echo e(__('site.services.view_category')); ?></a>
                    <?php endif; ?>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6" data-reveal-stagger>
                    <?php $__currentLoopData = $relatedServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if (isset($component)) { $__componentOriginal004663b1dd80b24a32c7445e68e28fc7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal004663b1dd80b24a32c7445e68e28fc7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.service-listing-card','data' => ['service' => $related]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('service-listing-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['service' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($related)]); ?>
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
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/frontend/services/show.blade.php ENDPATH**/ ?>