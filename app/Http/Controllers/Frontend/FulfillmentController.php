<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Notifications\OrderDeliveryNotification;
use App\Support\StoredUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FulfillmentController extends Controller
{
    public function startWork(Order $order, OrderItem $item)
    {
        $this->authorizeSellerItem($order, $item);
        abort_unless($order->isPaymentConfirmed(), 422, 'Work can start after payment is confirmed.');
        abort_if($order->status === 'disputed' || in_array($item->fulfillment_status, ['delivered', 'accepted', 'disputed'], true), 422);

        $item->update(['fulfillment_status' => 'in_progress']);

        return back()->with('success', 'Order item marked in progress.');
    }

    public function deliver(Request $request, Order $order, OrderItem $item)
    {
        $this->authorizeSellerItem($order, $item);
        abort_unless($order->isPaymentConfirmed(), 422, 'Delivery is available after payment is confirmed.');
        abort_if($order->status === 'disputed' || in_array($item->fulfillment_status, ['accepted', 'disputed'], true), 422);
        abort_if($item->service?->isPayToDownload(), 422, 'This product is delivered automatically after payment.');

        $validated = $request->validate([
            'delivery_message' => 'nullable|string|max:10000|required_without:delivery_file',
            'delivery_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,doc,docx,zip|max:20480|required_without:delivery_message',
        ]);

        $path = null;
        if ($request->hasFile('delivery_file')) {
            $path = StoredUpload::storeOrFail($request->file('delivery_file'), 'order-deliveries/'.$order->id, 'delivery_file', 'local');
        }

        try {
            $item->update([
                'fulfillment_status' => 'delivered',
                'delivery_message' => trim((string) ($validated['delivery_message'] ?? '')),
                'delivery_file_path' => $path ?: $item->delivery_file_path,
                'delivery_file_name' => $path ? $request->file('delivery_file')->getClientOriginalName() : $item->delivery_file_name,
                'delivered_at' => now(),
            ]);
        } catch (\Throwable $exception) {
            StoredUpload::delete($path, 'local');
            throw $exception;
        }

        $this->notifyBuyer($order, $item->fresh());

        return back()->with('success', 'Delivery sent to the buyer.');
    }

    public function accept(Request $request, string $orderNumber, OrderItem $item)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        $this->authorizeBuyerOrder($request, $order);
        abort_unless((int) $item->order_id === (int) $order->id, 404);
        abort_unless($item->fulfillment_status === 'delivered', 422, 'Only delivered items can be accepted.');

        $item->update(['fulfillment_status' => 'accepted', 'accepted_at' => now()]);

        $remaining = $order->items()->whereNotIn('fulfillment_status', ['accepted'])->whereDoesntHave('service', function ($query) {
            $query->where('is_digital_download', true)->whereNotNull('document_path');
        })->exists();
        if (! $remaining && $order->isPaymentConfirmed()) {
            $order->update(['status' => 'completed']);
        }

        return redirect()->to($order->payUrl())->with('success', 'Delivery accepted. Thank you.');
    }

    public function dispute(Request $request, string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        $this->authorizeBuyerOrder($request, $order);
        abort_unless($order->isPaymentConfirmed(), 422, 'A dispute can be opened after payment is confirmed.');
        abort_if($order->status === 'disputed', 422, 'This order is already under review.');

        $validated = $request->validate(['dispute_reason' => 'required|string|min:10|max:3000']);
        $order->update([
            'status' => 'disputed',
            'dispute_reason' => $validated['dispute_reason'],
            'disputed_at' => now(),
        ]);
        $order->items()->whereIn('fulfillment_status', ['pending', 'in_progress', 'delivered'])->update(['fulfillment_status' => 'disputed']);

        return redirect()->to($order->payUrl())->with('success', 'The order was sent to admin support for dispute review.');
    }

    public function download(Request $request, string $orderNumber, OrderItem $item): StreamedResponse
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        abort_unless($order->canAccessDownload($request->input('token', $request->query('token')), $request->user()), 403);
        abort_unless((int) $item->order_id === (int) $order->id && filled($item->delivery_file_path), 404);
        abort_unless(Storage::disk('local')->exists($item->delivery_file_path), 404);

        return Storage::disk('local')->download($item->delivery_file_path, $item->delivery_file_name ?: basename($item->delivery_file_path));
    }

    private function authorizeSellerItem(Order $order, OrderItem $item): void
    {
        abort_unless((int) $item->order_id === (int) $order->id, 404);
        abort_unless((int) $item->seller_id === (int) auth()->id(), 403);
    }

    private function authorizeBuyerOrder(Request $request, Order $order): void
    {
        abort_unless($order->canAccessOrder($request->input('token', $request->query('token')), $request->user()), 403);
    }

    private function notifyBuyer(Order $order, OrderItem $item): void
    {
        $notification = new OrderDeliveryNotification($order, $item);
        try {
            $order->loadMissing('buyer');
            if ($order->buyer) {
                $order->buyer->notify($notification);
            } elseif (filled($order->guest_email)) {
                Notification::route('mail', $order->guest_email)->notify($notification);
            }
        } catch (\Throwable $exception) {
            report($exception);
        }
    }
}
