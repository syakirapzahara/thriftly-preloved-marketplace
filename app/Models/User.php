<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'bio',
        'avatar',
        'banner',
    ];

    protected ?int $cachedUnreadCount = null;

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMember(): bool
    {
        return $this->role === 'member';
    }

    public function whatsappUrl(?string $message = null): ?string
    {
        if (! $this->phone) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $this->phone);
        if (! $digits) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        $url = 'https://wa.me/' . $digits;
        if ($message) {
            $url .= '?text=' . rawurlencode($message);
        }

        return $url;
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'seller_id');
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class, 'buyer_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Order::class, 'seller_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'buyer_id');
    }

    public function unreadMessagesCount(): int
    {
        if ($this->cachedUnreadCount !== null) {
            return $this->cachedUnreadCount;
        }

        return $this->cachedUnreadCount = ChatMessage::where('receiver_id', $this->id)
            ->whereNull('read_at')
            ->count();
    }

    public function forgetUnreadMessagesCache(): void
    {
        $this->cachedUnreadCount = null;
    }

    public function avatarUrl(): string
    {
        if (! $this->avatar) {
            return asset('images/default-avatar.svg');
        }

        if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
            return $this->avatar;
        }

        return asset('storage/' . $this->avatar);
    }

    public function bannerUrl(): string
    {
        if (! $this->banner) {
            return asset('images/default-banner.svg');
        }

        if (str_starts_with($this->banner, 'http://') || str_starts_with($this->banner, 'https://')) {
            return $this->banner;
        }

        return asset('storage/' . $this->banner);
    }
}
