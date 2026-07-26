<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BuyRequest;
use App\Models\Category;
use App\Models\Country;
use App\Models\Page;
use App\Models\Service;

class SitemapController extends Controller
{
    public function index()
    {
        $pages = Page::where('is_active', true)->get();
        $services = Service::where('status', 'active')->get();
        $categories = Category::where('is_active', true)
            ->whereHas('services', fn ($query) => $query->where('status', 'active'))
            ->get();
        $countries = Country::where('is_active', true)
            ->whereHas('services', fn ($query) => $query->where('status', 'active'))
            ->get();
        $buyRequests = BuyRequest::where('status', 'active')->get();

        return response()->view('frontend.sitemap', [
            'pages' => $pages,
            'services' => $services,
            'categories' => $categories,
            'countries' => $countries,
            'buyRequests' => $buyRequests,
        ])->header('Content-Type', 'text/xml');
    }
}
