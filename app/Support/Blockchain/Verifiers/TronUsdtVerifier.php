<?php

namespace App\Support\Blockchain\Verifiers;

use App\Models\Order;
use App\Support\Blockchain\Contracts\NetworkVerifier;
use App\Support\Blockchain\VerificationResult;
use Illuminate\Support\Facades\Http;

class TronUsdtVerifier implements NetworkVerifier
{
    public function verify(Order $order, array $networkConfig): VerificationResult
    {
        $txHash = trim((string) $order->tx_hash);
        if ($txHash === '') {
            return VerificationResult::failed('Transaction hash is missing.');
        }

        $provider = $networkConfig['provider_config'] ?? config('blockchain.providers.tron');
        $apiKey = trim((string) ($provider['api_key'] ?? ''));
        $baseUrl = rtrim($provider['base_url'] ?? 'https://api.trongrid.io', '/');

        $headers = ['Accept' => 'application/json'];
        if ($apiKey !== '') {
            $headers['TRON-PRO-API-KEY'] = $apiKey;
        }

        $eventsResponse = Http::timeout(20)
            ->withHeaders($headers)
            ->get("{$baseUrl}/v1/transactions/{$txHash}/events");

        if (! $eventsResponse->successful()) {
            return VerificationResult::pending('Waiting for Tron network to index this transaction.');
        }

        $events = collect($eventsResponse->json('data', []));
        $expectedTo = $this->normalizeTronAddress((string) $order->payment_address);
        $expectedContract = $networkConfig['usdt_contract'] ?? '';
        $decimals = (int) ($networkConfig['decimals'] ?? 6);
        $expectedAmount = (float) $order->payment_amount_usdt;
        $tolerance = (float) config('blockchain.amount_tolerance_usdt', 0.01);

        foreach ($events as $event) {
            if (($event['event_name'] ?? '') !== 'Transfer') {
                continue;
            }

            $contract = $event['contract_address'] ?? '';
            if ($expectedContract && strcasecmp($contract, $expectedContract) !== 0) {
                continue;
            }

            $to = $this->normalizeTronAddress((string) ($event['result']['to'] ?? $event['result']['1'] ?? ''));
            if ($to !== $expectedTo) {
                continue;
            }

            $rawValue = $event['result']['value'] ?? $event['result']['2'] ?? null;
            if ($rawValue === null) {
                continue;
            }

            $amount = ((float) $rawValue) / (10 ** $decimals);
            if ($amount + $tolerance < $expectedAmount) {
                return VerificationResult::failed(
                    'USDT amount too low on-chain ('.number_format($amount, 2).' USDT, expected '.number_format($expectedAmount, 2).' USDT).'
                );
            }

            return VerificationResult::verified(
                'TRC20 USDT transfer verified ('.number_format($amount, 2).' USDT).',
                1
            );
        }

        return VerificationResult::pending('Transaction found but USDT transfer to your wallet is not indexed yet.');
    }

    private function normalizeTronAddress(string $address): string
    {
        return strtoupper(trim($address));
    }
}
