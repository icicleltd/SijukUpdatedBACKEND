<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'restaurant_id',
        'order_id',
        'payment_method',
        'amount',
        'transaction_id',
        'status',
        'paid_at',
        'created_by'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::created(function ($payment) {
            if ($payment->status === 'completed') {
                $order = $payment->order;
                $totalPaid = $order->payments()->where('status', 'completed')->sum('amount');

                if ($totalPaid >= $order->total_amount) {
                    $order->update(['payment_status' => 'paid']);
                } elseif ($totalPaid > 0) {
                    $order->update(['payment_status' => 'partial']);
                }
            }
        });
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }
}
