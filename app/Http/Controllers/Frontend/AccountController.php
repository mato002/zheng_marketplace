<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccountController extends Controller
{
    public function dashboard()
    {
        $userId = auth()->id();

        $orders = $this->userOrdersQuery()
            ->with(['service', 'items'])
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'total' => $this->userOrdersQuery()->count(),
            'pending_payment' => $this->userOrdersQuery()->where('payment_status', 'awaiting_payment')->count(),
            'in_review' => $this->userOrdersQuery()->where('payment_status', 'submitted')->count(),
            'completed' => $this->userOrdersQuery()->whereIn('status', ['paid', 'completed'])->count(),
        ];

        return view('frontend.account.dashboard', compact('orders', 'stats'));
    }

    public function orders(Request $request)
    {
        $orders = $this->userOrdersQuery()
            ->with(['service', 'items'])
            ->when($request->filled('status'), function ($query) use ($request) {
                $status = $request->string('status')->toString();

                if ($status === 'paid') {
                    $query->whereIn('status', ['paid', 'completed']);
                } elseif (in_array($status, ['awaiting_payment', 'submitted', 'confirmed', 'rejected'], true)) {
                    $query->where('payment_status', $status);
                }
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('frontend.account.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless($this->ownsOrder($order), 403);

        $order->load(['service', 'items.service']);

        return view('frontend.account.orders.show', [
            'order' => $order,
            'items' => $order->resolvedItems(),
            'network' => $order->networkMeta(),
        ]);
    }

    public function downloadDocument(Order $order, ?OrderItem $orderItem = null): StreamedResponse
    {
        abort_unless($this->ownsOrder($order), 403);

        abort_unless($order->isPaymentConfirmed(), 403, 'Document unlocks after payment is confirmed.');

        if ($orderItem !== null) {
            abort_unless((int) $orderItem->order_id === (int) $order->id, 404);
        }

        $order->loadMissing(['service', 'items.service']);
        $service = $order->resolveDocumentService($orderItem);
        abort_unless($service, 404, 'No downloadable document on this order.');

        return Storage::disk('local')->download(
            $service->document_path,
            $service->document_original_name ?: basename($service->document_path)
        );
    }

    private function userOrdersQuery()
    {
        $user = auth()->user();

        return Order::query()->where(function ($query) use ($user) {
            $query->where('buyer_id', $user->id)
                ->orWhere('guest_email', $user->email);
        });
    }

    private function ownsOrder(Order $order): bool
    {
        $user = auth()->user();

        if ($order->buyer_id && $order->buyer_id === $user->id) {
            return true;
        }

        return $order->guest_email && strcasecmp($order->guest_email, $user->email) === 0;
    }
}
