<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = ['buyer_id', 'seller_id', 'service_id', 'last_message_at'];

    protected function casts(): array
    {
        return ['last_message_at' => 'datetime'];
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->oldest();
    }

    public function otherParticipant(User $user): ?User
    {
        return (int) $user->id === (int) $this->buyer_id ? $this->seller : $this->buyer;
    }

    public function includes(User $user): bool
    {
        return (int) $user->id === (int) $this->buyer_id || (int) $user->id === (int) $this->seller_id;
    }
}
