<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestaurantApplication extends Model
{
    protected $fillable = [
        'restaurant_name',
        'restaurant_email',
        'restaurant_phone',
        'restaurant_address',
        'restaurant_city',
        'restaurant_state',
        'restaurant_country',
        'restaurant_postal_code',
        'restaurant_description',
        'owner_name',
        'owner_email',
        'owner_phone',
        'business_license',
        'additional_info',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}
