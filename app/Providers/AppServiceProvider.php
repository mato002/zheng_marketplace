<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\Category;
use App\Models\Page;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        View::composer('layouts.public', function ($view) {
            $footerPages = Page::where('is_active', true)->select('title', 'slug')->get();
            $footerCategories = Category::where('is_active', true)
                ->whereHas('services', fn ($query) => $query->where('status', 'active'))
                ->select('name', 'slug')
                ->take(4)
                ->get();
            $cartCount = \App\Support\Cart::count();

            $view->with(compact('footerPages', 'footerCategories', 'cartCount'));
        });

        View::composer(['layouts.app', 'layouts.header'], function ($view) {
            $view->with('adminHeaderStats', cache()->remember('admin_header_stats', 30, function () {
                return [
                    'payments' => \App\Models\Order::where('payment_status', 'submitted')->count(),
                    'tickets' => \App\Models\Ticket::whereIn('status', ['open', 'in_progress'])->count(),
                    'leads' => \App\Models\Lead::where('status', 'new')->count(),
                ];
            }));
        });
    }
}
