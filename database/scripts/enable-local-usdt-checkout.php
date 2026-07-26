<?php

use App\Models\Setting;
use App\Support\UsdtNetworks;

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

Setting::set('usdt_payments_enabled', '1');

if (count(UsdtNetworks::enabled()) === 0) {
    Setting::set('usdt_wallet_trc20', 'TLocalDevWalletReplaceInAdminSettings123');
    echo "Set placeholder TRC20 wallet for local checkout testing.\n";
} else {
    echo "USDT wallet already configured.\n";
}

echo 'payments_enabled='.(UsdtNetworks::paymentsEnabled() ? 'yes' : 'no').PHP_EOL;
