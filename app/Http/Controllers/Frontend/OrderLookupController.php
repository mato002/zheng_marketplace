<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderLookupController extends Controller
{
    public function create()
    {
        return view('frontend.orders.lookup');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'guest_email' => 'required|email|max:255',
            'order_number' => 'nullable|string|max:32',
        ]);

        $query = Order::query()
            ->where('guest_email', $validated['guest_email'])
            ->with(['service', 'items.service'])
            ->latest();

        if (! empty($validated['order_number'])) {
            $query->where('order_number', strtoupper(trim($validated['order_number'])));
        }

        $orders = $query->paginate(12)->withQueryString();

        if ($orders->isEmpty()) {
            return back()
                ->withInput()
                ->withErrors(['guest_email' => __('site.orders.lookup_none')]);
        }

        return view('frontend.orders.lookup', [
            'orders' => $orders,
            'lookupEmail' => $validated['guest_email'],
        ]);
    }
}
