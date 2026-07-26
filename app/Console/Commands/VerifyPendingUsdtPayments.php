<?php

namespace App\Console\Commands;

use App\Jobs\VerifyUsdtPaymentJob;
use App\Models\Order;
use App\Support\Blockchain\BlockchainVerifier;
use Illuminate\Console\Command;

class VerifyPendingUsdtPayments extends Command
{
    protected $signature = 'payments:verify-pending';

    protected $description = 'Queue blockchain verification for submitted USDT orders';

    public function handle(BlockchainVerifier $verifier): int
    {
        if (! $verifier->isAutoVerifyEnabled()) {
            $this->info('Auto-verify is disabled. Manual confirmation mode is active.');

            return self::SUCCESS;
        }

        $orders = Order::query()
            ->where('payment_method', 'usdt')
            ->where('payment_status', 'submitted')
            ->whereNotNull('tx_hash')
            ->get();

        $queued = 0;

        foreach ($orders as $order) {
            if (! $verifier->shouldDispatchVerification($order)) {
                continue;
            }

            VerifyUsdtPaymentJob::dispatch($order);
            $queued++;
        }

        $this->info("Queued {$queued} order(s) for blockchain verification.");

        return self::SUCCESS;
    }
}
