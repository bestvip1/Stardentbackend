<?php

namespace App\Models;

use App\Traits\StorageTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $title
 * @property string $title_ar
 * @property string $description
 * @property string $description_ar
 * @property string $banner_image
 * @property int $buy_quantity
 * @property int $get_quantity
 * @property string $discount_type
 * @property float $discount_value
 * @property string $start_date
 * @property string $end_date
 * @property bool $status
 * @property string $apply_type
 * @property int $min_purchase_amount
 * @property int $max_discount_amount
 * @property int $usage_limit
 * @property int $usage_count
 */
class BogoOffer extends Model
{
    use StorageTrait;

    protected $fillable = [
        'title',
        'title_ar',
        'description',
        'description_ar',
        'banner_image',
        'banner_image_storage_type',
        'buy_quantity',
        'get_quantity',
        'discount_type',
        'discount_value',
        'start_date',
        'end_date',
        'status',
        'apply_type',
        'min_purchase_amount',
        'max_discount_amount',
        'usage_limit',
        'usage_count',
        'customer_limit_per_offer',
        'customer_usage_limit',
    ];

    protected $casts = [
        'buy_quantity' => 'integer',
        'get_quantity' => 'integer',
        'discount_value' => 'float',
        'status' => 'boolean',
        'usage_limit' => 'integer',
        'usage_count' => 'integer',
        'min_purchase_amount' => 'integer',
        'max_discount_amount' => 'integer',
        'customer_limit_per_offer' => 'boolean',
        'customer_usage_limit' => 'integer',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    protected $appends = ['banner_image_full_url'];

    /**
     * Get the banner image full URL
     */
    public function getBannerImageFullUrlAttribute(): array
    {
        $value = $this->banner_image;
        return $this->storageLink('bogo-offer', $value, $this->banner_image_storage_type ?? 'public');
    }

    /**
     * Get all categories associated with this offer
     */
    public function categories(): HasMany
    {
        return $this->hasMany(BogoOfferCategory::class);
    }

    /**
     * Get main categories
     */
    public function mainCategories(): HasMany
    {
        return $this->hasMany(BogoOfferCategory::class)->where('category_type', 'main');
    }

    /**
     * Get sub categories
     */
    public function subCategories(): HasMany
    {
        return $this->hasMany(BogoOfferCategory::class)->where('category_type', 'sub');
    }

    /**
     * Get sub-sub categories
     */
    public function subSubCategories(): HasMany
    {
        return $this->hasMany(BogoOfferCategory::class)->where('category_type', 'sub_sub');
    }

    /**
     * Get products associated with this offer
     */
    public function products(): HasMany
    {
        return $this->hasMany(BogoOfferProduct::class);
    }

    /**
     * Get tags associated with this offer
     */
    public function tags(): HasMany
    {
        return $this->hasMany(BogoOfferTag::class);
    }

    /**
     * Get usage records
     */
    public function usages(): HasMany
    {
        return $this->hasMany(BogoOfferUsage::class);
    }

    /**
     * Scope to get active offers
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now());
    }

    /**
     * Scope to get running offers
     */
    public function scopeRunning($query)
    {
        return $query->where('start_date', '<=', now())
            ->where('end_date', '>=', now());
    }

    /**
     * Check if offer is valid
     */
    public function isValid(): bool
    {
        if (!$this->status) {
            return false;
        }

        $now = now();
        if ($now < $this->start_date || $now > $this->end_date) {
            return false;
        }

        if ($this->usage_limit && $this->usage_count >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    /**
     * Check if product is eligible for this offer
     */
    public function isProductEligible($product): bool
    {
        if (!$this->isValid()) {
            return false;
        }

        switch ($this->apply_type) {
            case 'all':
                return true;

            case 'category':
                $categoryIds = $this->mainCategories()->pluck('category_id')->toArray();
                return in_array($product->category_id, $categoryIds);

            case 'sub_category':
                $subCategoryIds = $this->subCategories()->pluck('category_id')->toArray();
                return in_array($product->sub_category_id, $subCategoryIds);

            case 'sub_sub_category':
                $subSubCategoryIds = $this->subSubCategories()->pluck('category_id')->toArray();
                return in_array($product->sub_sub_category_id, $subSubCategoryIds);

            case 'product':
                $productIds = $this->products()->pluck('product_id')->toArray();
                return in_array($product->id, $productIds);

            case 'tag':
                $tagIds = $this->tags()->pluck('tag_id')->toArray();
                $productTagIds = $product->tags->pluck('id')->toArray();
                return count(array_intersect($tagIds, $productTagIds)) > 0;

            default:
                return false;
        }
    }

    /**
     * Calculate discount for a product
     */
    public function calculateDiscount($productPrice, $quantity): float
    {
        $eligibleSets = floor($quantity / ($this->buy_quantity + $this->get_quantity));
        
        if ($eligibleSets < 1) {
            return 0;
        }

        $freeItems = $eligibleSets * $this->get_quantity;

        switch ($this->discount_type) {
            case 'free':
                $discount = $freeItems * $productPrice;
                break;

            case 'percentage':
                $discount = ($freeItems * $productPrice * $this->discount_value) / 100;
                break;

            case 'fixed':
                $discount = $freeItems * $this->discount_value;
                break;

            default:
                $discount = 0;
        }

        // Apply max discount limit if set
        if ($this->max_discount_amount && $discount > $this->max_discount_amount) {
            $discount = $this->max_discount_amount;
        }

        return $discount;
    }
}
