<?php

namespace App\Support\Blockchain;

use App\Models\Order;
use App\Models\Setting;
use App\Support\Blockchain\Contracts\NetworkVerifier;
use App\Support\Blockchain\Verifiers\EvmUsdtVerifier;
use App\Support\Blockchain\Verifiers\SolanaUsdtVerifier;
use App\Support\Blockchain\Verifiers\TronUsdtVerifier;
use App\Support\UsdtNetworks;

class BlockchainVerifier
{
    public function isAutoVerifyEnabled(): bool
    {
        return Setting::bool(config('blockchain.auto_verify_setting', 'blockchain_auto_verify_enabled'), false);
    }

    public function providerApiKey(string $providerKey): ?string
    {
        $provider = config("blockchain.providers.{$providerKey}");
        if (! $provider) {
            return null;
        }

        $key = trim((string) Setting::get($provider['setting_key'], ''));

        return $key !== '' ? $key : null;
    }

    public function isProviderConfigured(string $providerKey): bool
    {
        return $this->providerApiKey($providerKey) !== null;
    }

    public function networkConfig(string $networkKey): ?array
    {
        $blockchain = config("blockchain.networks.{$networkKey}");
        if (! $blockchain) {
            return null;
        }

        $providerKey = $blockchain['provider'] ?? null;
        $provider = $providerKey ? config("blockchain.providers.{$providerKey}") : null;

        if ($provider) {
            $blockchain['provider_config'] = $provider + [
                'api_key' => $this->providerApiKey($providerKey),
            ];
        }

        return $blockchain + ['key' => $networkKey];
    }

    public function isNetworkReady(string $networkKey): bool
    {
        $config = $this->networkConfig($networkKey);
        if (! $config) {
            return false;
        }

        $providerKey = $config['provider'] ?? null;

        return $providerKey && $this->isProviderConfigured($providerKey);
    }

    /**
     * @return array<int, array{key: string, label: string, ready: bool, provider: string|null}>
     */
    public function networkReadiness(): array
    {
        return collect(UsdtNetworks::all())
            ->map(function (array $network) {
                $config = $this->networkConfig($network['key']);
                $providerKey = $config['provider'] ?? null;
                $provider = $providerKey ? config("blockchain.providers.{$providerKey}") : null;

                return [
                    'key' => $network['key'],
                    'label' => $network['label'],
                    'provider' => $provider['label'] ?? null,
                    'ready' => $this->isNetworkReady($network['key']),
                    'wallet_configured' => filled(Setting::get($network['setting_key'])),
                ];
            })
            ->values()
            ->all();
    }

    public function integrationSummary(): array
    {
        $enabled = $this->isAutoVerifyEnabled();
        $readyNetworks = collect($this->networkReadiness())->where('ready', true)->count();
        $walletNetworks = collect($this->networkReadiness())->where('wallet_configured', true)->count();

        return [
            'auto_verify_enabled' => $enabled,
            'ready_networks' => $readyNetworks,
            'wallet_networks' => $walletNetworks,
            'mode' => $enabled && $readyNetworks > 0 ? 'auto' : 'manual',
            'status_label' => $enabled
                ? ($readyNetworks > 0 ? 'Auto-verify active' : 'Waiting for API keys')
                : 'Manual confirmation (default)',
        ];
    }

    public function shouldDispatchVerification(Order $order): bool
    {
        if ($order->payment_method !== 'usdt' || ! filled($order->tx_hash)) {
            return false;
        }

        if (! $this->isAutoVerifyEnabled()) {
            return false;
        }

        return $this->isNetworkReady((string) $order->payment_network);
    }

    public function verify(Order $order): VerificationResult
    {
        if ($order->payment_method !== 'usdt') {
            return VerificationResult::skipped('Not a USDT order.');
        }

        if (! filled($order->tx_hash)) {
            return VerificationResult::failed('Transaction hash is missing.');
        }

        if (! $this->isAutoVerifyEnabled()) {
            return VerificationResult::skipped('Auto-verify is disabled. Awaiting manual admin confirmation.');
        }

        $networkKey = (string) $order->payment_network;
        $config = $this->networkConfig($networkKey);

        if (! $config) {
            return VerificationResult::unconfigured('Blockchain config missing for this network.');
        }

        if (! $this->isNetworkReady($networkKey)) {
            return VerificationResult::unconfigured('Explorer API key is not configured for this network.');
        }

        return $this->verifierFor($config['verifier'] ?? null)->verify($order, $config);
    }

    public function recordResult(Order $order, VerificationResult $result): void
    {
        $order->updateBlockchainTracking([
            'blockchain_verification_status' => $result->status,
            'blockchain_verification_message' => $result->message,
            'blockchain_checked_at' => now(),
            'blockchain_check_attempts' => ((int) $order->blockchain_check_attempts) + 1,
        ]);
    }

    private function verifierFor(?string $type): NetworkVerifier
    {
        return match ($type) {
            'tron' => app(TronUsdtVerifier::class),
            'evm' => app(EvmUsdtVerifier::class),
            'solana' => app(SolanaUsdtVerifier::class),
            default => new class implements NetworkVerifier
            {
                public function verify(Order $order, array $networkConfig): VerificationResult
                {
                    return VerificationResult::unconfigured('No verifier registered for this network.');
                }
            },
        };
    }
}
