<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class InventoryTransaction extends Model
{
    protected $fillable = [
        'restaurant_id',
        'inventory_item_id',
        'transaction_type',
        'quantity',
        'unit_price',
        'total_amount',
        'reference_type',
        'reference_id',
        'notes',
        'created_by'
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($transaction) {
            $item = $transaction->inventoryItem;

            if ($transaction->transaction_type === 'in') {
                $item->increment('current_stock', $transaction->quantity);
            } elseif ($transaction->transaction_type === 'out') {
                $item->decrement('current_stock', $transaction->quantity);
            } elseif ($transaction->transaction_type === 'adjustment') {
                $item->update(['current_stock' => $transaction->quantity]);
            }
        });
    }
}
