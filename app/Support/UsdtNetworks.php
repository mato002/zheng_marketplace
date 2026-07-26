<?php

namespace App\Support;

class UsdtNetworks
{
    /**
     * All supported USDT networks with display metadata and explorer templates.
     * Explorer URL uses {tx} placeholder for the transaction hash.
     */
    public static function all(): array
    {
        return [
            'trc20' => [
                'key' => 'trc20',
                'label' => 'TRC20 (Tron)',
                'short' => 'TRC20',
                'token' => 'USDT',
                'chain' => 'Tron',
                'setting_key' => 'usdt_wallet_trc20',
                'explorer' => 'https://tronscan.org/#/transaction/{tx}',
                'address_hint' => 'Starts with T…',
                'fee_note' => 'Lowest fees — recommended',
                'recommended' => true,
            ],
            'erc20' => [
                'key' => 'erc20',
                'label' => 'ERC20 (Ethereum)',
                'short' => 'ERC20',
                'token' => 'USDT',
                'chain' => 'Ethereum',
                'setting_key' => 'usdt_wallet_erc20',
                'explorer' => 'https://etherscan.io/tx/{tx}',
                'address_hint' => 'Starts with 0x…',
                'fee_note' => 'Higher gas fees',
                'recommended' => false,
            ],
            'bep20' => [
                'key' => 'bep20',
                'label' => 'BEP20 (BNB Smart Chain)',
                'short' => 'BEP20',
                'token' => 'USDT',
                'chain' => 'BSC',
                'setting_key' => 'usdt_wallet_bep20',
                'explorer' => 'https://bscscan.com/tx/{tx}',
                'address_hint' => 'Starts with 0x…',
                'fee_note' => 'Low fees',
                'recommended' => false,
            ],
            'polygon' => [
                'key' => 'polygon',
                'label' => 'Polygon (MATIC)',
                'short' => 'Polygon',
                'token' => 'USDT',
                'chain' => 'Polygon',
                'setting_key' => 'usdt_wallet_polygon',
                'explorer' => 'https://polygonscan.com/tx/{tx}',
                'address_hint' => 'Starts with 0x…',
                'fee_note' => 'Very low fees',
                'recommended' => false,
            ],
            'solana' => [
                'key' => 'solana',
                'label' => 'Solana (SPL)',
                'short' => 'Solana',
                'token' => 'USDT',
                'chain' => 'Solana',
                'setting_key' => 'usdt_wallet_solana',
                'explorer' => 'https://solscan.io/tx/{tx}',
                'address_hint' => 'Base58 address',
                'fee_note' => 'Fast & cheap',
                'recommended' => false,
            ],
            'arbitrum' => [
                'key' => 'arbitrum',
                'label' => 'Arbitrum One',
                'short' => 'Arbitrum',
                'token' => 'USDT',
                'chain' => 'Arbitrum',
                'setting_key' => 'usdt_wallet_arbitrum',
                'explorer' => 'https://arbiscan.io/tx/{tx}',
                'address_hint' => 'Starts with 0x…',
                'fee_note' => 'Low L2 fees',
                'recommended' => false,
            ],
            'optimism' => [
                'key' => 'optimism',
                'label' => 'Optimism',
                'short' => 'Optimism',
                'token' => 'USDT',
                'chain' => 'Optimism',
                'setting_key' => 'usdt_wallet_optimism',
                'explorer' => 'https://optimistic.etherscan.io/tx/{tx}',
                'address_hint' => 'Starts with 0x…',
                'fee_note' => 'Low L2 fees',
                'recommended' => false,
            ],
            'avax' => [
                'key' => 'avax',
                'label' => 'Avalanche C-Chain',
                'short' => 'AVAX C',
                'token' => 'USDT',
                'chain' => 'Avalanche',
                'setting_key' => 'usdt_wallet_avax',
                'explorer' => 'https://snowtrace.io/tx/{tx}',
                'address_hint' => 'Starts with 0x…',
                'fee_note' => 'Low fees',
                'recommended' => false,
            ],
        ];
    }

    public static function get(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }

    public static function keys(): array
    {
        return array_keys(self::all());
    }

    /**
     * Networks that have a wallet address configured in settings.
     */
    public static function enabled(): array
    {
        return collect(self::all())
            ->filter(fn (array $network) => filled(\App\Models\Setting::get($network['setting_key'])))
            ->all();
    }

    public static function wallet(string $networkKey): ?string
    {
        $network = self::get($networkKey);

        return $network ? \App\Models\Setting::get($network['setting_key']) : null;
    }

    public static function explorerUrl(string $networkKey, string $txHash): ?string
    {
        $network = self::get($networkKey);
        if (! $network || ! $txHash) {
            return null;
        }

        return str_replace('{tx}', ltrim($txHash, '#'), $network['explorer']);
    }

    public static function paymentsEnabled(): bool
    {
        return \App\Models\Setting::bool('usdt_payments_enabled', true) && count(self::enabled()) > 0;
    }
}
