<?php

namespace App\Support\Blockchain\Contracts;

use App\Models\Order;
use App\Support\Blockchain\VerificationResult;

interface NetworkVerifier
{
    public function verify(Order $order, array $networkConfig): VerificationResult;
}
