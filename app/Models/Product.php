<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'price',
        'image',
        'gallery',
        'description',
        'category_id',
        'is_archived',
    ];

    protected $casts = [
        'gallery' => 'array',
        'is_archived' => 'boolean',
    ];

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    // Semua OrderItem yang mengandung produk ini (lewat variant), dipakai untuk cek "sudah pernah beli"
    public function orderItems(): HasManyThrough
    {
        return $this->hasManyThrough(OrderItem::class, ProductVariant::class);
    }

    // Total stok gabungan semua ukuran, berguna untuk tampilan cepat
    public function getTotalStockAttribute(): int
    {
        return $this->variants->sum('stock');
    }

    // Rata-rata rating, dibulatkan 1 angka desimal
    public function getAverageRatingAttribute(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    // Jumlah total review
    public function getReviewsCountAttribute(): int
    {
        return $this->reviews()->count();
    }

    // Cek apakah user tertentu pernah membeli produk ini (order tidak dibatalkan)
    public function hasBeenPurchasedBy(?int $userId): bool
    {
        if (! $userId) {
            return false;
        }

        return $this->orderItems()
            ->whereHas('order', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                      ->where('status', '!=', 'cancelled');
            })
            ->exists();
    }

    // Cek apakah user tertentu sudah menyimpan produk ini ke wishlist
    public function isWishlistedBy(?int $userId): bool
    {
        if (! $userId) {
            return false;
        }

        return $this->wishlists()->where('user_id', $userId)->exists();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}