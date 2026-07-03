<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'total_amount',
        'status',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    // Status yang valid, dipakai juga di Filament nanti
    public const STATUSES = [
        'pending'   => 'Pending',
        'paid'      => 'Paid',
        'shipped'   => 'Shipped',
        'cancelled' => 'Cancelled',
    ];

    protected static function booted(): void
    {
        // Restock otomatis kapan pun status order berubah MENJADI cancelled,
        // dari mana pun perubahan itu dilakukan (Filament, controller, tinker, dll)
        static::updating(function (Order $order) {
            if (
                $order->isDirty('status')
                && $order->status === 'cancelled'
                && $order->getOriginal('status') !== 'cancelled'
            ) {
                $order->load('items.productVariant');

                foreach ($order->items as $item) {
                    if ($item->productVariant) {
                        $item->productVariant->increment('stock', $item->quantity);
                    }
                }
            }
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}