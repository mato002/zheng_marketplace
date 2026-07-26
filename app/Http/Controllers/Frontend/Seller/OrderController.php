<?php

namespace App\Http\Controllers\Frontend\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        $orders = Order::query()
            ->where(function ($query) use ($userId) {
                $query->where('seller_id', $userId)
                    ->orWhereHas('items', fn ($items) => $items->where('seller_id', $userId));
            })
            ->with(['items' => fn ($q) => $q->where('seller_id', $userId)])
            ->when($request->filled('status'), function ($query) use ($request) {
                $status = $request->string('status')->toString();
                if ($status === 'paid') {
                    $query->whereIn('status', ['paid', 'completed']);
                } elseif (in_array($status, ['awaiting_payment', 'submitted', 'confirmed', 'rejected'], true)) {
                    $query->where('payment_status', $status);
                }
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('frontend.seller.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless($this->ownsSellerOrder($order), 403);

        $order->load(['items' => fn ($q) => $q->where('seller_id', auth()->id())->with('service')]);

        return view('frontend.seller.orders.show', [
            'order' => $order,
            'items' => $order->items,
        ]);
    }

    private function ownsSellerOrder(Order $order): bool
    {
        $userId = auth()->id();

        if ((int) $order->seller_id === (int) $userId) {
            return true;
        }

        return $order->items()->where('seller_id', $userId)->exists();
    }
}
