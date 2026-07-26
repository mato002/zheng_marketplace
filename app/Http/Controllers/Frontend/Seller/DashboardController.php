<?php

namespace App\Http\Controllers\Frontend\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $serviceIds = Service::where('seller_id', $user->id)->pluck('id');

        $ordersQuery = Order::query()
            ->where(function ($query) use ($user, $serviceIds) {
                $query->where('seller_id', $user->id)
                    ->orWhereHas('items', fn ($items) => $items->where('seller_id', $user->id));
            });

        $stats = [
            'services' => Service::where('seller_id', $user->id)->count(),
            'orders_total' => (clone $ordersQuery)->count(),
            'awaiting_payment' => (clone $ordersQuery)->where('payment_status', 'awaiting_payment')->count(),
            'paid' => (clone $ordersQuery)->whereIn('status', ['paid', 'completed'])->count(),
        ];

        $recentOrders = (clone $ordersQuery)
            ->with(['items' => fn ($q) => $q->where('seller_id', $user->id)])
            ->latest()
            ->take(5)
            ->get();

        return view('frontend.seller.dashboard', compact('stats', 'recentOrders'));
    }
}
