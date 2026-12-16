<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Category;
use App\Models\Country;
use App\Models\SearchHistory;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::with(['category', 'country', 'reviews' => function ($q) {
            $q->where('is_approved', true);
        }])->where('status', 'active');

        // Search filter with full-text search and relevance scoring
        if ($request->has('q') && !empty($request->q)) {
            $searchTerm = $request->q;
            
            // Try full-text search first (MySQL/MariaDB)
            try {
                $query->whereRaw("MATCH(title, description) AGAINST(? IN BOOLEAN MODE)", [$searchTerm])
                      ->orderByRaw("MATCH(title, description) AGAINST(? IN BOOLEAN MODE) DESC", [$searchTerm]);
            } catch (\Exception $e) {
                // Fallback to LIKE queries if full-text search not available
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('title', 'like', '%' . $searchTerm . '%')
                      ->orWhere('description', 'like', '%' . $searchTerm . '%');
                });
            }
        }

        // Category filter
        if ($request->has('category') && !empty($request->category)) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Country filter
        if ($request->has('country') && !empty($request->country)) {
            $query->whereHas('country', function ($q) use ($request) {
                $q->where('iso_code', $request->country);
            });
        }

        // Price range filter
        if ($request->has('min_price') && is_numeric($request->min_price)) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price') && is_numeric($request->max_price)) {
            $query->where('price', '<=', $request->max_price);
        }

        // Minimum rating filter
        if ($request->has('min_rating') && is_numeric($request->min_rating)) {
            $query->withAvg('reviews as average_rating', 'rating')
                  ->having('average_rating', '>=', $request->min_rating);
        }

        // Delivery time filter
        if ($request->has('delivery_time') && !empty($request->delivery_time)) {
            $deliveryTime = $request->delivery_time;
            $query->where(function ($q) use ($deliveryTime) {
                if ($deliveryTime === '1-3') {
                    $q->where('delivery_time', 'like', '%1%')
                      ->orWhere('delivery_time', 'like', '%2%')
                      ->orWhere('delivery_time', 'like', '%3%');
                } elseif ($deliveryTime === '3-7') {
                    $q->where('delivery_time', 'like', '%3%')
                      ->orWhere('delivery_time', 'like', '%4%')
                      ->orWhere('delivery_time', 'like', '%5%')
                      ->orWhere('delivery_time', 'like', '%6%')
                      ->orWhere('delivery_time', 'like', '%7%');
                } elseif ($deliveryTime === '7-14') {
                    $q->where('delivery_time', 'like', '%7%')
                      ->orWhere('delivery_time', 'like', '%8%')
                      ->orWhere('delivery_time', 'like', '%9%')
                      ->orWhere('delivery_time', 'like', '%10%')
                      ->orWhere('delivery_time', 'like', '%11%')
                      ->orWhere('delivery_time', 'like', '%12%')
                      ->orWhere('delivery_time', 'like', '%13%')
                      ->orWhere('delivery_time', 'like', '%14%');
                } elseif ($deliveryTime === '14+') {
                    $q->where('delivery_time', 'like', '%14%')
                      ->orWhere('delivery_time', 'like', '%15%')
                      ->orWhere('delivery_time', 'like', '%16%')
                      ->orWhere('delivery_time', 'like', '%17%')
                      ->orWhere('delivery_time', 'like', '%18%')
                      ->orWhere('delivery_time', 'like', '%19%')
                      ->orWhere('delivery_time', 'like', '%20%')
                      ->orWhere('delivery_time', 'like', '%21%')
                      ->orWhere('delivery_time', 'like', '%30%');
                }
            });
        }

        // Sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'rating':
                $query->withAvg('reviews as average_rating', 'rating')
                      ->orderByDesc('average_rating');
                break;
            case 'popular':
                $query->withCount('orders')
                      ->orderByDesc('orders_count');
                break;
            case 'newest':
            default:
                $query->latest();
                break;
        }

        $services = $query->paginate(16)->withQueryString();
        $categories = Category::where('is_active', true)->get();
        $countries = Country::where('is_active', true)->get();

        // Save search history for logged-in users
        if ($request->has('q') && !empty($request->q)) {
            SearchHistory::create([
                'user_id' => auth()->check() ? auth()->id() : null,
                'query' => $request->q,
                'ip_address' => $request->ip(),
                'filters' => [
                    'category' => $request->category,
                    'country' => $request->country,
                    'min_price' => $request->min_price,
                    'max_price' => $request->max_price,
                    'min_rating' => $request->min_rating,
                    'delivery_time' => $request->delivery_time,
                    'sort' => $request->sort,
                ],
                'results_count' => $services->total(),
            ]);
        }

        return view('frontend.services.index', compact('services', 'categories', 'countries'));
    }

    public function searchHistory(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['searches' => []]);
        }

        $searches = SearchHistory::forUser(auth()->id())
            ->recent(10)
            ->get(['id', 'query', 'created_at']);

        return response()->json(['searches' => $searches]);
    }

    public function show($slug)
    {
        $service = Service::with([
            'category',
            'country',
            'seller',
            'galleryImages',
            'reviews' => fn ($query) => $query->where('is_approved', true)->latest(),
        ])
            ->where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        $relatedServices = Service::with(['category', 'country'])
            ->where('category_id', $service->category_id)
            ->where('id', '!=', $service->id)
            ->where('status', 'active')
            ->take(4)
            ->get();

        return view('frontend.services.show', compact('service', 'relatedServices'));
    }

    public function suggestions(Request $request)
    {
        $query = trim((string) $request->query('q', ''));

        if (mb_strlen($query) < 2) {
            return response()->json(['suggestions' => []]);
        }

        $suggestions = Service::query()
            ->where('status', 'active')
            ->where('title', 'like', '%'.mb_substr($query, 0, 80).'%')
            ->select('title')
            ->distinct()
            ->orderBy('title')
            ->limit(8)
            ->pluck('title');

        return response()->json(['suggestions' => $suggestions]);
    }
}
