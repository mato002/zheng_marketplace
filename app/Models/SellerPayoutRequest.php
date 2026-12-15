<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerPayoutRequest extends Model
{
    protected $fillable = [
        'seller_id', 'amount', 'currency', 'payout_details', 'status', 'reviewed_by', 'reviewed_at',
        'external_reference', 'admin_note', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payout_details' => 'encrypted',
            'reviewed_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
