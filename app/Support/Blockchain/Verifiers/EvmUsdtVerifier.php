<?php

namespace App\Support\Blockchain\Verifiers;

use App\Models\Order;
use App\Support\Blockchain\Contracts\NetworkVerifier;
use App\Support\Blockchain\VerificationResult;
use Illuminate\Support\Facades\Http;

class EvmUsdtVerifier implements NetworkVerifier
{
    private const TRANSFER_TOPIC = '0xddf252ad1be2c89b69c2b068fc378daa952ba7f163c4a11628f55a4df523b3ef';

    public function verify(Order $order, array $networkConfig): VerificationResult
    {
        $txHash = trim((string) $order->tx_hash);
        if ($txHash === '') {
            return VerificationResult::failed('Transaction hash is missing.');
        }

        $provider = $networkConfig['provider_config'] ?? null;

        if (! $provider) {
            return VerificationResult::unconfigured('EVM explorer API is not configured for this network.');
        }

        $apiKey = trim((string) ($provider['api_key'] ?? ''));
        if ($apiKey === '') {
            return VerificationResult::unconfigured('Explorer API key is missing.');
        }

        $baseUrl = rtrim($provider['base_url'] ?? '', '/');
        $response = Http::timeout(20)->get($baseUrl, [
            'module' => 'proxy',
            'action' => 'eth_getTransactionReceipt',
            'txhash' => $txHash,
            'apikey' => $apiKey,
        ]);

        if (! $response->successful()) {
            return VerificationResult::pending('Waiting for explorer API response.');
        }

        $receipt = $response->json('result');
        if (! is_array($receipt) || empty($receipt)) {
            return VerificationResult::pending('Transaction receipt not available yet.');
        }

        if (strtolower((string) ($receipt['status'] ?? '')) !== '0x1') {
            return VerificationResult::failed('Transaction failed on-chain.');
        }

        $expectedTo = strtolower((string) $order->payment_address);
        $usdtContract = strtolower((string) ($networkConfig['usdt_contract'] ?? ''));
        $decimals = (int) ($networkConfig['decimals'] ?? 6);
        $expectedAmount = (float) $order->payment_amount_usdt;
        $tolerance = (float) config('blockchain.amount_tolerance_usdt', 0.01);
        $minConfirmations = (int) config('blockchain.min_confirmations', 1);

        $blockNumber = $this->hexToInt($receipt['blockNumber'] ?? '0x0');
        $confirmations = $this->confirmationsForBlock($baseUrl, $apiKey, $blockNumber);

        if ($confirmations < $minConfirmations) {
            return VerificationResult::pending(
                "Waiting for confirmations ({$confirmations}/{$minConfirmations}).",
                $confirmations
            );
        }

        foreach ($receipt['logs'] ?? [] as $log) {
            if (strtolower((string) ($log['address'] ?? '')) !== $usdtContract) {
                continue;
            }

            $topics = $log['topics'] ?? [];
            if (count($topics) < 3 || strtolower($topics[0]) !== self::TRANSFER_TOPIC) {
                continue;
            }

            $to = $this->topicToAddress($topics[2]);
            if ($to !== $expectedTo) {
                continue;
            }

            $amount = $this->hexToInt($log['data'] ?? '0x0') / (10 ** $decimals);
            if ($amount + $tolerance < $expectedAmount) {
                return VerificationResult::failed(
                    'USDT amount too low on-chain ('.number_format($amount, 2).' USDT, expected '.number_format($expectedAmount, 2).' USDT).'
                );
            }

            return VerificationResult::verified(
                'USDT transfer verified ('.number_format($amount, 2).' USDT).',
                $confirmations
            );
        }

        return VerificationResult::failed('No matching USDT transfer to your wallet was found in this transaction.');
    }

    private function confirmationsForBlock(string $baseUrl, string $apiKey, int $txBlock): int
    {
        if ($txBlock <= 0) {
            return 0;
        }

        $response = Http::timeout(15)->get($baseUrl, [
            'module' => 'proxy',
            'action' => 'eth_blockNumber',
            'apikey' => $apiKey,
        ]);

        if (! $response->successful()) {
            return 0;
        }

        $latestBlock = $response->json('result');
        if (! is_string($latestBlock) || ! str_starts_with(strtolower($latestBlock), '0x')) {
            return 0;
        }

        $latest = $this->hexToInt($latestBlock);

        return max(0, $latest - $txBlock + 1);
    }

    private function hexToInt(string $hex): int
    {
        $digits = preg_replace('/^0x/i', '', trim($hex)) ?? '';

        return $digits === '' || ! ctype_xdigit($digits) ? 0 : (int) hexdec($digits);
    }

    private function topicToAddress(string $topic): string
    {
        return '0x'.strtolower(substr($topic, -40));
    }
}
