<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ \App\Support\LocaleManager::currentMeta()['dir'] ?? 'ltr' }}">
    <head>
        @include('partials.seo-head')
        <style>
            .hide-scrollbar::-webkit-scrollbar {
                display: none;
            }
            .hide-scrollbar {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }

            /* Keep desktop header actions in one stable horizontal row. */
            @media (min-width: 1024px) {
                .site-header-inner {
                    gap: 1.5rem;
                }

                .site-desktop-nav {
                    min-width: 0;
                    flex: 1 1 auto;
                    justify-content: center;
                }

                .site-desktop-actions {
                    flex: 0 0 auto;
                    white-space: nowrap;
                }

                .site-desktop-actions > a,
                .site-desktop-actions > div,
                .site-desktop-actions a {
                    white-space: nowrap;
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-secondary-bg flex flex-col min-h-screen text-primary-text pb-20 lg:pb-0">
        <!-- Header / Navigation -->
        <header class="glass-nav sticky top-0 z-50 transition-all duration-300 w-full">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="site-header-inner flex justify-between items-center h-16 sm:h-20">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('home') }}" data-turbo-frame="main-content" class="flex items-center font-heading font-extrabold text-xl sm:text-2xl tracking-tight whitespace-nowrap">
                            <x-site-logo class="text-xl sm:text-2xl" />
                        </a>
                    </div>

                    <!-- Desktop Navigation -->
                    <nav class="site-desktop-nav hidden lg:flex space-x-4 sm:space-x-6 items-center flex-shrink min-w-0">
                        <a href="{{ route('home') }}" data-turbo-frame="main-content" data-nav-match="/" class="text-secondary-text hover:text-primary font-medium transition whitespace-nowrap text-sm {{ request()->routeIs('home') ? 'text-primary' : '' }}">{{ __('site.nav.home') }}</a>
                        <a href="{{ route('services.index') }}" data-turbo-frame="main-content" data-nav-match="/services,/checkout,/pay,/cart" class="text-secondary-text hover:text-primary font-medium transition whitespace-nowrap text-sm {{ request()->routeIs('services.*', 'checkout.*', 'cart.*') ? 'text-primary' : '' }}">{{ __('site.nav.services') }}</a>
                        <a href="{{ route('buy-requests.index') }}" data-turbo-frame="main-content" data-nav-match="/buy-requests" class="text-secondary-text hover:text-primary font-medium transition whitespace-nowrap text-sm {{ request()->routeIs('buy-requests.*') ? 'text-primary' : '' }}">{{ __('site.nav.buy_requests') }}</a>
                        <a href="{{ route('categories.index') }}" data-turbo-frame="main-content" data-nav-match="/categories" class="text-secondary-text hover:text-primary font-medium transition whitespace-nowrap text-sm {{ request()->routeIs('categories.*') ? 'text-primary' : '' }}">{{ __('site.nav.categories') }}</a>
                        <a href="{{ route('countries.index') }}" data-turbo-frame="main-content" data-nav-match="/countries" class="text-secondary-text hover:text-primary font-medium transition whitespace-nowrap text-sm {{ request()->routeIs('countries.*') ? 'text-primary' : '' }}">{{ __('site.nav.countries') }}</a>
                    </nav>

                    <!-- Desktop Actions -->
                    <div class="site-desktop-actions hidden lg:flex items-center gap-2 flex-nowrap flex-shrink-0 min-w-max">
                        <x_dark-mode-toggle />
                        <x_language-switcher />
                        <x_notification-center />
                        <a href="{{ route('cart.index') }}" data-turbo-frame="main-content" data-nav-match="/cart" class="relative inline-flex items-center justify-center p-2 text-secondary-text hover:text-primary transition rounded-lg hover:bg-primary/5 whitespace-nowrap" title="{{ __('site.nav.cart') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            @if(($cartCount ?? 0) > 0)
                                <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 flex items-center justify-center bg-primary text-white text-[10px] font-bold rounded-full">{{ $cartCount > 9 ? '9+' : $cartCount }}</span>
                            @endif
                        </a>
                        @auth
                            @include('partials.storefront-user-menu')
                        @else
                            <div class="inline-flex items-center gap-1 flex-nowrap whitespace-nowrap">
                                <a href="{{ route('login') }}" data-turbo="false" class="inline-flex items-center text-sm font-medium text-secondary-text hover:text-primary px-3 py-2 transition whitespace-nowrap">{{ __('site.nav.sign_in') }}</a>
                                <a href="{{ route('register') }}" data-turbo="false" class="inline-flex items-center text-sm font-medium text-primary border border-primary/30 hover:bg-primary/5 px-3 py-2 rounded-lg transition whitespace-nowrap">{{ __('site.nav.register') }}</a>
                            </div>
                        @endauth
                        <a href="{{ route('contact.show') }}" data-turbo-frame="main-content" class="btn-primary inline-flex items-center justify-center text-sm px-4 py-2 whitespace-nowrap">
                            {{ __('site.nav.contact_us') }}
                        </a>
                    </div>

                    <!-- Mobile Actions -->
                    <div class="flex items-center gap-1 lg:hidden">
                        <x_dark-mode-toggle />
                        <x_language-switcher />
                        <x_notification-center class="!p-2" />
                        <a href="{{ route('cart.index') }}" data-turbo-frame="main-content" class="relative p-2 text-primary-text hover:text-primary">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            @if(($cartCount ?? 0) > 0)
                                <span class="absolute top-0 right-0 min-w-[16px] h-4 px-1 flex items-center justify-center bg-primary text-white text-[9px] font-bold rounded-full">{{ $cartCount > 9 ? '9+' : $cartCount }}</span>
                            @endif
                        </a>
                        @auth
                            @include('partials.storefront-user-menu', ['showName' => false])
                        @else
                            <a href="{{ route('login') }}" data-turbo="false" class="text-primary-text hover:text-primary p-2">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content (Turbo Frame) -->
        <turbo-frame id="main-content" data-turbo-action="advance" class="turbo-frame-shell flex-grow w-full block">
            <span class="hidden" data-page-title="{{ \App\Support\Seo::pageTitle(trim($__env->yieldContent('title')) ?: null) }}"></span>
            <main class="w-full">
                @yield('content')
            </main>
            @include('partials.flash')
        </turbo-frame>

        <!-- Footer -->
        <footer class="bg-dark text-white pt-16 pb-8">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-8 md:gap-12 mb-12">
                    <div class="col-span-2 lg:col-span-1">
                        <a href="{{ route('home') }}" data-turbo-frame="main-content" class="flex items-center mb-4 md:mb-6 font-heading font-extrabold text-2xl tracking-tight">
                            <x-site-logo variant="light" class="text-2xl text-white" img-class="h-9 w-9 flex-shrink-0 rounded object-cover" />
                        </a>
                        <p class="text-gray-400 text-sm leading-relaxed mb-6">
                            {{ \App\Models\Setting::get('footer_text', 'Your trusted partner for verified digital identities.') }}
                        </p>
                        <x-contact-channels variant="icons" class="flex items-center flex-wrap gap-3 mt-2" />
                    </div>
                    <div>
                        <h4 class="font-heading font-semibold text-lg mb-4">{{ __('site.footer.quick_links') }}</h4>
                        <ul class="space-y-3 text-sm text-gray-400">
                            <li><a href="{{ route('services.index') }}" data-turbo-frame="main-content" class="hover:text-primary transition">{{ __('site.footer.all_services') }}</a></li>
                            <li><a href="{{ route('buy-requests.index') }}" data-turbo-frame="main-content" class="hover:text-primary transition">{{ __('site.nav.buy_requests') }}</a></li>
                            <li><a href="{{ route('categories.index') }}" data-turbo-frame="main-content" class="hover:text-primary transition">{{ __('site.nav.categories') }}</a></li>
                            <li><a href="{{ route('countries.index') }}" data-turbo-frame="main-content" class="hover:text-primary transition">{{ __('site.nav.countries') }}</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-heading font-semibold text-lg mb-4">{{ __('site.footer.top_categories') }}</h4>
                        <ul class="space-y-3 text-sm text-gray-400">
                            @foreach($footerCategories ?? [] as $footerCategory)
                                <li><a href="{{ route('categories.show', $footerCategory->slug) }}" data-turbo-frame="main-content" class="hover:text-primary transition">{{ $footerCategory->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-heading font-semibold text-lg mb-4">{{ __('site.footer.support') }}</h4>
                        <ul class="space-y-3 text-sm text-gray-400">
                            <li><a href="{{ route('contact.show') }}" data-turbo-frame="main-content" class="hover:text-primary transition">{{ __('site.nav.contact_us') }}</a></li>
                            <li><a href="{{ route('orders.lookup') }}" data-turbo-frame="main-content" class="hover:text-primary transition">{{ __('site.footer.find_order') }}</a></li>
                            @auth
                                <li><a href="{{ route('account.dashboard') }}" data-turbo="false" class="hover:text-primary transition">{{ __('site.nav.my_account') }}</a></li>
                            @endauth
                            @if(isset($footerPages))
                                @foreach($footerPages as $fPage)
                                    <li><a href="{{ route('pages.show', $fPage->slug) }}" data-turbo-frame="main-content" class="hover:text-primary transition">{{ $fPage->title }}</a></li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
                    <p><a href="https://mathiasodhiambo.netlify.app/" target="_blank" rel="noopener" data-turbo="false" class="hover:text-white transition">&copy; {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'Zheng Marketplace') }}. {{ __('site.footer.all_rights') }}</a></p>
                    <x-contact-channels variant="links" class="flex flex-wrap justify-center gap-x-6 gap-y-2 mt-4 md:mt-0" />
                </div>
            </div>
        </footer>

        <!-- Mobile Bottom Navigation Bar -->
        <div class="site-mobile-nav lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-border z-50 px-2 sm:px-6 pb-safe pt-1 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]" x-data="{ moreOpen: false }">
            <div x-show="moreOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4" class="absolute bottom-full left-0 right-0 bg-white border-t border-border p-4 shadow-lg">
                <div class="grid grid-cols-2 gap-3 text-center">
                    <a href="{{ route('countries.index') }}" data-turbo-frame="main-content" data-nav-match="/countries" class="flex flex-col items-center gap-1.5 p-3 rounded-xl hover:bg-secondary-bg transition {{ request()->routeIs('countries.*') ? 'bg-primary/5' : '' }}">
                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center"><svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 12a9 9 0 0117.89 0M3.055 12a9 9 0 0017.89 0M12 3a13.5 13.5 0 010 18M3 12h18"></path></svg></div>
                        <span class="text-xs font-medium text-primary-text">{{ __('site.nav.countries') }}</span>
                    </a>
                    <a href="{{ route('contact.show') }}" data-turbo-frame="main-content" data-nav-match="/contact" class="flex flex-col items-center gap-1.5 p-3 rounded-xl hover:bg-secondary-bg transition {{ request()->routeIs('contact.*') ? 'bg-primary/5' : '' }}">
                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center"><svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></div>
                        <span class="text-xs font-medium text-primary-text">{{ __('site.nav.contact') }}</span>
                    </a>
                </div>
            </div>
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home') }}" data-turbo-frame="main-content" data-nav-match="/" class="site-nav-item flex flex-col items-center justify-center w-full h-full text-xs font-medium {{ request()->routeIs('home') ? 'text-primary' : 'text-secondary-text' }}"><svg class="w-6 h-6 mb-1" fill="{{ request()->routeIs('home') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M5 10v10h14V10"></path></svg>{{ __('site.nav.home') }}</a>
                <a href="{{ route('services.index') }}" data-turbo-frame="main-content" data-nav-match="/services,/checkout,/pay,/cart" class="site-nav-item flex flex-col items-center justify-center w-full h-full text-xs font-medium {{ request()->routeIs('services.*', 'checkout.*', 'cart.*') ? 'text-primary' : 'text-secondary-text' }}"><svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 01-2 2H7a2 2 0 01-2-2m14 0V9a2 2 0 00-2-2H7a2 2 0 00-2 2v2"></path></svg>{{ __('site.nav.services') }}</a>
                <div class="flex flex-col items-center justify-center w-full h-full relative"><a href="{{ route('buy-requests.index') }}" data-turbo-frame="main-content" data-nav-match="/buy-requests" class="site-nav-fab absolute -top-6 flex items-center justify-center w-14 h-14 rounded-full bg-primary text-white shadow-lg"><svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a3 3 0 006 0"></path></svg></a><span data-nav-label="/buy-requests" class="text-[10px] font-medium mt-8 {{ request()->routeIs('buy-requests.*') ? 'text-primary' : 'text-secondary-text' }}">{{ __('site.nav.requests') }}</span></div>
                <a href="{{ route('categories.index') }}" data-turbo-frame="main-content" data-nav-match="/categories" class="site-nav-item flex flex-col items-center justify-center w-full h-full text-xs font-medium {{ request()->routeIs('categories.*') ? 'text-primary' : 'text-secondary-text' }}"><svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>{{ __('site.nav.categories') }}</a>
                <button @click="moreOpen = !moreOpen" type="button" data-nav-match="/countries,/contact" class="site-nav-more flex flex-col items-center justify-center w-full h-full text-xs font-medium text-secondary-text"><svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01"></path></svg>{{ __('site.nav.more') }}</button>
            </div>
        </div>
    </body>
</html>
