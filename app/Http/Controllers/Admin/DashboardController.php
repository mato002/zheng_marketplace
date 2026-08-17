<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BuyRequest;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Review;
use App\Models\Service;
use App\Models\Ticket;

class DashboardController extends Controller
{
    public function index()
    {
        $monthStart = now()->startOfMonth();

        $totalServices = Service::count();
        $activeServices = Service::where('status', 'active')->count();
        $totalBuyRequests = BuyRequest::count();
        $newLeadsCount = Lead::where('created_at', '>=', now()->subDays(7))->count();
        $openLeadsCount = Lead::where('status', 'new')->count();
        $pendingReviewsCount = Review::where('is_approved', false)->count();
        $pendingModerationCount = Service::where('status', 'draft')->count();

        $totalOrders = Order::count();
        $paymentsToConfirm = Order::where('payment_status', 'submitted')->count();
        $awaitingPayment = Order::where('payment_status', 'awaiting_payment')->count();
        $openTickets = Ticket::whereIn('status', ['open', 'in_progress'])->count();

        $revenueThisMonth = (float) Order::whereIn('status', ['paid', 'completed'])
            ->where(function ($q) use ($monthStart) {
                $q->where('paid_at', '>=', $monthStart)
                    ->orWhere(function ($q2) use ($monthStart) {
                        $q2->whereNull('paid_at')->where('created_at', '>=', $monthStart);
                    });
            })
            ->sum('amount');

        $revenueAllTime = (float) Order::whereIn('status', ['paid', 'completed'])->sum('amount');

        $recentLeads = Lead::notSpam()->with('service')->latest()->take(6)->get();
        $recentOrders = Order::with('service')->latest()->take(6)->get();
        $recentTickets = Ticket::with('user')->latest()->take(6)->get();

        return view('dashboard', compact(
            'totalServices',
            'activeServices',
            'totalBuyRequests',
            'newLeadsCount',
            'openLeadsCount',
            'pendingReviewsCount',
            'pendingModerationCount',
            'totalOrders',
            'paymentsToConfirm',
            'awaitingPayment',
            'openTickets',
            'revenueThisMonth',
            'revenueAllTime',
            'recentLeads',
            'recentOrders',
            'recentTickets'
        ));
    }
}
