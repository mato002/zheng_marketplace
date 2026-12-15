<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'service_id',
        'seller_id',
        'title',
        'unit_price',
        'quantity',
        'line_total',
        'fulfillment_status',
        'delivery_message',
        'delivery_file_path',
        'delivery_file_name',
        'delivered_at',
        'accepted_at',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'line_total' => 'decimal:2',
        'quantity' => 'integer',
        'delivered_at' => 'datetime',
        'accepted_at' => 'datetime',
    ];

    public function getSubtotalAttribute()
    {
        return $this->line_total;
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
