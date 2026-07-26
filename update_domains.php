<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

foreach (App\Models\Service::all() as $s) {
    $t = strtolower($s->title);
    if (str_contains($t, 'binance')) {
        $s->domain = 'binance.com';
    } elseif (str_contains($t, 'coinbase')) {
        $s->domain = 'coinbase.com';
    } elseif (str_contains($t, 'okx')) {
        $s->domain = 'okx.com';
    } elseif (str_contains($t, 'bybit')) {
        $s->domain = 'bybit.com';
    } elseif (str_contains($t, 'telegram')) {
        $s->domain = 'telegram.org';
    } elseif (str_contains($t, 'wazirx')) {
        $s->domain = 'wazirx.com';
    } else {
        $s->domain = 'stripe.com';
    }
    $s->save();
}

echo "Domains updated.\n";
