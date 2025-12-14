<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BogoOfferCategory extends Model
{
    protected $fillable = [
        'bogo_offer_id',
        'category_id',
        'category_type',
    ];

    protected $casts = [
        'bogo_offer_id' => 'integer',
        'category_id' => 'integer',
    ];

    /**
     * Get the BOGO offer
     */
    public function bogoOffer(): BelongsTo
    {
        return $this->belongsTo(BogoOffer::class);
    }

    /**
     * Get the category
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
