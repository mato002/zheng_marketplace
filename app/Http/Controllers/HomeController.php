<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Country;
use App\Models\HeroSlide;
use App\Models\Service;
use App\Models\BuyRequest;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCategories = Category::where('is_active', true)->take(6)->get();
        $popularCountries = Country::where('is_active', true)->take(6)->get();
        
        $featuredServices = Service::with(['category', 'country'])
            ->where('status', 'active')
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        $featuredBuyRequests = BuyRequest::with(['category', 'country'])
            ->where('status', 'active')
            ->latest()
            ->take(6)
            ->get();

        $heroSlides = HeroSlide::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (HeroSlide $slide) => [
                'image' => $slide->imageUrl(),
                'title' => $slide->title,
                'highlightedText' => $slide->highlighted_text,
                'description' => $slide->description,
            ])
            ->values()
            ->all();

        if ($heroSlides === []) {
            $heroSlides[] = [
                'image' => null,
                'title' => 'Global Crypto Services &',
                'highlightedText' => 'Verification Marketplace',
                'description' => 'Discover verified crypto accounts, KYC services, exchange verification, digital banking, and global business solutions.',
            ];
        }

        return view('home', compact(
            'featuredCategories',
            'popularCountries',
            'featuredServices',
            'featuredBuyRequests',
            'heroSlides',
        ));
    }
}
