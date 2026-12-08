<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Support\Blockchain\Verifiers\EvmUsdtVerifier;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BlockchainVerifierTest extends TestCase
{
    public function test_evm_transfer_is_verified_after_receipt_and_confirmation_checks(): void
    {
        $baseUrl = 'https://explorer.test/api';
        $contract = '0x'.str_repeat('a', 40);
        $wallet = '0x'.str_repeat('b', 40);
        $toTopic = '0x'.str_repeat('0', 24).substr($wallet, 2);

        Http::fake([
            $baseUrl.'*' => Http::sequence()
                ->push(['result' => [
                    'status' => '0x1',
                    'blockNumber' => '0x10',
                    'logs' => [[
                        'address' => $contract,
                        'topics' => [
                            '0xddf252ad1be2c89b69c2b068fc378daa952ba7f163c4a11628f55a4df523b3ef',
                            '0x'.str_repeat('0', 64),
                            $toTopic,
                        ],
                        'data' => '0xf4240',
                    ]],
                ]])
                ->push(['result' => '0x10']),
        ]);

        $order = new Order([
            'payment_method' => 'usdt',
            'payment_address' => $wallet,
            'payment_amount_usdt' => '1.00',
            'tx_hash' => '0x'.str_repeat('c', 64),
        ]);

        $result = app(EvmUsdtVerifier::class)->verify($order, [
            'provider_config' => ['api_key' => 'test-key', 'base_url' => $baseUrl],
            'usdt_contract' => $contract,
            'decimals' => 6,
        ]);

        $this->assertSame('verified', $result->status);
    }

    public function test_evm_verifier_does_not_confirm_when_latest_block_provider_fails(): void
    {
        $baseUrl = 'https://explorer.test/api';
        $contract = '0x'.str_repeat('a', 40);
        $wallet = '0x'.str_repeat('b', 40);
        $toTopic = '0x'.str_repeat('0', 24).substr($wallet, 2);

        Http::fake([
            $baseUrl.'*' => Http::sequence()
                ->push(['result' => [
                    'status' => '0x1',
                    'blockNumber' => '0x10',
                    'logs' => [[
                        'address' => $contract,
                        'topics' => [
                            '0xddf252ad1be2c89b69c2b068fc378daa952ba7f163c4a11628f55a4df523b3ef',
                            '0x'.str_repeat('0', 64),
                            $toTopic,
                        ],
                        'data' => '0xf4240',
                    ]],
                ]])
                ->push([], 503),
        ]);

        $order = new Order([
            'payment_method' => 'usdt',
            'payment_address' => $wallet,
            'payment_amount_usdt' => '1.00',
            'tx_hash' => '0x'.str_repeat('c', 64),
        ]);

        $result = app(EvmUsdtVerifier::class)->verify($order, [
            'provider_config' => ['api_key' => 'test-key', 'base_url' => $baseUrl],
            'usdt_contract' => $contract,
            'decimals' => 6,
        ]);

        $this->assertSame('pending', $result->status);
        $this->assertStringContainsString('confirmations', strtolower($result->message));
    }
}
