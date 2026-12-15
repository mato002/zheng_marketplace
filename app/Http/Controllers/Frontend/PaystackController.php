<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentAttempt;
use App\Services\PaystackGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class PaystackController extends Controller
{
    public function start(Request $request, Order $order, PaystackGateway $gateway): RedirectResponse
    {
        abort_unless($order->payment_method === 'paystack', 404);
        abort_unless($order->canAccessOrder($request->input('token', $request->query('token')), $request->user()), 403);
        abort_if(in_array($order->status, ['cancelled', 'disputed'], true), 422, 'This order cannot accept a new payment. Contact support.');

        if ($order->isPaymentConfirmed()) {
            return redirect()->to($order->payUrl());
        }
        abort_unless($gateway->enabled(), 503, 'Paystack checkout is not configured.');

        $currency = $gateway->currency();
        $amountSubunits = (int) round(((float) $order->amount) * 100);
        abort_if($amountSubunits < 1, 422, 'Order total must be greater than zero.');

        $attempt = $order->paymentAttempts()->create([
            'provider' => 'paystack',
            'reference' => $gateway->newReference(),
            'amount_subunits' => $amountSubunits,
            'currency' => $currency,
            'status' => 'initializing',
        ]);

        try {
            $checkout = $gateway->initialize(
                (string) $order->customerEmail(),
                $amountSubunits,
                $currency,
                $attempt->reference,
                route('paystack.callback'),
                ['order_number' => $order->order_number]
            );

            $attempt->update([
                'authorization_url' => $checkout['authorization_url'],
                'status' => 'pending',
            ]);

            return redirect()->away($checkout['authorization_url']);
        } catch (Throwable $exception) {
            $attempt->update(['status' => 'failed']);
            report($exception);

            return redirect()->to($order->payUrl())
                ->with('error', 'Could not start Paystack checkout. Please try again or choose USDT.');
        }
    }

    public function callback(Request $request, PaystackGateway $gateway): RedirectResponse
    {
        $reference = (string) $request->query('reference', '');
        $attempt = PaymentAttempt::where('provider', 'paystack')->where('reference', $reference)->firstOrFail();

        try {
            $verified = $gateway->verify($reference);
            $confirmed = $this->applyVerifiedPayment($attempt, $verified);
        } catch (Throwable $exception) {
            report($exception);
            $attempt->load('order');

            return redirect()->to($attempt->order->payUrl())
                ->with('error', 'Paystack has not confirmed this payment yet. The order will update when confirmation arrives.');
        }

        $attempt->load('order');

        return redirect()->to($attempt->order->payUrl())->with(
            $confirmed ? 'success' : 'error',
            $confirmed
                ? 'Payment confirmed. Your order is ready.'
                : 'The payment could not be verified for the exact order amount. Contact support if you were charged.'
        );
    }

    public function webhook(Request $request, PaystackGateway $gateway): JsonResponse
    {
        $rawBody = $request->getContent();
        abort_unless($gateway->validWebhookSignature(
            $rawBody,
            $request->header('Paystack-Signature'),
            $request->header('x-paystack-signature')
        ), 401, 'Invalid Paystack signature.');

        $event = json_decode($rawBody, true);
        if (! is_array($event) || ($event['event'] ?? null) !== 'charge.success') {
            return response()->json(['ok' => true]);
        }

        $reference = (string) data_get($event, 'data.reference', '');
        $attempt = PaymentAttempt::where('provider', 'paystack')->where('reference', $reference)->first();
        if (! $attempt) {
            return response()->json(['ok' => true]);
        }

        try {
            $verified = $gateway->verify($reference);
            $this->applyVerifiedPayment($attempt, $verified);
        } catch (Throwable $exception) {
            Log::warning('Paystack webhook verification failed.', ['reference' => $reference, 'message' => $exception->getMessage()]);

            return response()->json(['ok' => false], 500);
        }

        return response()->json(['ok' => true]);
    }

    private function applyVerifiedPayment(PaymentAttempt $attempt, array $data): bool
    {
        $valid = ($data['status'] ?? null) === 'success'
            && (string) ($data['reference'] ?? '') === $attempt->reference
            && (int) ($data['amount'] ?? 0) === (int) $attempt->amount_subunits
            && strtoupper((string) ($data['currency'] ?? '')) === strtoupper($attempt->currency);

        if (! $valid) {
            $attempt->update(['status' => 'verification_failed', 'verified_at' => now()]);

            return false;
        }

        return DB::transaction(function () use ($attempt, $data) {
            $lockedAttempt = PaymentAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            $order = Order::query()->lockForUpdate()->findOrFail($lockedAttempt->order_id);

            if ($order->payment_method !== 'paystack'
                || strtoupper((string) $order->payment_currency) !== strtoupper($lockedAttempt->currency)
                || (int) round(((float) $order->amount) * 100) !== (int) $lockedAttempt->amount_subunits) {
                $lockedAttempt->update(['status' => 'verification_failed', 'verified_at' => now()]);

                return false;
            }

            $lockedAttempt->update([
                'status' => 'success',
                'provider_transaction_id' => (string) ($data['id'] ?? ''),
                'verified_at' => now(),
            ]);

            if (in_array($order->status, ['cancelled', 'disputed'], true)) {
                $order->update([
                    'payment_note' => 'Paystack reports a successful charge for a cancelled or disputed order. Manual reconciliation is required.',
                ]);

                return false;
            }

            if (! $order->isPaymentConfirmed()) {
                $order->update(['payment_currency' => $lockedAttempt->currency]);
                $order->confirmPayment(null, 'Paystack transaction '.$lockedAttempt->reference.' verified.');
            }

            return true;
        });
    }
}
