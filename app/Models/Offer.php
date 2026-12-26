<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Offer extends Model
{
    protected $fillable = [
        'product_id',
        'buyer_id',
        'offered_price',
        'message',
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

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending' => 'badge-soft-warning',
            'accepted' => 'badge-soft-success',
            'rejected' => 'badge-soft-danger',
            'cancelled' => 'badge-soft-neutral',
            default => 'badge-soft-neutral',
        };
    }

    public function formattedPrice(): string
    {
        return 'Rp ' . number_format($this->offered_price, 0, ',', '.');
    }
}
