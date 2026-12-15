<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Jobs\VerifyUsdtPaymentJob;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentAttempt;
use App\Models\Setting;
use App\Models\Service;
use App\Models\User;
use App\Notifications\PaymentSubmittedNotification;
use App\Support\Blockchain\BlockchainVerifier;
use App\Support\Blockchain\VerificationResult;
use App\Support\Cart;
use App\Support\UsdtNetworks;
use App\Services\PaystackGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CheckoutController extends Controller
{
    public function create()
    {
        Cart::sync();
        abort_unless(! Cart::isEmpty(), 404);

        $networks = UsdtNetworks::paymentsEnabled() ? UsdtNetworks::enabled() : [];
        $paystackEnabled = app(PaystackGateway::class)->enabled();
        if ($networks === [] && ! $paystackEnabled) {
            return $this->paymentsUnavailableResponse();
        }

        return view('frontend.checkout.create', [
            'lines' => Cart::lines(),
            'total' => Cart::subtotal(),
            'networks' => $networks,
            'paystackEnabled' => $paystackEnabled,
        ]);
    }

    public function quickBuy(Service $service)
    {
        abort_unless($service->status === 'active', 404);
        abort_unless($service->price_type === 'fixed' && $service->price > 0, 404);

        if (! UsdtNetworks::paymentsEnabled() && ! app(PaystackGateway::class)->enabled()) {
            return $this->paymentsUnavailableResponse();
        }

        Cart::add($service);

        return redirect()->route('checkout.create');
    }

    public function store(Request $request, PaystackGateway $paystack)
    {
        Cart::sync();
        abort_unless(! Cart::isEmpty(), 422);

        $lines = Cart::lines();
        abort_unless($lines->isNotEmpty(), 422);

        $enabledNetworks = UsdtNetworks::paymentsEnabled() ? UsdtNetworks::enabled() : [];
        $enabledKeys = array_keys($enabledNetworks);
        $enabledMethods = [];
        if ($enabledKeys !== []) $enabledMethods[] = 'usdt';
        if ($paystack->enabled()) $enabledMethods[] = 'paystack';
        if ($enabledMethods === []) {
            return $this->paymentsUnavailableResponse();
        }

        $validated = $request->validate([
            'guest_name' => 'required|string|max:120',
            'guest_email' => 'required|email|max:255',
            'guest_telegram' => 'nullable|string|max:120',
            'payment_method' => ['required', Rule::in($enabledMethods)],
            'payment_network' => [Rule::requiredIf(fn () => $request->input('payment_method') === 'usdt'), 'nullable', Rule::in($enabledKeys)],
        ]);

        $wallet = $validated['payment_method'] === 'usdt' ? UsdtNetworks::wallet($validated['payment_network']) : null;
        abort_if($validated['payment_method'] === 'usdt' && ! $wallet, 422, 'Selected network is not configured.');

        $subtotal = Cart::subtotal();
        $primaryService = $lines->count() === 1 ? $lines->first()['service'] : null;
        $sellerIds = $lines
            ->map(fn ($line) => $line['service']->seller_id ?? null)
            ->filter()
            ->unique()
            ->values();
        $defaultSeller = User::where('role', 'admin')->orderBy('id')->first();
        $orderSellerId = $sellerIds->count() === 1
            ? $sellerIds->first()
            : $defaultSeller?->id;

        $paymentMethod = $validated['payment_method'];
        $paymentCurrency = $paymentMethod === 'paystack' ? $paystack->currency() : 'USD';
        $commissionPercent = min(50, max(0, (float) Setting::get('marketplace_commission_percent', 0)));
        $order = DB::transaction(function () use ($validated, $wallet, $subtotal, $orderSellerId, $lines, $primaryService, $defaultSeller, $paymentMethod, $paymentCurrency, $commissionPercent) {
            $order = Order::create([
                'buyer_id' => auth()->id(),
                'seller_id' => $orderSellerId,
                'service_id' => $primaryService?->id,
                'guest_name' => $validated['guest_name'],
                'guest_email' => $validated['guest_email'],
                'guest_telegram' => $validated['guest_telegram'] ?? null,
                'amount' => $subtotal,
                'commission_percent' => $commissionPercent,
                'payment_amount_usdt' => $paymentMethod === 'usdt' ? $subtotal : null,
                'payment_method' => $paymentMethod,
                'payment_currency' => $paymentCurrency,
                'payment_network' => $paymentMethod === 'usdt' ? $validated['payment_network'] : null,
                'payment_address' => $wallet,
                'payment_status' => 'awaiting_payment',
                'status' => 'pending',
            ]);

            foreach ($lines as $line) {
                $service = $line['service'];
                OrderItem::create([
                    'order_id' => $order->id,
                    'service_id' => $service->id,
                    'seller_id' => $service->seller_id ?: $defaultSeller?->id,
                    'title' => $service->title,
                    'unit_price' => $service->price,
                    'quantity' => $line['quantity'],
                    'line_total' => $line['line_total'],
                ]);
            }

            return $order;
        });

        Cart::clear();

        if ($paymentMethod === 'paystack') {
            $authorizationUrl = $this->initializePaystackAttempt($order, $paystack);
            if ($authorizationUrl) {
                return redirect()->away($authorizationUrl);
            }

            return redirect()->to($order->payUrl())
                ->with('error', 'The order was created, but Paystack checkout could not start. Try again from the payment page.');
        }

        return redirect()->to($order->payUrl())
            ->with('success', 'Order created. Send the exact USDT amount on the selected network.');
    }

    public function pay(Request $request, string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['service', 'items.service'])
            ->firstOrFail();

        abort_unless(in_array($order->payment_method, ['usdt', 'paystack'], true), 404);
        abort_unless(
            $order->canAccessOrder($request->query('token'), $request->user()),
            403,
            'Invalid or missing payment link. Use order lookup with your checkout email or open the link from your confirmation email.'
        );

        return view('frontend.checkout.pay', [
            'order' => $order,
            'network' => $order->networkMeta(),
            'items' => $order->resolvedItems(),
            'accessToken' => $request->query('token'),
            'paystackEnabled' => app(PaystackGateway::class)->enabled(),
            'latestPaymentAttempt' => $order->paymentAttempts()->latest()->first(),
        ]);
    }

    public function redirectFromTxSubmit(Request $request, string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        return redirect()->to($order->payUrl());
    }

    public function submitTx(Request $request, string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        abort_unless($order->payment_method === 'usdt', 404);
        abort_unless(
            $order->canAccessOrder($request->input('token', $request->query('token')), $request->user()),
            403
        );
        abort_unless(in_array($order->payment_status, ['awaiting_payment', 'rejected', 'submitted'], true), 422);

        $validated = $request->validate([
            'tx_hash' => 'required|string|min:10|max:200',
        ]);

        $txHash = trim($validated['tx_hash']);

        $duplicate = Order::where('tx_hash', $txHash)
            ->where('id', '!=', $order->id)
            ->whereIn('payment_status', ['submitted', 'confirmed'])
            ->exists();

        if ($duplicate) {
            return back()->withErrors(['tx_hash' => 'This transaction hash was already used on another order.']);
        }

        $order->markPaymentSubmitted($txHash);

        $verifier = app(BlockchainVerifier::class);

        if ($verifier->shouldDispatchVerification($order->fresh())) {
            $order->updateBlockchainTracking([
                'blockchain_verification_status' => VerificationResult::PENDING,
                'blockchain_verification_message' => 'Queued for on-chain verification.',
                'blockchain_check_attempts' => 0,
                'blockchain_checked_at' => null,
            ]);
            VerifyUsdtPaymentJob::dispatch($order->fresh());
        } else {
            $order->updateBlockchainTracking([
                'blockchain_verification_status' => VerificationResult::SKIPPED,
                'blockchain_verification_message' => $verifier->isAutoVerifyEnabled()
                    ? 'Auto-verify enabled but API key missing for this network. Awaiting manual confirmation.'
                    : 'Manual confirmation mode. An admin will verify your payment.',
                'blockchain_check_attempts' => 0,
                'blockchain_checked_at' => null,
            ]);
        }

        try {
            Notification::route('telegram', 'admin')
                ->notify(new PaymentSubmittedNotification($order->fresh(['service', 'items'])));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->to($order->payUrl())
            ->with('success', 'Payment submitted. We will verify your USDT transfer and unlock your order shortly.');
    }

    /**
     * Guest download requires a secret download token (not just the order number).
     */
    public function downloadDocument(Request $request, string $orderNumber, ?OrderItem $orderItem = null): StreamedResponse
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['service', 'items.service'])
            ->firstOrFail();

        abort_unless(
            $order->canAccessDownload($request->query('token'), $request->user()),
            403,
            'Invalid or missing download link. Open your pay page or order lookup email to get a secure link.'
        );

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

    private function paymentsUnavailableResponse()
    {
        return response()->view('frontend.checkout.unavailable', [], 503);
    }

    private function initializePaystackAttempt(Order $order, PaystackGateway $gateway): ?string
    {
        $amountSubunits = (int) round(((float) $order->amount) * 100);
        $attempt = $order->paymentAttempts()->create([
            'provider' => 'paystack',
            'reference' => $gateway->newReference(),
            'amount_subunits' => $amountSubunits,
            'currency' => $order->payment_currency,
            'status' => 'initializing',
        ]);

        try {
            $checkout = $gateway->initialize(
                (string) $order->customerEmail(),
                $amountSubunits,
                $order->payment_currency,
                $attempt->reference,
                route('paystack.callback'),
                ['order_number' => $order->order_number]
            );
            $attempt->update(['authorization_url' => $checkout['authorization_url'], 'status' => 'pending']);

            return $checkout['authorization_url'];
        } catch (\Throwable $exception) {
            $attempt->update(['status' => 'failed']);
            report($exception);

            return null;
        }
    }
}
