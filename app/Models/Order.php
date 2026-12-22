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
        'final_price',
        'payment_proof',
        'tracking_number',
        'status',
    ];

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

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending_payment' => 'bg-warning text-dark',
            'waiting_verification' => 'bg-info text-dark',
            'paid' => 'bg-primary',
            'shipped' => 'bg-dark',
            'completed' => 'bg-success',
            'cancelled' => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    public function formattedPrice(): string
    {
        return 'Rp ' . number_format($this->final_price, 0, ',', '.');
    }
}
