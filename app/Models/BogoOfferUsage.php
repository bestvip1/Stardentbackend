<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BogoOfferUsage extends Model
{
    protected $fillable = [
        'bogo_offer_id',
        'customer_id',
        'order_id',
        'usage_count',
    ];

    protected $casts = [
        'bogo_offer_id' => 'integer',
        'customer_id' => 'integer',
        'order_id' => 'integer',
        'usage_count' => 'integer',
    ];

    /**
     * Get the BOGO offer
     */
    public function bogoOffer(): BelongsTo
    {
        return $this->belongsTo(BogoOffer::class);
    }

    /**
     * Get the customer
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Get the order
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
