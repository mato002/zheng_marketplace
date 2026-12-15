<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Support\AdminTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = AdminTable::query('orders', $request)
            ->latest()
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['buyer', 'seller', 'service', 'buyRequest', 'confirmedBy', 'items.service']);
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,completed,cancelled,disputed',
            'payment_action' => 'nullable|in:confirm,reject',
            'payment_note' => 'nullable|string|max:1000',
        ]);

        if (($validated['payment_action'] ?? null) === 'confirm') {
            $order->confirmPayment($request->user(), $validated['payment_note'] ?? null);
            return redirect()->route('admin.orders.show', $order)->with('success', 'USDT payment confirmed. Order marked as paid.');
        }

        if (($validated['payment_action'] ?? null) === 'reject') {
            $order->rejectPayment($request->user(), $validated['payment_note'] ?? 'Payment rejected — please resubmit a valid TX.');
            return redirect()->route('admin.orders.show', $order)->with('success', 'Payment rejected. Buyer can resubmit a TX hash.');
        }

        $previousStatus = $order->status;
        $order->update([
            'status' => $validated['status'],
            'dispute_resolved_at' => $previousStatus === 'disputed' && $validated['status'] !== 'disputed'
                ? now()
                : $order->dispute_resolved_at,
        ]);

        if ($validated['status'] === 'paid' && $order->payment_status !== 'confirmed') {
            $order->confirmPayment($request->user(), $validated['payment_note'] ?? null);
        }

        return redirect()->route('admin.orders.show', $order)->with('success', 'Order status updated successfully.');
    }

    public function downloadDocument(Order $order, ?OrderItem $orderItem = null): StreamedResponse
    {
        $order->load(['service', 'items.service']);

        if ($orderItem !== null) {
            abort_unless((int) $orderItem->order_id === (int) $order->id, 404);
        }

        $service = $order->resolveDocumentService($orderItem);
        abort_unless($service, 404, 'No downloadable document on this order.');

        return Storage::disk('local')->download(
            $service->document_path,
            $service->document_original_name ?: basename($service->document_path)
        );
    }
}
