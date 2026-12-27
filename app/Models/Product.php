<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'seller_id',
        'category_id',
        'title',
        'brand',
        'size',
        'condition_grade',
        'defect_notes',
        'description',
        'price',
        'image',
        'status',
        'curation_note',
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function gradeBadgeClass(): string
    {
        return match ($this->condition_grade) {
            'A' => 'badge-soft-success',
            'B' => 'badge-soft-info',
            'C' => 'badge-soft-warning',
            default => 'badge-soft-neutral',
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending' => 'badge-soft-warning',
            'approved' => 'badge-soft-success',
            'rejected' => 'badge-soft-danger',
            'reserved' => 'badge-soft-info',
            'sold' => 'badge-soft-neutral',
            default => 'badge-soft-neutral',
        };
    }

    public function formattedPrice(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function metaLine(): string
    {
        $parts = array_filter([
            $this->brand ?: null,
            $this->size ?: null,
        ]);

        return ! empty($parts)
            ? implode(' · ', $parts)
            : ($this->category?->localized_name ?? 'Preloved');
    }

    public function imageUrl(): string
    {
        if ($this->image) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }

            return asset('storage/' . $this->image);
        }

        $firstGallery = $this->relationLoaded('images')
            ? $this->images->first()
            : $this->images()->first();

        if ($firstGallery) {
            return $firstGallery->url();
        }

        return asset('images/default-product.svg');
    }

    /**
     * @return list<string>
     */
    public function allImageUrls(): array
    {
        $urls = [];

        if ($this->image) {
            $urls[] = (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://'))
                ? $this->image
                : asset('storage/' . $this->image);
        }

        $gallery = $this->relationLoaded('images')
            ? $this->images
            : $this->images()->get();

        foreach ($gallery as $img) {
            $url = $img->url();
            if (! in_array($url, $urls, true)) {
                $urls[] = $url;
            }
        }

        if (empty($urls)) {
            $urls[] = asset('images/default-product.svg');
        }

        return $urls;
    }
}
