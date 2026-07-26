<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BuyRequest;
use App\Models\Category;
use App\Models\Country;
use App\Notifications\BuyRequestSubmittedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class BuyRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = BuyRequest::with(['category', 'country'])->where('status', 'active');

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

        $buyRequests = $query->latest()->paginate(16)->withQueryString();
        $categories = Category::where('is_active', true)->get();
        $countries = Country::where('is_active', true)->get();

        return view('frontend.buy_requests.index', compact('buyRequests', 'categories', 'countries'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $countries = Country::where('is_active', true)->orderBy('name')->get();

        return view('frontend.buy_requests.create', compact('categories', 'countries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'country_id' => 'nullable|exists:countries,id',
            'budget' => 'nullable|string|max:255',
            'quantity' => 'nullable|string|max:255',
            'domain' => 'nullable|string|max:255',
            'description' => 'required|string|max:5000',
        ]);

        if (! empty($validated['domain'])) {
            $domain = preg_replace('#^https?://#i', '', $validated['domain']);
            $domain = preg_replace('#^www\.#i', '', $domain);
            $validated['domain'] = rtrim($domain, '/') ?: null;
        }

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        $buyRequest = BuyRequest::create($validated);

        try {
            Notification::route('telegram', 'admin')
                ->notify(new BuyRequestSubmittedNotification($buyRequest));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('buy-requests.index')
            ->with('success', __('site.buy_requests.submitted_pending'));
    }

    public function show(BuyRequest $buyRequest)
    {
        $isOwner = auth()->check() && (int) $buyRequest->user_id === (int) auth()->id();

        if ($buyRequest->status !== 'active' && ! $isOwner && ! auth()->user()?->isAdmin()) {
            abort(404);
        }

        return view('frontend.buy_requests.show', compact('buyRequest'));
    }
}
