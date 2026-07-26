<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Category;
use App\Models\Country;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::with(['category', 'country'])->where('status', 'active');

        if ($request->has('q') && !empty($request->q)) {
            $searchTerm = $request->q;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        if ($request->has('category') && !empty($request->category)) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('country') && !empty($request->country)) {
            $query->whereHas('country', function ($q) use ($request) {
                $q->where('iso_code', $request->country);
            });
        }

        $services = $query->latest()->paginate(16)->withQueryString();
        $categories = Category::where('is_active', true)->get();
        $countries = Country::where('is_active', true)->get();

        return view('frontend.services.index', compact('services', 'categories', 'countries'));
    }

    public function show($slug)
    {
        $service = Service::with([
            'category',
            'country',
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
}
