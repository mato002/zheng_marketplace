<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        Cart::sync();

        return view('frontend.cart.index', [
            'lines' => Cart::lines(),
            'subtotal' => Cart::subtotal(),
        ]);
    }

    public function store(Service $service)
    {
        Cart::add($service);

        if (request()->boolean('redirect_to_cart')) {
            return redirect()->route('cart.index')
                ->with('success', 'Added to cart.');
        }

        return back()->with('success', 'Added to cart.');
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:0|max:99',
        ]);

        Cart::update($service->id, (int) $validated['quantity']);

        return redirect()->route('cart.index')
            ->with('success', $validated['quantity'] > 0 ? 'Cart updated.' : 'Item removed from cart.');
    }

    public function destroy(Service $service)
    {
        Cart::remove($service->id);

        return redirect()->route('cart.index')
            ->with('success', 'Item removed from cart.');
    }
}
