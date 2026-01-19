<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffAssignment extends Model
{
    protected $fillable = [
        'restaurant_id',
        'user_id',
        'role',
        'is_active',
        'hired_date',
        'hourly_rate',
        'commission_rate'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'hired_date' => 'date',
        'hourly_rate' => 'decimal:2',
        'commission_rate' => 'decimal:2',
    ];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeWaiters($query)
    {
        return $query->where('role', 'waiter');
    }

    public function scopeChefs($query)
    {
        return $query->where('role', 'chef');
    }
}
