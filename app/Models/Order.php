<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'promotion_id',
        'subtotal',
        'discount_amount',
        'total_amount',
        'order_status',
        'notes',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    /**
     * @param array{q?: string|null, date_from?: string|null, date_to?: string|null, order_status?: string|null, payment_status?: string|null, payment_method?: string|null} $filters
     */
    public function scopeFilterForAdminReport(Builder $query, array $filters): Builder
    {
        $search = trim((string) ($filters['q'] ?? ''));

        if ($search !== '') {
            $query->where('order_number', 'like', "%{$search}%");
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        if (! empty($filters['order_status'])) {
            $query->where('order_status', $filters['order_status']);
        }

        $paymentMethod = $filters['payment_method'] ?? null;
        $paymentStatus = $filters['payment_status'] ?? null;

        if ($paymentMethod || $paymentStatus) {
            $query->whereHas('payments', function (Builder $payments) use ($paymentMethod, $paymentStatus): void {
                if ($paymentMethod) {
                    $payments->where('payment_method', $paymentMethod);
                }

                if ($paymentStatus) {
                    $payments->where('payment_status', $paymentStatus);
                }
            });
        }

        return $query;
    }
}
