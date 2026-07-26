<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Auto-verify toggle (stored in settings table)
    |--------------------------------------------------------------------------
    |
    | When false (default), TX hashes are stored and admins confirm manually.
    | When true AND API keys are configured, jobs verify on-chain after submit.
    |
    */
    'auto_verify_setting' => 'blockchain_auto_verify_enabled',

    'min_confirmations' => (int) env('BLOCKCHAIN_MIN_CONFIRMATIONS', 1),

    'amount_tolerance_usdt' => (float) env('BLOCKCHAIN_AMOUNT_TOLERANCE', 0.01),

    'max_check_attempts' => (int) env('BLOCKCHAIN_MAX_CHECK_ATTEMPTS', 24),

    'retry_delay_seconds' => (int) env('BLOCKCHAIN_RETRY_DELAY_SECONDS', 30),

    /*
    | Explorer API providers. Keys are stored in settings (admin panel).
    */
    'providers' => [
        'tron' => [
            'label' => 'TronGrid / Tron',
            'setting_key' => 'blockchain_tron_api_key',
            'base_url' => env('BLOCKCHAIN_TRON_API_URL', 'https://api.trongrid.io'),
        ],
        'etherscan' => [
            'label' => 'Etherscan (Ethereum)',
            'setting_key' => 'blockchain_etherscan_api_key',
            'base_url' => env('BLOCKCHAIN_ETHERSCAN_API_URL', 'https://api.etherscan.io/api'),
        ],
        'bscscan' => [
            'label' => 'BscScan (BNB Chain)',
            'setting_key' => 'blockchain_bscscan_api_key',
            'base_url' => env('BLOCKCHAIN_BSCSCAN_API_URL', 'https://api.bscscan.com/api'),
        ],
        'polygonscan' => [
            'label' => 'PolygonScan',
            'setting_key' => 'blockchain_polygonscan_api_key',
            'base_url' => env('BLOCKCHAIN_POLYGONSCAN_API_URL', 'https://api.polygonscan.com/api'),
        ],
        'arbiscan' => [
            'label' => 'Arbiscan',
            'setting_key' => 'blockchain_arbiscan_api_key',
            'base_url' => env('BLOCKCHAIN_ARBISCAN_API_URL', 'https://api.arbiscan.io/api'),
        ],
        'optimism' => [
            'label' => 'Optimism Etherscan',
            'setting_key' => 'blockchain_optimism_api_key',
            'base_url' => env('BLOCKCHAIN_OPTIMISM_API_URL', 'https://api-optimistic.etherscan.io/api'),
        ],
        'snowtrace' => [
            'label' => 'Snowtrace (Avalanche)',
            'setting_key' => 'blockchain_snowtrace_api_key',
            'base_url' => env('BLOCKCHAIN_SNOWTRACE_API_URL', 'https://api.snowtrace.io/api'),
        ],
        'solscan' => [
            'label' => 'Solscan (Solana)',
            'setting_key' => 'blockchain_solscan_api_key',
            'base_url' => env('BLOCKCHAIN_SOLSCAN_API_URL', 'https://pro-api.solscan.io/v2.0'),
        ],
    ],

    /*
    | Per-network blockchain metadata (maps to UsdtNetworks keys).
    */
    'networks' => [
        'trc20' => [
            'provider' => 'tron',
            'verifier' => 'tron',
            'usdt_contract' => 'TR7NHqjeKQxGTCi8q8ZY4pL8otSzgjLj6t',
            'decimals' => 6,
        ],
        'erc20' => [
            'provider' => 'etherscan',
            'verifier' => 'evm',
            'usdt_contract' => '0xdAC17F958D2ee523a2206206994597C13D831ec7',
            'decimals' => 6,
        ],
        'bep20' => [
            'provider' => 'bscscan',
            'verifier' => 'evm',
            'usdt_contract' => '0x55d398326f99059fF775485246999027B3197955',
            'decimals' => 18,
        ],
        'polygon' => [
            'provider' => 'polygonscan',
            'verifier' => 'evm',
            'usdt_contract' => '0xc2132D05D31c914a87C6611C10748AEb04B58e8F',
            'decimals' => 6,
        ],
        'solana' => [
            'provider' => 'solscan',
            'verifier' => 'solana',
            'usdt_contract' => 'Es9vMFrzaCERmJfrF4H2FYD4KCoNkY11McCe8BenwNYB',
            'decimals' => 6,
        ],
        'arbitrum' => [
            'provider' => 'arbiscan',
            'verifier' => 'evm',
            'usdt_contract' => '0xfd086bC7CD5C481DCC9C85ebE478A1C0b69FCbb9',
            'decimals' => 6,
        ],
        'optimism' => [
            'provider' => 'optimism',
            'verifier' => 'evm',
            'usdt_contract' => '0x94b008aA00579c1307B0EF2c499aD98a8ce58e58',
            'decimals' => 6,
        ],
        'avax' => [
            'provider' => 'snowtrace',
            'verifier' => 'evm',
            'usdt_contract' => '0x9702230A8Ea53601f5cBD4dc300971002428256',
            'decimals' => 6,
        ],
    ],

];
