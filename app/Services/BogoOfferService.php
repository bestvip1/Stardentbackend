<?php

namespace App\Services;

use App\Models\BogoOffer;
use App\Models\BogoOfferUsage;
use App\Models\Product;

class BogoOfferService
{
    /**
     * Get active BOGO offer for a product
     */
    public function getActiveOfferForProduct($product): ?BogoOffer
    {
        // First check product-specific offers
        $productOffer = BogoOffer::active()
            ->where('apply_type', 'product')
            ->whereHas('products', function ($q) use ($product) {
                $q->where('product_id', $product->id);
            })
            ->first();

        if ($productOffer) {
            return $productOffer;
        }

        // Check tag-based offers
        if ($product->tags && $product->tags->count() > 0) {
            $tagIds = $product->tags->pluck('id')->toArray();
            $tagOffer = BogoOffer::active()
                ->where('apply_type', 'tag')
                ->whereHas('tags', function ($q) use ($tagIds) {
                    $q->whereIn('tag_id', $tagIds);
                })
                ->first();

            if ($tagOffer) {
                return $tagOffer;
            }
        }

        // Check sub-sub category offers
        if ($product->sub_sub_category_id) {
            $subSubCategoryOffer = BogoOffer::active()
                ->where('apply_type', 'sub_sub_category')
                ->whereHas('categories', function ($q) use ($product) {
                    $q->where('category_id', $product->sub_sub_category_id)
                        ->where('category_type', 'sub_sub');
                })
                ->first();

            if ($subSubCategoryOffer) {
                return $subSubCategoryOffer;
            }
        }

        // Check sub category offers
        if ($product->sub_category_id) {
            $subCategoryOffer = BogoOffer::active()
                ->where('apply_type', 'sub_category')
                ->whereHas('categories', function ($q) use ($product) {
                    $q->where('category_id', $product->sub_category_id)
                        ->where('category_type', 'sub');
                })
                ->first();

            if ($subCategoryOffer) {
                return $subCategoryOffer;
            }
        }

        // Check main category offers
        if ($product->category_id) {
            $categoryOffer = BogoOffer::active()
                ->where('apply_type', 'category')
                ->whereHas('categories', function ($q) use ($product) {
                    $q->where('category_id', $product->category_id)
                        ->where('category_type', 'main');
                })
                ->first();

            if ($categoryOffer) {
                return $categoryOffer;
            }
        }

        // Check all products offer
        $allOffer = BogoOffer::active()
            ->where('apply_type', 'all')
            ->first();

        return $allOffer;
    }

    /**
     * Calculate BOGO discount for cart item
     */
    public function calculateCartItemDiscount($cartItem, $customerId = null): array
    {
        $product = Product::with('tags')->find($cartItem['product_id'] ?? $cartItem->product_id);
        
        if (!$product) {
            return [
                'has_offer' => false,
                'discount' => 0,
                'offer' => null,
                'free_items' => 0
            ];
        }

        $offer = $this->getActiveOfferForProduct($product);

        if (!$offer) {
            return [
                'has_offer' => false,
                'discount' => 0,
                'offer' => null,
                'free_items' => 0
            ];
        }

        // Check customer usage limit
        if ($customerId && $offer->customer_limit_per_offer) {
            $usageCount = BogoOfferUsage::where('bogo_offer_id', $offer->id)
                ->where('customer_id', $customerId)
                ->sum('usage_count');

            if ($usageCount >= $offer->customer_usage_limit) {
                return [
                    'has_offer' => false,
                    'discount' => 0,
                    'offer' => null,
                    'free_items' => 0
                ];
            }
        }

        $quantity = $cartItem['quantity'] ?? $cartItem->quantity;
        $price = $cartItem['price'] ?? $cartItem->price;
        
        // Calculate how many complete sets (buy X get Y)
        $setSize = $offer->buy_quantity + $offer->get_quantity;
        $completeSets = floor($quantity / $setSize);
        
        if ($completeSets < 1) {
            return [
                'has_offer' => true,
                'discount' => 0,
                'offer' => $offer,
                'free_items' => 0,
                'message' => sprintf(
                    translate('buy_%d_get_%d_%s'),
                    $offer->buy_quantity,
                    $offer->get_quantity,
                    $offer->discount_type == 'free' ? translate('free') : $offer->discount_value . '%'
                ),
                'items_needed' => $setSize - $quantity
            ];
        }

        $freeItems = $completeSets * $offer->get_quantity;
        $discount = $offer->calculateDiscount($price, $quantity);

        return [
            'has_offer' => true,
            'discount' => $discount,
            'offer' => $offer,
            'free_items' => $freeItems,
            'message' => sprintf(
                translate('bogo_applied_you_get_%d_free'),
                $freeItems
            )
        ];
    }

    /**
     * Calculate total BOGO discount for entire cart
     */
    public function calculateCartTotalDiscount($cartItems, $customerId = null): array
    {
        $totalDiscount = 0;
        $appliedOffers = [];
        $itemDiscounts = [];

        foreach ($cartItems as $item) {
            $result = $this->calculateCartItemDiscount($item, $customerId);
            
            if ($result['has_offer'] && $result['discount'] > 0) {
                $totalDiscount += $result['discount'];
                $itemDiscounts[$item['product_id'] ?? $item->product_id] = $result;
                
                if ($result['offer'] && !isset($appliedOffers[$result['offer']->id])) {
                    $appliedOffers[$result['offer']->id] = $result['offer'];
                }
            }
        }

        return [
            'total_discount' => $totalDiscount,
            'applied_offers' => array_values($appliedOffers),
            'item_discounts' => $itemDiscounts
        ];
    }

    /**
     * Record offer usage after order completion
     */
    public function recordUsage($offerId, $customerId, $orderId): void
    {
        $offer = BogoOffer::find($offerId);
        
        if (!$offer) {
            return;
        }

        // Record customer usage
        BogoOfferUsage::create([
            'bogo_offer_id' => $offerId,
            'customer_id' => $customerId,
            'order_id' => $orderId,
            'usage_count' => 1
        ]);

        // Increment total usage count
        $offer->increment('usage_count');
    }

    /**
     * Get BOGO badge info for product display
     */
    public function getProductBadgeInfo($product): ?array
    {
        $offer = $this->getActiveOfferForProduct($product);

        if (!$offer) {
            return null;
        }

        $discountText = match ($offer->discount_type) {
            'free' => translate('free'),
            'percentage' => $offer->discount_value . '% ' . translate('off'),
            'fixed' => currencyConverter($offer->discount_value) . ' ' . translate('off'),
        };

        return [
            'offer_id' => $offer->id,
            'title' => $offer->title,
            'badge_text' => sprintf(
                translate('buy_%d_get_%d_%s'),
                $offer->buy_quantity,
                $offer->get_quantity,
                $discountText
            ),
            'short_badge' => 'B' . $offer->buy_quantity . 'G' . $offer->get_quantity,
            'discount_type' => $offer->discount_type,
            'discount_value' => $offer->discount_value,
            'buy_quantity' => $offer->buy_quantity,
            'get_quantity' => $offer->get_quantity,
            'end_date' => $offer->end_date
        ];
    }

    /**
     * Get all active BOGO offers
     */
    public function getAllActiveOffers()
    {
        return BogoOffer::active()
            ->with(['products.product', 'categories.category', 'tags.tag'])
            ->get();
    }
}
