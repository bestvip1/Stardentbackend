<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BogoOfferProduct extends Model
{
    protected $fillable = [
        'bogo_offer_id',
        'product_id',
    ];

    protected $casts = [
        'bogo_offer_id' => 'integer',
        'product_id' => 'integer',
    ];

    /**
     * Get the BOGO offer
     */
    public function bogoOffer(): BelongsTo
    {
        return $this->belongsTo(BogoOffer::class);
    }

    /**
     * Get the product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
