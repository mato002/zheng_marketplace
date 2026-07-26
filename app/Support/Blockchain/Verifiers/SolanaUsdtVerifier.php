<?php

namespace App\Support\Blockchain\Verifiers;

use App\Models\Order;
use App\Support\Blockchain\Contracts\NetworkVerifier;
use App\Support\Blockchain\VerificationResult;
use Illuminate\Support\Facades\Http;

class SolanaUsdtVerifier implements NetworkVerifier
{
    public function verify(Order $order, array $networkConfig): VerificationResult
    {
        $txHash = trim((string) $order->tx_hash);
        if ($txHash === '') {
            return VerificationResult::failed('Transaction hash is missing.');
        }

        $provider = $networkConfig['provider_config'] ?? config('blockchain.providers.solscan');
        $apiKey = trim((string) ($provider['api_key'] ?? ''));
        $baseUrl = rtrim($provider['base_url'] ?? 'https://pro-api.solscan.io/v2.0', '/');

        if ($apiKey === '') {
            return VerificationResult::unconfigured(
                'Solscan API key is not configured. Confirm this payment manually for now.'
            );
        }

        $headers = [
            'Accept' => 'application/json',
            'token' => $apiKey,
        ];

        $response = Http::timeout(25)
            ->withHeaders($headers)
            ->get("{$baseUrl}/transaction/detail", [
                'tx' => $txHash,
            ]);

        if ($response->status() === 404) {
            return VerificationResult::pending('Solana transaction not indexed yet.');
        }

        if (! $response->successful()) {
            // Fallback public endpoint style used by some Solscan plans.
            $fallback = Http::timeout(25)
                ->withHeaders($headers)
                ->get('https://api-v2.solscan.io/v2/transaction/detail', ['tx' => $txHash]);

            if (! $fallback->successful()) {
                return VerificationResult::pending('Waiting for Solscan to return this transaction.');
            }

            $payload = $fallback->json();
        } else {
            $payload = $response->json();
        }

        $data = $payload['data'] ?? $payload;
        if (! is_array($data) || empty($data)) {
            return VerificationResult::pending('Solana transaction details are not ready yet.');
        }

        $status = strtolower((string) ($data['status'] ?? $data['txStatus'] ?? ''));
        if (in_array($status, ['fail', 'failed', 'error'], true)) {
            return VerificationResult::failed('Solana transaction failed on-chain.');
        }

        $expectedMint = strtolower((string) ($networkConfig['usdt_contract'] ?? ''));
        $expectedTo = strtolower(trim((string) $order->payment_address));
        $expectedAmount = (float) $order->payment_amount_usdt;
        $tolerance = (float) config('blockchain.amount_tolerance_usdt', 0.01);
        $decimals = (int) ($networkConfig['decimals'] ?? 6);

        $transfers = collect($data['token_transfers'] ?? $data['tokenTransfers'] ?? $data['parsed_instructions'] ?? []);

        foreach ($transfers as $transfer) {
            if (! is_array($transfer)) {
                continue;
            }

            $mint = strtolower((string) ($transfer['token_address'] ?? $transfer['mint'] ?? $transfer['tokenAddress'] ?? ''));
            $to = strtolower((string) ($transfer['destination'] ?? $transfer['to_address'] ?? $transfer['to'] ?? ''));
            $raw = $transfer['amount'] ?? $transfer['token_amount'] ?? $transfer['tokenAmount'] ?? null;

            if ($expectedMint && $mint !== '' && $mint !== $expectedMint) {
                continue;
            }

            if ($to !== '' && $to !== $expectedTo) {
                continue;
            }

            if ($raw === null) {
                continue;
            }

            $amount = is_numeric($raw) && (float) $raw > 1000
                ? ((float) $raw) / (10 ** $decimals)
                : (float) $raw;

            if ($amount + $tolerance < $expectedAmount) {
                return VerificationResult::failed(
                    'USDT amount too low on-chain ('.number_format($amount, 2).' USDT, expected '.number_format($expectedAmount, 2).' USDT).'
                );
            }

            return VerificationResult::verified(
                'Solana USDT transfer verified ('.number_format($amount, 2).' USDT).',
                1
            );
        }

        return VerificationResult::pending('Transaction found but matching USDT transfer is not confirmed yet.');
    }
}
