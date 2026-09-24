<?php $__env->startSection('title', 'Verified Crypto Accounts, KYC & Digital Services'); ?>
<?php $__env->startSection('meta_description', \App\Models\Setting::get('seo_description', 'Browse verified crypto accounts, KYC verification, exchange accounts, digital banking and global business services by category and country.')); ?>

<?php $__env->startPush('structured_data'); ?>
<script type="application/ld+json">
<?php echo json_encode([
    '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => \App\Models\Setting::get('site_name', 'Zheng Marketplace'),
    'url' => url('/'),
    'description' => \App\Models\Setting::get('seo_description'),
    'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => route('services.index') . '?q={search_term_string}',
        'query-input' => 'required name=search_term_string',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>

</script>
<script type="application/ld+json">
<?php echo json_encode([
    '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
        [
            '@type' => 'Question',
            'name' => 'What services are available on Zheng Marketplace?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Zheng Marketplace lists crypto verification, exchange account, KYC, digital banking, merchant account, and related digital business services.',
            ],
        ],
        [
            '@type' => 'Question',
            'name' => 'Can I browse services by country or category?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Yes. Services can be explored through dedicated category and country pages, or found with marketplace search and filters.',
            ],
        ],
        [
            '@type' => 'Question',
            'name' => 'How do I request a service?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Open a service listing to review its details, delivery time, and price, then use the available order or contact option.',
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>

</script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<!-- Hero Section — dark gradient + warm orange glow (MJS style) -->
<section class="relative overflow-hidden pt-8 pb-10 sm:pt-16 sm:pb-20 lg:pt-24 lg:pb-32 text-white bg-dark"
    x-data="{ 
        currentSlide: 0, 
        slides: <?php echo \Illuminate\Support\Js::from($heroSlides)->toHtml() ?>,
        init() {
            if (this.slides.length < 2) return;
            setInterval(() => {
                this.currentSlide = (this.currentSlide + 1) % this.slides.length;
            }, 5000);
        }
    }">
    
    <template x-for="(slide, index) in slides" :key="index">
        <div class="absolute inset-0 z-0 transition-opacity duration-1000 ease-in-out"
             :class="currentSlide === index ? 'opacity-100' : 'opacity-0'">
            <template x-if="slide.image">
                <img :src="slide.image" class="w-full h-full object-cover opacity-30" alt="">
            </template>
            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-[#111116]"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#111116] via-transparent to-[#111116]"></div>
        </div>
    </template>

    <div class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-72 h-72 rounded-full bg-primary blur-[120px] opacity-20 z-0"></div>
    
    <div class="relative z-10 max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col justify-center">
        <h1 class="text-2xl sm:text-4xl lg:text-6xl font-heading font-extrabold tracking-tight mb-4 sm:mb-6">
            <span x-text="slides[currentSlide].title">Global Crypto Services &amp;</span>
            <template x-if="slides[currentSlide].highlightedText">
                <span class="block text-primary" x-text="slides[currentSlide].highlightedText">Verification Marketplace</span>
            </template>
        </h1>
        <p class="text-sm sm:text-lg lg:text-xl text-gray-300 mb-6 sm:mb-10 max-w-2xl mx-auto leading-relaxed" x-text="slides[currentSlide].description">
            Discover verified crypto accounts, KYC services, exchange verification, digital banking, and global business solutions.
        </p>
        
        <!-- Search Bar -->
        <form action="<?php echo e(route('services.index')); ?>" method="GET" class="max-w-3xl mx-auto bg-white rounded-full p-2 shadow-card border border-border flex items-center relative" x-data="{ 
            query: '', 
            suggestions: [], 
            open: false,
            loading: false,
            async search() {
                if (this.query.length < 2) {
                    this.suggestions = [];
                    this.open = false;
                    return;
                }
                this.loading = true;
                try {
                    const response = await fetch(`/search/suggestions?q=${encodeURIComponent(this.query)}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await response.json();
                    this.suggestions = data.suggestions || [];
                    this.open = this.suggestions.length > 0;
                } catch (error) {
                    this.suggestions = [];
                } finally {
                    this.loading = false;
                }
            },
            selectSuggestion(suggestion) {
                this.query = suggestion;
                this.open = false;
                this.$el.querySelector('input[name=q]').value = suggestion;
                this.$el.querySelector('input[name=q]').form.requestSubmit();
            }
        }" @click.outside="open = false">
            <div class="flex-grow flex items-center pl-4 sm:pl-6">
                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="q" x-model="query" @input="search()" @focus="open = suggestions.length > 0" placeholder="<?php echo e(__('site.home.search_placeholder')); ?>" class="w-full border-none focus:ring-0 text-primary-text bg-transparent ml-2 text-sm sm:text-base" autocomplete="off">
            </div>
            <button type="submit" class="btn-primary">
                <?php echo e(__('site.home.search')); ?>

            </button>
            
            
            <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                 class="absolute top-full left-0 right-0 mt-2 bg-white rounded-xl shadow-lg border border-border overflow-hidden z-50" style="display: none;">
                <template x-if="loading">
                    <div class="px-4 py-3 text-sm text-secondary-text flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <?php echo e(__('Loading...')); ?>

                    </div>
                </template>
                <template x-if="!loading">
                    <div>
                        <template x-if="suggestions.length > 0">
                            <div class="py-1">
                                <template x-for="suggestion in suggestions" :key="suggestion">
                                    <button type="button" @click="selectSuggestion(suggestion)" class="w-full text-left px-4 py-2.5 text-sm hover:bg-secondary-bg transition text-primary-text" x-text="suggestion"></button>
                                </template>
                            </div>
                        </template>
                        <template x-if="suggestions.length === 0 && query.length >= 2">
                            <div class="px-4 py-3 text-sm text-secondary-text">
                                <?php echo e(__('No suggestions found')); ?>

                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </form>
        
        <div class="mt-4 sm:mt-8 flex flex-wrap justify-center gap-3 text-xs sm:text-sm text-gray-400">
            <span><?php echo e(__('site.home.popular')); ?></span>
            <a href="<?php echo e(route('services.index', ['q' => 'Binance'])); ?>" class="hover:text-primary transition underline decoration-white/20 underline-offset-4">Binance</a>
            <a href="<?php echo e(route('services.index', ['q' => 'Bank'])); ?>" class="hover:text-primary transition underline decoration-white/20 underline-offset-4">UK Bank</a>
            <a href="<?php echo e(route('services.index', ['q' => 'Card'])); ?>" class="hover:text-primary transition underline decoration-white/20 underline-offset-4">Crypto Cards</a>
        </div>
    </div>
</section>

<!-- Featured Categories -->
<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-10" data-reveal>
            <div>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-dark"><?php echo e(__('site.home.browse_categories')); ?></h2>
                <p class="text-secondary-text mt-2"><?php echo e(__('site.home.find_what_you_need')); ?></p>
            </div>
            <a href="<?php echo e(route('categories.index')); ?>" class="hidden sm:flex text-primary font-medium hover:text-primary-hover items-center">
                <?php echo e(__('site.home.view_all')); ?> <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="flex overflow-x-auto snap-x snap-mandatory hide-scrollbar gap-4 sm:gap-6 pb-4 md:grid md:grid-cols-3 lg:grid-cols-6 md:overflow-visible md:pb-0" data-reveal-stagger>
            <?php $__currentLoopData = $featuredCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('categories.show', $category->slug)); ?>" class="group block bg-secondary-bg border border-border rounded-2xl p-6 text-center hover:shadow-md hover:border-primary/30 transition duration-300 flex-shrink-0 snap-center w-40 md:w-auto">
                    <?php if($categoryImageUrl = \App\Support\StoredUpload::publicUrl($category->image)): ?>
                        <img src="<?php echo e($categoryImageUrl); ?>" alt="<?php echo e($category->name); ?>" class="w-12 h-12 mx-auto mb-4 object-contain group-hover:scale-110 transition duration-300">
                    <?php else: ?>
                        <?php
                            $defaultIcons = [
                                'https://cdn-icons-png.flaticon.com/512/3501/3501061.png',
                                'https://cdn-icons-png.flaticon.com/512/2152/2152539.png',
                                'https://cdn-icons-png.flaticon.com/512/3260/3260867.png',
                                'https://cdn-icons-png.flaticon.com/512/5815/5815611.png',
                                'https://cdn-icons-png.flaticon.com/512/8172/8172776.png',
                                'https://cdn-icons-png.flaticon.com/512/2933/2933116.png'
                            ];
                            $randomIcon = $defaultIcons[$loop->index % count($defaultIcons)];
                        ?>
                        <div class="w-12 h-12 mx-auto mb-4 bg-primary/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition duration-300">
                            <img src="<?php echo e($randomIcon); ?>" alt="Icon" class="w-8 h-8 opacity-80">
                        </div>
                    <?php endif; ?>
                    <h3 class="font-medium text-primary-text"><?php echo e($category->name); ?></h3>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <a href="<?php echo e(route('categories.index')); ?>" class="mt-4 flex md:hidden text-primary font-medium justify-center items-center">
            <?php echo e(__('site.home.view_all_categories')); ?> <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </a>
    </div>
</section>

<!-- Popular Countries -->
<section class="py-12 sm:py-16 bg-secondary-bg border-t border-border">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-8" data-reveal>
            <div>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-dark"><?php echo e(__('site.home.browse_by_country')); ?></h2>
                <p class="text-secondary-text mt-2"><?php echo e(__('site.home.country_subtitle')); ?></p>
            </div>
            <a href="<?php echo e(route('countries.index')); ?>" class="hidden sm:flex text-primary font-medium hover:text-primary-hover items-center">
                <?php echo e(__('site.home.view_all')); ?> <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4" data-reveal-stagger>
            <?php $__currentLoopData = $popularCountries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('countries.show', strtolower($country->iso_code))); ?>" class="group flex items-center gap-3 bg-white border border-border rounded-xl p-3 sm:p-4 hover:shadow-md hover:border-primary/30 transition">
                    <img
                        src="https://flagcdn.com/w80/<?php echo e(strtolower($country->iso_code)); ?>.png"
                        alt="<?php echo e($country->name); ?> flag"
                        class="w-9 h-6 object-cover rounded border border-border flex-shrink-0"
                        loading="lazy"
                    >
                    <span class="font-medium text-sm text-primary-text group-hover:text-primary transition truncate"><?php echo e($country->name); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <a href="<?php echo e(route('countries.index')); ?>" class="mt-5 flex sm:hidden text-primary font-medium justify-center items-center">
            <?php echo e(__('site.home.view_all_countries')); ?> <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </a>
    </div>
</section>

<!-- Featured Services -->
<section class="py-16 sm:py-20 bg-secondary-bg border-t border-border">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-10" data-reveal>
            <div>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-dark"><?php echo e(__('site.home.premium_services')); ?></h2>
                <p class="text-secondary-text mt-2"><?php echo e(__('site.home.premium_subtitle')); ?></p>
            </div>
            <a href="<?php echo e(route('services.index')); ?>" class="hidden sm:flex text-primary font-medium hover:text-primary-hover items-center">
                View All <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-8" data-reveal-stagger>
            <?php $__currentLoopData = $featuredServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<!-- Active Buy Requests -->
<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-10" data-reveal>
            <div>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-dark"><?php echo e(__('site.home.we_are_buying')); ?></h2>
                <p class="text-secondary-text mt-2"><?php echo e(__('site.home.buying_subtitle')); ?></p>
            </div>
            <a href="<?php echo e(route('buy-requests.index')); ?>" class="hidden sm:flex text-primary font-medium hover:text-primary-hover items-center">
                View All <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6" data-reveal-stagger>
            <?php $__currentLoopData = $featuredBuyRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('buy-requests.show', $request->id)); ?>" class="product-card flex flex-col h-full group hover:border-primary/40 transition duration-300">
                    <?php if (isset($component)) { $__componentOriginalb95b02cf6f4a7bdaf0af07e9e1921571 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb95b02cf6f4a7bdaf0af07e9e1921571 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.buy-request-card-media','data' => ['buyRequest' => $request]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('buy-request-card-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['buy-request' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($request)]); ?>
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
                        <div class="flex items-center text-[10px] sm:text-xs text-secondary-text mb-1.5 sm:mb-2 space-x-1 sm:space-x-2 truncate">
                            <?php if($request->country): ?>
                                <span class="flex items-center whitespace-nowrap"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> <?php echo e($request->country->name); ?></span>
                                <span class="text-gray-300 hidden sm:inline">•</span>
                            <?php endif; ?>
                            <span class="truncate"><?php echo e($request->category->name ?? __('site.home.general')); ?></span>
                        </div>
                        <h3 class="font-heading font-semibold text-sm sm:text-lg text-primary-text mb-3 sm:mb-4 line-clamp-2 group-hover:text-primary transition flex-grow"><?php echo e($request->title); ?></h3>
                        <span class="btn-primary block w-full text-center rounded-lg sm:rounded-xl py-1.5 sm:py-2.5 text-[11px] sm:text-sm font-medium mt-auto">
                            <?php echo e(__('site.home.submit_offer')); ?>

                        </span>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<!-- Search-focused marketplace guide -->
<section class="py-12 sm:py-20 bg-secondary-bg border-t border-border">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16">
            <div data-reveal>
                <p class="text-sm font-semibold text-primary uppercase tracking-wider mb-3"><?php echo e(__('site.home.marketplace_tagline')); ?></p>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-5"><?php echo e(__('site.home.marketplace_heading')); ?></h2>
                <div class="space-y-4 text-secondary-text leading-relaxed">
                    <p>
                        Zheng Marketplace brings together listings for crypto account verification, KYC services,
                        exchange accounts, merchant solutions, digital banking, and other online business needs.
                        Compare clear service details, pricing, countries, and expected delivery times before making a request.
                    </p>
                    <p>
                        Start with our <a href="<?php echo e(route('categories.index')); ?>" class="text-primary hover:underline font-medium">service categories</a>,
                        explore availability by <a href="<?php echo e(route('countries.index')); ?>" class="text-primary hover:underline font-medium">country</a>,
                        or browse all <a href="<?php echo e(route('services.index')); ?>" class="text-primary hover:underline font-medium">verified digital services</a>.
                        Each dedicated listing provides the information needed to choose the right option.
                    </p>
                </div>
            </div>

            <div data-reveal>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-dark mb-5"><?php echo e(__('site.home.faq')); ?></h2>
                <div class="space-y-3">
                    <details class="group bg-white border border-border rounded-xl p-4">
                        <summary class="font-semibold text-primary-text cursor-pointer list-none flex items-center justify-between">
                            <?php echo e(__('site.home.faq_services_q')); ?>

                            <span class="text-primary text-xl group-open:rotate-45 transition">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-secondary-text leading-relaxed"><?php echo e(__('site.home.faq_services_a')); ?></p>
                    </details>
                    <details class="group bg-white border border-border rounded-xl p-4">
                        <summary class="font-semibold text-primary-text cursor-pointer list-none flex items-center justify-between">
                            <?php echo e(__('site.home.faq_browse_q')); ?>

                            <span class="text-primary text-xl group-open:rotate-45 transition">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-secondary-text leading-relaxed"><?php echo e(__('site.home.faq_browse_a')); ?></p>
                    </details>
                    <details class="group bg-white border border-border rounded-xl p-4">
                        <summary class="font-semibold text-primary-text cursor-pointer list-none flex items-center justify-between">
                            <?php echo e(__('site.home.faq_request_q')); ?>

                            <span class="text-primary text-xl group-open:rotate-45 transition">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-secondary-text leading-relaxed"><?php echo e(__('site.home.faq_request_a')); ?></p>
                    </details>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-8 sm:py-16 lg:py-20 bg-dark text-white">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-xl sm:text-2xl lg:text-3xl font-heading font-bold mb-6 sm:mb-10 lg:mb-12" data-reveal><?php echo e(__('site.home.why_us')); ?></h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 md:gap-8" data-reveal-stagger>
            <div class="px-2 py-3 sm:p-6">
                <div class="w-11 h-11 sm:w-16 sm:h-16 bg-white/10 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-3 sm:mb-6">
                    <svg class="w-5 h-5 sm:w-8 sm:h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h3 class="text-base sm:text-xl font-semibold mb-1.5 sm:mb-3"><?php echo e(__('site.home.trusted_secure')); ?></h3>
                <p class="text-sm sm:text-base text-gray-400 leading-snug"><?php echo e(__('site.home.trusted_secure_desc')); ?></p>
            </div>
            <div class="px-2 py-3 sm:p-6">
                <div class="w-11 h-11 sm:w-16 sm:h-16 bg-white/10 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-3 sm:mb-6">
                    <svg class="w-5 h-5 sm:w-8 sm:h-8 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h3 class="text-base sm:text-xl font-semibold mb-1.5 sm:mb-3"><?php echo e(__('site.home.fast_delivery')); ?></h3>
                <p class="text-sm sm:text-base text-gray-400 leading-snug"><?php echo e(__('site.home.fast_delivery_desc')); ?></p>
            </div>
            <div class="px-2 py-3 sm:p-6">
                <div class="w-11 h-11 sm:w-16 sm:h-16 bg-white/10 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-3 sm:mb-6">
                    <svg class="w-5 h-5 sm:w-8 sm:h-8 text-warning" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                </div>
                <h3 class="text-base sm:text-xl font-semibold mb-1.5 sm:mb-3"><?php echo e(__('site.home.direct_communication')); ?></h3>
                <p class="text-sm sm:text-base text-gray-400 leading-snug"><?php echo e(__('site.home.direct_communication_desc')); ?></p>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\zheng-marketplace\resources\views/home.blade.php ENDPATH**/ ?>