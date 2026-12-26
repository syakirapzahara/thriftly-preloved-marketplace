<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'product_id',
        'buyer_id',
        'seller_id',
        'offer_id',
        'address_id',
        'address_snapshot',
        'final_price',
        'handover_method',
        'buyer_note',
        'seller_note',
        'status',
        'cancelled_by',
        'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'address_snapshot' => 'array',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    /**
     * Return immutable address snapshot captured at checkout, with fallback to live relation for legacy rows.
     *
     * @return array{recipient_name: string, phone: string, address_line: string, city: string, postal_code: string}
     */
    public function shippingSnapshot(): array
    {
        if (is_array($this->address_snapshot) && ! empty($this->address_snapshot['address_line'])) {
            return [
                'recipient_name' => (string) ($this->address_snapshot['recipient_name'] ?? ''),
                'phone' => (string) ($this->address_snapshot['phone'] ?? ''),
                'address_line' => (string) ($this->address_snapshot['address_line'] ?? ''),
                'city' => (string) ($this->address_snapshot['city'] ?? ''),
                'postal_code' => (string) ($this->address_snapshot['postal_code'] ?? ''),
            ];
        }

        $addr = $this->address;

        return [
            'recipient_name' => (string) ($addr?->recipient_name ?? '-'),
            'phone' => (string) ($addr?->phone ?? '-'),
            'address_line' => (string) ($addr?->address_line ?? '-'),
            'city' => (string) ($addr?->city ?? ''),
            'postal_code' => (string) ($addr?->postal_code ?? ''),
        ];
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending' => 'badge-soft-warning',
            'in_progress' => 'badge-soft-info',
            'completed' => 'badge-soft-success',
            'cancelled' => 'badge-soft-danger',
            default => 'badge-soft-neutral',
        };
    }

    public function formattedPrice(): string
    {
        return 'Rp ' . number_format($this->final_price, 0, ',', '.');
    }
}
