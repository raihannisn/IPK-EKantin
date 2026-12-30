<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Promotion extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'discount_type',
        'discount_value',
        'min_order_amount',
        'max_discount',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return[
            'discount_value' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'max_discount' => 'decimal:2',
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isCurrentlyActive(): bool
    {
        return (bool) $this->is_active
            && now()->between($this->start_date, $this->end_date);
    }

    public function calculateDiscount(float $subtotal): float
    {
        if (! $this->isCurrentlyActive() || $subtotal < (float) $this->min_order_amount) {
            return 0.0;
        }

        if ($this->discount_type === 'percentage') {
            $discount = round($subtotal * ((float) $this->discount_value / 100), 2);

            if ($this->max_discount !== null) {
                $discount = min($discount, (float) $this->max_discount);
            }
        } else {
            $discount = (float) $this->discount_value;
        }
        // biarga melibihi subtotal
        return round(min($discount, $subtotal), 2);
    }
}
