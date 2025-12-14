<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BogoOfferTag extends Model
{
    protected $fillable = [
        'bogo_offer_id',
        'tag_id',
    ];

    protected $casts = [
        'bogo_offer_id' => 'integer',
        'tag_id' => 'integer',
    ];

    /**
     * Get the BOGO offer
     */
    public function bogoOffer(): BelongsTo
    {
        return $this->belongsTo(BogoOffer::class);
    }

    /**
     * Get the tag
     */
    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class);
    }
}
