<?php

namespace App\Http\Controllers\Frontend\Seller;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\SellerPayoutRequest;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PayoutController extends Controller
{
    public function index()
    {
        $balance = $this->balanceData(auth()->id());
        $requests = SellerPayoutRequest::where('seller_id', auth()->id())->latest()->paginate(15);

        return view('frontend.seller.payouts.index', compact('balance', 'requests'));
    }

    public function request(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1|max:99999999',
            'payout_details' => 'required|string|min:12|max:3000',
        ]);

        DB::transaction(function () use ($request, $validated) {
            User::query()->lockForUpdate()->findOrFail($request->user()->id);
            $balance = $this->balanceData($request->user()->id);
            if ((float) $validated['amount'] > $balance['available']) {
                throw ValidationException::withMessages(['amount' => 'The request cannot exceed your currently available balance.']);
            }

            SellerPayoutRequest::create([
                'seller_id' => $request->user()->id,
                'amount' => $validated['amount'],
                'currency' => 'USD',
                'payout_details' => trim($validated['payout_details']),
                'status' => 'requested',
            ]);
        });

        return redirect()->route('seller.payouts.index')->with('success', 'Payout request submitted for admin review. Approved payouts are sent manually through Paystack and recorded here.');
    }

    public function balanceData(int $sellerId): array
    {
        $items = OrderItem::with(['order', 'service'])
            ->where('seller_id', $sellerId)
            ->whereHas('order', fn ($query) => $query
                ->where('payment_status', 'confirmed')
                ->whereIn('status', ['paid', 'completed']))
            ->get()
            ->filter(fn (OrderItem $item) => $item->fulfillment_status === 'accepted' || $item->service?->isPayToDownload());

        $gross = $items->sum(fn (OrderItem $item) => (float) $item->line_total);
        $net = $items->sum(function (OrderItem $item) {
            $commissionPercent = min(50, max(0, (float) $item->order->commission_percent));

            return (float) $item->line_total * (1 - $commissionPercent / 100);
        });
        $reserved = (float) SellerPayoutRequest::where('seller_id', $sellerId)
            ->whereIn('status', ['requested', 'approved', 'paid'])
            ->sum('amount');

        return [
            'gross' => round($gross, 2),
            'net' => round($net, 2),
            'reserved' => round($reserved, 2),
            'available' => round(max(0, $net - $reserved), 2),
            'commission_percent' => (float) Setting::get('marketplace_commission_percent', 0),
        ];
    }
}
