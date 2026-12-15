<?php

namespace App\Models;

use App\Support\UsdtNetworks;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'buyer_id',
        'seller_id',
        'service_id',
        'buy_request_id',
        'guest_name',
        'guest_email',
        'guest_telegram',
        'amount',
        'commission_percent',
        'payment_method',
        'payment_currency',
        'payment_network',
        'payment_address',
        'payment_amount_usdt',
        'tx_hash',
        'payment_status',
        'payment_submitted_at',
        'paid_at',
        'payment_note',
        'confirmed_by',
        'status',
        'download_token',
        'blockchain_verification_status',
        'blockchain_verification_message',
        'blockchain_checked_at',
        'blockchain_check_attempts',
        'dispute_reason',
        'disputed_at',
        'dispute_resolved_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_amount_usdt' => 'decimal:2',
        'commission_percent' => 'decimal:2',
        'payment_submitted_at' => 'datetime',
        'paid_at' => 'datetime',
        'blockchain_checked_at' => 'datetime',
        'disputed_at' => 'datetime',
        'dispute_resolved_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ZM-'.strtoupper(Str::random(8));
            }

            if (static::hasDownloadTokenColumn() && empty($order->download_token)) {
                $order->download_token = Str::random(64);
            }
        });
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function buyRequest()
    {
        return $this->belongsTo(BuyRequest::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function paymentAttempts()
    {
        return $this->hasMany(PaymentAttempt::class);
    }

    public function lineItems()
    {
        return $this->items()->with('service');
    }

    /**
     * Display-ready order lines (supports legacy single-service orders).
     */
    public function resolvedItems()
    {
        if ($this->relationLoaded('items') && $this->items->isNotEmpty()) {
            return $this->items;
        }

        if ($this->items()->exists()) {
            return $this->items()->with('service')->get();
        }

        if ($this->service) {
            return collect([
                (object) [
                    'id' => null,
                    'title' => $this->service->title,
                    'unit_price' => $this->amount,
                    'quantity' => 1,
                    'line_total' => $this->amount,
                    'subtotal' => $this->amount,
                    'service' => $this->service,
                    'service_id' => $this->service_id,
                ],
            ]);
        }

        return collect();
    }

    public function summaryTitle(): string
    {
        $items = $this->resolvedItems();

        if ($items->isEmpty()) {
            return 'Order';
        }

        if ($items->count() === 1) {
            return $items->first()->title;
        }

        return $items->first()->title . ' +' . ($items->count() - 1) . ' more';
    }

    public function customerName(): string
    {
        return $this->buyer?->name ?? $this->guest_name ?? 'Guest';
    }

    public function customerEmail(): ?string
    {
        return $this->buyer?->email ?? $this->guest_email;
    }

    public function networkMeta(): ?array
    {
        return $this->payment_network ? UsdtNetworks::get($this->payment_network) : null;
    }

    public function explorerUrl(): ?string
    {
        if (! $this->payment_network || ! $this->tx_hash) {
            return null;
        }

        return UsdtNetworks::explorerUrl($this->payment_network, $this->tx_hash);
    }

    public function isAwaitingPayment(): bool
    {
        return $this->payment_status === 'awaiting_payment';
    }

    public function isPaymentSubmitted(): bool
    {
        return $this->payment_status === 'submitted';
    }

    public function isPaymentConfirmed(): bool
    {
        return $this->payment_status === 'confirmed' || in_array($this->status, ['paid', 'completed'], true);
    }

    /**
     * Order line items that include a private downloadable document.
     */
    public function downloadableItems(): Collection
    {
        return $this->resolvedItems()->filter(
            fn ($item) => ($item->service ?? null)?->hasDocument()
        )->values();
    }

    /**
     * Resolve the service document for download (single-item or explicit line).
     */
    public function resolveDocumentService(?OrderItem $orderItem = null): ?Service
    {
        if ($orderItem !== null) {
            if ((int) $orderItem->order_id !== (int) $this->id) {
                return null;
            }

            $service = $orderItem->service;

            return $service && $service->hasDocument() ? $service : null;
        }

        $downloadable = $this->downloadableItems();

        if ($downloadable->count() === 1) {
            return $downloadable->first()->service;
        }

        return $this->service && $this->service->hasDocument() ? $this->service : null;
    }

    public function markPaymentSubmitted(string $txHash): void
    {
        $this->update([
            'tx_hash' => $txHash,
            'payment_status' => 'submitted',
            'payment_submitted_at' => now(),
        ]);
    }

    public static function hasBlockchainColumns(): bool
    {
        static $hasColumns = null;

        if ($hasColumns === null) {
            $hasColumns = Schema::hasColumn((new static)->getTable(), 'blockchain_verification_status');
        }

        return $hasColumns;
    }

    public function updateBlockchainTracking(array $attributes): void
    {
        if (! static::hasBlockchainColumns()) {
            return;
        }

        $this->update($attributes);
    }

    public static function hasDownloadTokenColumn(): bool
    {
        static $has = null;

        if ($has === null) {
            $has = Schema::hasColumn((new static)->getTable(), 'download_token');
        }

        return $has;
    }

    public function ensureDownloadToken(): string
    {
        if (! static::hasDownloadTokenColumn()) {
            return '';
        }

        if (! filled($this->download_token)) {
            $this->forceFill(['download_token' => Str::random(64)])->save();
        }

        return (string) $this->download_token;
    }

    public function downloadUrl($orderItem = null): string
    {
        $params = [$this->order_number];
        $itemId = is_object($orderItem) ? ($orderItem->id ?? null) : null;
        if ($itemId) {
            $params[] = $itemId;
        }

        $url = route('checkout.download', $params);
        $token = $this->ensureDownloadToken();

        return $token !== '' ? $url.'?token='.$token : $url;
    }

    public function payUrl(): string
    {
        $url = route('checkout.pay', $this->order_number);
        $token = $this->ensureDownloadToken();

        return $token !== '' ? $url.'?token='.$token : $url;
    }

    public function canAccessOrder(?string $token = null, ?User $user = null): bool
    {
        if ($user) {
            if ($this->buyer_id && (int) $this->buyer_id === (int) $user->id) {
                return true;
            }

            if ($this->guest_email && strcasecmp($this->guest_email, $user->email) === 0) {
                return true;
            }
        }

        if (! static::hasDownloadTokenColumn()) {
            return false;
        }

        return filled($token)
            && filled($this->download_token)
            && hash_equals((string) $this->download_token, (string) $token);
    }

    public function canAccessDownload(?string $token = null, ?User $user = null): bool
    {
        if (! $this->isPaymentConfirmed()) {
            return false;
        }

        if ($user) {
            if ($this->buyer_id && (int) $this->buyer_id === (int) $user->id) {
                return true;
            }

            if ($this->guest_email && strcasecmp($this->guest_email, $user->email) === 0) {
                return true;
            }
        }

        if (! static::hasDownloadTokenColumn()) {
            return true;
        }

        return filled($token)
            && filled($this->download_token)
            && hash_equals((string) $this->download_token, (string) $token);
    }

    public function confirmPayment(?User $admin = null, ?string $note = null): void
    {
        $this->ensureDownloadToken();

        $this->update([
            'payment_status' => 'confirmed',
            'status' => 'paid',
            'paid_at' => now(),
            'confirmed_by' => $admin?->id,
            'payment_note' => $note,
        ]);

        $this->notifyBuyerPaymentConfirmed();
    }

    public function notifyBuyerPaymentConfirmed(): void
    {
        try {
            $this->loadMissing('buyer');

            if ($this->buyer) {
                $this->buyer->notify(new \App\Notifications\PaymentConfirmedNotification($this));

                return;
            }

            if (filled($this->guest_email)) {
                \Illuminate\Support\Facades\Notification::route('mail', $this->guest_email)
                    ->notify(new \App\Notifications\PaymentConfirmedNotification($this));
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function rejectPayment(?User $admin = null, ?string $note = null): void
    {
        $payload = [
            'payment_status' => 'rejected',
            'confirmed_by' => $admin?->id,
            'payment_note' => $note,
            'tx_hash' => null,
            'payment_submitted_at' => null,
        ];

        if (static::hasBlockchainColumns()) {
            $payload += [
                'blockchain_verification_status' => null,
                'blockchain_verification_message' => null,
                'blockchain_checked_at' => null,
                'blockchain_check_attempts' => 0,
            ];
        }

        $this->update($payload);
    }
}
