<?php

use App\Http\Controllers\DeployHookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Frontend\ServiceController as PublicServiceController;
use App\Http\Controllers\Frontend\BuyRequestController as PublicBuyRequestController;
use App\Http\Controllers\Frontend\CategoryController as PublicCategoryController;
use App\Http\Controllers\Frontend\CountryController as PublicCountryController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\AccountController;
use App\Http\Controllers\Frontend\OrderLookupController;
use App\Http\Controllers\Admin\BulkActionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\BuyRequestController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\TicketController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\DataExportController;
use App\Http\Controllers\Frontend\PageController as FrontendPageController;
use App\Http\Controllers\Frontend\FaviconController;
use App\Http\Controllers\Frontend\PublicMediaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::post('/_deploy/run', [DeployHookController::class, 'run'])
    // The deploy hook must be able to create the session and cache tables on
    // a fresh production database, so it cannot depend on either store.
    ->withoutMiddleware([
        \Illuminate\Session\Middleware\StartSession::class,
        \App\Http\Middleware\SetLocale::class,
    ])
    ->name('deploy.run');

Route::get('/paystack/callback', [\App\Http\Controllers\Frontend\PaystackController::class, 'callback'])->name('paystack.callback');
Route::post('/webhooks/paystack', [\App\Http\Controllers\Frontend\PaystackController::class, 'webhook'])->name('paystack.webhook');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/favicon.ico', FaviconController::class)->name('favicon');
Route::get('/share-image.svg', \App\Http\Controllers\Frontend\ShareImageController::class)->name('share.image');
Route::get('/media/{path}', PublicMediaController::class)->where('path', '.*')->name('media.show');

Route::get('/robots.txt', \App\Http\Controllers\Frontend\RobotsController::class)->name('robots');
Route::get('/sitemap.xml', [\App\Http\Controllers\Frontend\SitemapController::class, 'index'])->name('sitemap');

Route::get('/services', [PublicServiceController::class, 'index'])->name('services.index');
Route::get('/search/suggestions', [PublicServiceController::class, 'suggestions'])
    ->middleware('throttle:60,1')
    ->name('search.suggestions');
Route::get('/services/{slug}', [PublicServiceController::class, 'show'])->name('services.show');
Route::post('/services/{service}/reviews', [\App\Http\Controllers\Frontend\ReviewController::class, 'store'])->name('services.reviews.store');
Route::post('/reviews/{review}/vote', [\App\Http\Controllers\Frontend\ReviewController::class, 'vote'])->name('reviews.vote');
Route::get('/search-history', [\App\Http\Controllers\Frontend\ServiceController::class, 'searchHistory'])->name('search.history');
Route::get('/@{username}', [\App\Http\Controllers\Frontend\UserProfileController::class, 'show'])->name('users.profile');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{service:slug}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/{service:slug}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{service:slug}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::get('/checkout', [\App\Http\Controllers\Frontend\CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [\App\Http\Controllers\Frontend\CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/{service:slug}', [\App\Http\Controllers\Frontend\CheckoutController::class, 'quickBuy'])->name('checkout.quick');
Route::get('/pay/{orderNumber}', [\App\Http\Controllers\Frontend\CheckoutController::class, 'pay'])->name('checkout.pay');
Route::post('/pay/{order}/paystack', [\App\Http\Controllers\Frontend\PaystackController::class, 'start'])->name('paystack.start');
Route::post('/pay/{orderNumber}/tx', [\App\Http\Controllers\Frontend\CheckoutController::class, 'submitTx'])->name('checkout.submit-tx');
Route::get('/pay/{orderNumber}/items/{item}/delivery', [\App\Http\Controllers\Frontend\FulfillmentController::class, 'download'])->name('checkout.delivery.download');
Route::post('/pay/{orderNumber}/items/{item}/accept', [\App\Http\Controllers\Frontend\FulfillmentController::class, 'accept'])->name('checkout.delivery.accept');
Route::post('/pay/{orderNumber}/dispute', [\App\Http\Controllers\Frontend\FulfillmentController::class, 'dispute'])->name('checkout.dispute');
Route::get('/pay/{orderNumber}/tx', [\App\Http\Controllers\Frontend\CheckoutController::class, 'redirectFromTxSubmit'])->name('checkout.submit-tx.get');
Route::get('/pay/{orderNumber}/document/{orderItem?}', [\App\Http\Controllers\Frontend\CheckoutController::class, 'downloadDocument'])->name('checkout.download');

Route::get('/orders/lookup', [OrderLookupController::class, 'create'])->name('orders.lookup');
Route::post('/orders/lookup', [OrderLookupController::class, 'store'])->name('orders.lookup.store');

Route::get('/buy-requests', [PublicBuyRequestController::class, 'index'])->name('buy-requests.index');
Route::get('/buy-requests/create', [PublicBuyRequestController::class, 'create'])->middleware('auth')->name('buy-requests.create');
Route::post('/buy-requests', [PublicBuyRequestController::class, 'store'])->middleware('auth')->name('buy-requests.store');
Route::get('/buy-requests/{buyRequest}', [PublicBuyRequestController::class, 'show'])->name('buy-requests.show');

Route::get('/categories', [PublicCategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{slug}', [PublicCategoryController::class, 'show'])->name('categories.show');

Route::get('/countries', [PublicCountryController::class, 'index'])->name('countries.index');
Route::get('/countries/{iso_code}', [PublicCountryController::class, 'show'])->name('countries.show');

Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'submit'])->middleware('throttle:6,1')->name('contact.submit');

Route::get('/p/{slug}', [FrontendPageController::class, 'show'])->name('pages.show');

Route::middleware('auth')->get('/dashboard', fn () => redirect()->route('account.dashboard'))->name('dashboard');

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/exports/{resource}/{format}', DataExportController::class)
        ->whereIn('format', ['csv', 'pdf'])
        ->name('exports');

    Route::post('bulk/{resource}', BulkActionController::class)->name('bulk');

    Route::patch('categories/{category}/visibility', [CategoryController::class, 'toggleVisibility'])->name('categories.visibility');
    Route::resource('categories', CategoryController::class);
    Route::get('countries/catalog/search', [CountryController::class, 'catalog'])->name('countries.catalog');
    Route::post('countries/import-all', [CountryController::class, 'importAll'])->name('countries.import-all');
    Route::patch('countries/{country}/visibility', [CountryController::class, 'toggleVisibility'])->name('countries.visibility');
    Route::resource('countries', CountryController::class);
    Route::patch('hero-slides/{heroSlide}/toggle', [HeroSlideController::class, 'toggle'])->name('hero-slides.toggle');
    Route::resource('hero-slides', HeroSlideController::class)
        ->parameters(['hero-slides' => 'heroSlide'])
        ->except('show');
    Route::patch('pages/{page}/visibility', [AdminPageController::class, 'toggleVisibility'])->name('pages.visibility');
    Route::resource('pages', AdminPageController::class);
    Route::resource('users', UserController::class)->except(['create', 'show']);
    Route::patch('services/{service}/visibility', [ServiceController::class, 'toggleVisibility'])->name('services.visibility');
    Route::resource('services', ServiceController::class);
    Route::delete('services/{service}/gallery/{galleryImage}', [ServiceController::class, 'destroyGalleryImage'])->name('services.gallery.destroy');
    Route::get('services/{service}/document', [ServiceController::class, 'downloadDocument'])->name('services.document.download');
    Route::get('orders/{order}/document/{orderItem?}', [OrderController::class, 'downloadDocument'])->name('orders.document.download');
    Route::resource('orders', OrderController::class)->except(['create', 'store', 'edit', 'destroy']);
    
    Route::resource('tickets', TicketController::class)->except(['create', 'store', 'edit', 'destroy']);
    Route::post('tickets/{ticket}/reply', [TicketController::class, 'reply'])->name('tickets.reply');
    
    Route::patch('buy-requests/{buyRequest}/visibility', [BuyRequestController::class, 'toggleVisibility'])->name('buy-requests.visibility');
    Route::resource('buy-requests', BuyRequestController::class);
    Route::patch('reviews/{review}/visibility', [ReviewController::class, 'toggleVisibility'])->name('reviews.visibility');
    Route::resource('reviews', ReviewController::class)->except(['create', 'store', 'show']);
    Route::delete('leads/{lead}/duplicates', [LeadController::class, 'destroyDuplicates'])->name('leads.duplicates.destroy');
    Route::resource('leads', LeadController::class)->except(['create', 'store', 'edit']);
    
    Route::get('/moderation', [ModerationController::class, 'index'])->name('moderation.index');
    Route::get('/seller-applications', [\App\Http\Controllers\Admin\SellerApplicationController::class, 'index'])->name('seller-applications.index');
    Route::patch('/seller-applications/{sellerApplication}', [\App\Http\Controllers\Admin\SellerApplicationController::class, 'review'])->name('seller-applications.review');
    Route::get('/payouts', [\App\Http\Controllers\Admin\PayoutController::class, 'index'])->name('payouts.index');
    Route::patch('/payouts/{payoutRequest}', [\App\Http\Controllers\Admin\PayoutController::class, 'update'])->name('payouts.update');
    Route::post('/moderation/service/{service}/approve', [ModerationController::class, 'approveService'])->name('moderation.service.approve');
    Route::post('/moderation/service/{service}/reject', [ModerationController::class, 'rejectService'])->name('moderation.service.reject');
    Route::post('/moderation/buy-request/{buyRequest}/approve', [ModerationController::class, 'approveBuyRequest'])->name('moderation.buy-request.approve');
    Route::post('/moderation/buy-request/{buyRequest}/reject', [ModerationController::class, 'rejectBuyRequest'])->name('moderation.buy-request.reject');
    
    Route::post('/quick-create/categories', [\App\Http\Controllers\Admin\QuickCreateController::class, 'category'])->name('quick-create.categories');
    Route::post('/quick-create/countries', [\App\Http\Controllers\Admin\QuickCreateController::class, 'country'])->name('quick-create.countries');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'store'])->name('settings.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'dashboard'])->name('account.dashboard');
    Route::get('/account/seller-application', [\App\Http\Controllers\Frontend\SellerApplicationController::class, 'create'])->name('seller.application.create');
    Route::post('/account/seller-application', [\App\Http\Controllers\Frontend\SellerApplicationController::class, 'store'])->name('seller.application.store');
    Route::get('/account/orders', [AccountController::class, 'orders'])->name('account.orders.index');
    Route::get('/account/orders/{order:order_number}', [AccountController::class, 'show'])->name('account.orders.show');
    Route::get('/account/orders/{order:order_number}/document/{orderItem?}', [AccountController::class, 'downloadDocument'])->name('account.orders.download');
    Route::post('/account/orders/{order:order_number}/items/{item}/accept', [\App\Http\Controllers\Frontend\FulfillmentController::class, 'accept'])->name('account.orders.items.accept');
    Route::post('/account/orders/{order:order_number}/dispute', [\App\Http\Controllers\Frontend\FulfillmentController::class, 'dispute'])->name('account.orders.dispute');

    Route::get('/account/wishlist', [\App\Http\Controllers\Frontend\WishlistController::class, 'index'])->name('account.wishlist');
    Route::post('/account/wishlist/{service}', [\App\Http\Controllers\Frontend\WishlistController::class, 'store'])->name('account.wishlist.store');
    Route::delete('/account/wishlist/{service}', [\App\Http\Controllers\Frontend\WishlistController::class, 'destroy'])->name('account.wishlist.destroy');
    Route::post('/wishlist/toggle/{service}', [\App\Http\Controllers\Frontend\WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::get('/account/notifications', [\App\Http\Controllers\Frontend\NotificationController::class, 'index'])->name('account.notifications');
    Route::post('/account/notifications/read-all', [\App\Http\Controllers\Frontend\NotificationController::class, 'markAllRead'])->name('account.notifications.read-all');
    Route::post('/account/notifications/{id}/read', [\App\Http\Controllers\Frontend\NotificationController::class, 'markRead'])->name('account.notifications.read');

    Route::get('/account/tickets', [\App\Http\Controllers\Frontend\TicketController::class, 'index'])->name('account.tickets.index');
    Route::get('/account/tickets/create', [\App\Http\Controllers\Frontend\TicketController::class, 'create'])->name('account.tickets.create');
    Route::post('/account/tickets', [\App\Http\Controllers\Frontend\TicketController::class, 'store'])->name('account.tickets.store');
    Route::get('/account/tickets/{ticket}', [\App\Http\Controllers\Frontend\TicketController::class, 'show'])->name('account.tickets.show');
    Route::post('/account/tickets/{ticket}/reply', [\App\Http\Controllers\Frontend\TicketController::class, 'reply'])->name('account.tickets.reply');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Frontend\Seller\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/services', [\App\Http\Controllers\Frontend\Seller\ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [\App\Http\Controllers\Frontend\Seller\ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [\App\Http\Controllers\Frontend\Seller\ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{service}/edit', [\App\Http\Controllers\Frontend\Seller\ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{service}', [\App\Http\Controllers\Frontend\Seller\ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [\App\Http\Controllers\Frontend\Seller\ServiceController::class, 'destroy'])->name('services.destroy');
    Route::get('/orders', [\App\Http\Controllers\Frontend\Seller\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order:order_number}', [\App\Http\Controllers\Frontend\Seller\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order:order_number}/items/{item}/start', [\App\Http\Controllers\Frontend\FulfillmentController::class, 'startWork'])->name('orders.items.start');
    Route::post('/orders/{order:order_number}/items/{item}/deliver', [\App\Http\Controllers\Frontend\FulfillmentController::class, 'deliver'])->name('orders.items.deliver');
    Route::get('/payouts', [\App\Http\Controllers\Frontend\Seller\PayoutController::class, 'index'])->name('payouts.index');
    Route::post('/payouts', [\App\Http\Controllers\Frontend\Seller\PayoutController::class, 'request'])->name('payouts.request');
});

Route::middleware('auth')->prefix('account/messages')->name('account.messages.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Frontend\ConversationController::class, 'index'])->name('index');
    Route::get('/{conversation}/attachments/{message}', [\App\Http\Controllers\Frontend\ConversationController::class, 'downloadAttachment'])->name('attachment');
    Route::get('/{conversation}', [\App\Http\Controllers\Frontend\ConversationController::class, 'show'])->name('show');
    Route::post('/{conversation}', [\App\Http\Controllers\Frontend\ConversationController::class, 'reply'])->name('reply');
});

Route::middleware('auth')->post('/services/{service}/messages', [\App\Http\Controllers\Frontend\ConversationController::class, 'start'])
    ->name('services.messages.start');

require __DIR__.'/auth.php';
