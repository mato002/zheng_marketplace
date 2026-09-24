<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $items = Wishlist::with(['service.category', 'service.country'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(16);

        return view('frontend.account.wishlist', compact('items'));
    }

    public function store(Request $request, Service $service)
    {
        abort_unless($service->status === 'active', 404);

        Wishlist::firstOrCreate([
            'user_id' => auth()->id(),
            'service_id' => $service->id,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['saved' => true]);
        }

        return back()->with('success', __('site.account.wishlist_added'));
    }

    public function destroy(Service $service)
    {
        Wishlist::where('user_id', auth()->id())
            ->where('service_id', $service->id)
            ->delete();

        return back()->with('success', __('site.account.wishlist_removed'));
    }

    public function toggle(Request $request, Service $service)
    {
        abort_unless($service->status === 'active', 404);

        $wishlist = Wishlist::where('user_id', auth()->id())
            ->where('service_id', $service->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            $isWishlisted = false;
        } else {
            Wishlist::create([
                'user_id' => auth()->id(),
                'service_id' => $service->id,
            ]);
            $isWishlisted = true;
        }

        return response()->json([
            'success' => true,
            'is_wishlisted' => $isWishlisted,
        ]);
    }
}
