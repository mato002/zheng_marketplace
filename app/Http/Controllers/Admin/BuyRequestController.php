<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BuyRequest;
use App\Models\Category;
use App\Models\Country;
use App\Support\AdminTable;
use App\Support\AdminVisibility;
use App\Support\StoredUpload;
use Illuminate\Http\Request;

class BuyRequestController extends Controller
{
    public function index(Request $request)
    {
        $buyRequests = AdminTable::query('buy-requests', $request)
            ->latest()
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();
        $categories = Category::where('is_active', true)->get();
        $countries = Country::orderBy('name')->get();

        return view('admin.buy_requests.index', compact('buyRequests', 'categories', 'countries'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $countries = Country::orderBy('name')->get();

        return view('admin.buy_requests.create', compact('categories', 'countries'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateBuyRequest($request);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = StoredUpload::storeOrFail(
                $request->file('featured_image'),
                'buy-requests/featured',
                'featured_image'
            );
        } else {
            unset($validated['featured_image']);
        }

        $validated['domain'] = $this->normalizeDomain($validated['domain'] ?? null);

        BuyRequest::create($validated);

        return redirect()->route('admin.buy-requests.index')->with('success', 'Buy Request created successfully.');
    }

    public function show(BuyRequest $buyRequest)
    {
        return redirect()->route('admin.buy-requests.edit', $buyRequest);
    }

    public function edit(BuyRequest $buyRequest)
    {
        $categories = Category::where('is_active', true)->get();
        $countries = Country::orderBy('name')->get();

        return view('admin.buy_requests.edit', compact('buyRequest', 'categories', 'countries'));
    }

    public function update(Request $request, BuyRequest $buyRequest)
    {
        $validated = $this->validateBuyRequest($request);
        $validated['domain'] = $this->normalizeDomain($validated['domain'] ?? null);

        if ($request->hasFile('featured_image')) {
            $newImage = StoredUpload::storeOrFail(
                $request->file('featured_image'),
                'buy-requests/featured',
                'featured_image'
            );
            $oldImage = $buyRequest->featured_image;
            $validated['featured_image'] = $newImage;
            $buyRequest->update($validated);
            StoredUpload::delete($oldImage);
        } else {
            unset($validated['featured_image']);
            $buyRequest->update($validated);
        }

        return redirect()->route('admin.buy-requests.index')->with('success', 'Buy Request updated successfully.');
    }

    public function toggleVisibility(BuyRequest $buyRequest)
    {
        if ($buyRequest->status === 'fulfilled') {
            return back()->with('error', 'Fulfilled buy requests cannot be republished from here. Edit the record if needed.');
        }

        $buyRequest->update([
            'status' => AdminVisibility::toggleActiveStatus($buyRequest->status),
        ]);

        return AdminVisibility::flashToggleResult(
            $buyRequest->title,
            AdminVisibility::isPublishedStatus($buyRequest->status)
        );
    }

    public function destroy(BuyRequest $buyRequest)
    {
        StoredUpload::delete($buyRequest->featured_image);
        $buyRequest->delete();

        return redirect()->route('admin.buy-requests.index')->with('success', 'Buy Request deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateBuyRequest(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'country_id' => 'nullable|exists:countries,id',
            'budget' => 'nullable|string|max:255',
            'quantity' => 'nullable|string|max:255',
            'domain' => 'nullable|string|max:255',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'required|string',
            'status' => 'required|in:active,fulfilled,archived,pending',
        ]);
    }

    private function normalizeDomain(?string $domain): ?string
    {
        if (! filled($domain)) {
            return null;
        }

        $domain = preg_replace('#^https?://#i', '', $domain);
        $domain = preg_replace('#^www\.#i', '', $domain);

        return rtrim($domain, '/') ?: null;
    }
}
