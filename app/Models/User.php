<?php

namespace App\Models;

use App\Support\StoredUpload;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'status', 'suspended_until', 'avatar', 'phone'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'suspended_until' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function avatarUrl(): ?string
    {
        return StoredUpload::publicUrl($this->avatar);
    }

    public function avatarInitial(): string
    {
        return strtoupper(substr(trim((string) $this->name), 0, 1) ?: '?');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSeller(): bool
    {
        return $this->role === 'seller' || $this->role === 'admin';
    }

    public function isBanned(): bool
    {
        return $this->status === 'banned';
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended' && $this->suspended_until && $this->suspended_until->isFuture();
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function sellerServices()
    {
        return $this->hasMany(Service::class, 'seller_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'user_id');
    }

    public function sellerOrders()
    {
        return $this->hasMany(Order::class, 'seller_id');
    }

    public function sellerApplication()
    {
        return $this->hasOne(SellerApplication::class);
    }

    public function sellerPayoutRequests()
    {
        return $this->hasMany(SellerPayoutRequest::class, 'seller_id');
    }
}
