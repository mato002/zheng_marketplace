<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentAttempt extends Model
{
    protected $fillable = [
        'order_id', 'provider', 'reference', 'amount_subunits', 'currency', 'status',
        'authorization_url', 'provider_transaction_id', 'provider_data', 'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_subunits' => 'integer',
            'provider_data' => 'array',
            'verified_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
