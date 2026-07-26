<?php

namespace App\Jobs;

use App\Models\Order;
use App\Support\Blockchain\BlockchainVerifier;
use App\Support\Blockchain\VerificationResult;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class VerifyUsdtPaymentJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public function __construct(public Order $order) {}

    public function handle(BlockchainVerifier $verifier): void
    {
        $order = $this->order->fresh();

        if (! $order || $order->payment_status === 'confirmed' || ! filled($order->tx_hash)) {
            return;
        }

        if (! in_array($order->payment_status, ['submitted', 'awaiting_payment', 'rejected'], true)) {
            return;
        }

        $result = $verifier->verify($order);
        $verifier->recordResult($order, $result);

        if ($result->isVerified()) {
            $order->confirmPayment(null, $result->message ?? 'Auto-confirmed via blockchain API.');
            Log::info('USDT payment auto-confirmed', ['order' => $order->order_number, 'tx' => $order->tx_hash]);

            return;
        }

        if ($result->shouldRetry()) {
            $maxAttempts = (int) config('blockchain.max_check_attempts', 24);

            if ($order->blockchain_check_attempts < $maxAttempts) {
                self::dispatch($order)->delay(now()->addSeconds((int) config('blockchain.retry_delay_seconds', 30)));

                return;
            }

            $order->updateBlockchainTracking([
                'blockchain_verification_status' => VerificationResult::FAILED,
                'blockchain_verification_message' => 'Auto-verify timed out. Please confirm manually on the block explorer.',
            ]);
        }
    }
}
