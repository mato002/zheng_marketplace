<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'buy_request_id',
        'inquiry_type',
        'customer_name',
        'country_id',
        'email',
        'preferred_platform',
        'contact_handle',
        'message',
        'attachment_path',
        'status',
        'admin_notes',
        'ip_address',
    ];

    public function scopeNotSpam($query)
    {
        return $query->where('status', '!=', 'spam');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function buyRequest()
    {
        return $this->belongsTo(BuyRequest::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function getNameAttribute(): ?string
    {
        return $this->attributes['customer_name'] ?? null;
    }

    public function getContactMethodAttribute(): ?string
    {
        return $this->attributes['preferred_platform'] ?? null;
    }

    public function getContactDetailsAttribute(): ?string
    {
        return $this->attributes['contact_handle'] ?? null;
    }
}
