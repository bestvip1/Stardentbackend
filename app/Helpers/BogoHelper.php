<?php

use App\Services\BogoOfferService;
use App\Models\Product;

if (!function_exists('getBogoOfferForProduct')) {
    /**
     * Get active BOGO offer for a product
     */
    function getBogoOfferForProduct($product)
    {
        $bogoService = app(BogoOfferService::class);
        return $bogoService->getActiveOfferForProduct($product);
    }
}

if (!function_exists('getBogoBadgeInfo')) {
    /**
     * Get BOGO badge info for product display
     */
    function getBogoBadgeInfo($product): ?array
    {
        $bogoService = app(BogoOfferService::class);
        return $bogoService->getProductBadgeInfo($product);
    }
}

if (!function_exists('calculateBogoDiscount')) {
    /**
     * Calculate BOGO discount for cart item
     */
    function calculateBogoDiscount($cartItem, $customerId = null): array
    {
        $bogoService = app(BogoOfferService::class);
        return $bogoService->calculateCartItemDiscount($cartItem, $customerId);
    }
}

if (!function_exists('calculateBogoCartTotal')) {
    /**
     * Calculate total BOGO discount for cart
     */
    function calculateBogoCartTotal($cartItems, $customerId = null): array
    {
        $bogoService = app(BogoOfferService::class);
        return $bogoService->calculateCartTotalDiscount($cartItems, $customerId);
    }
}

if (!function_exists('hasActiveBogoOffer')) {
    /**
     * Check if product has active BOGO offer
     */
    function hasActiveBogoOffer($product): bool
    {
        $bogoService = app(BogoOfferService::class);
        return $bogoService->getActiveOfferForProduct($product) !== null;
    }
}

if (!function_exists('getBogoShortBadge')) {
    /**
     * Get short BOGO badge text (e.g., B1G1)
     */
    function getBogoShortBadge($product): ?string
    {
        $badgeInfo = getBogoBadgeInfo($product);
        return $badgeInfo ? $badgeInfo['short_badge'] : null;
    }
}

if (!function_exists('recordBogoUsage')) {
    /**
     * Record BOGO offer usage after order
     */
    function recordBogoUsage($offerId, $customerId, $orderId): void
    {
        $bogoService = app(BogoOfferService::class);
        $bogoService->recordUsage($offerId, $customerId, $orderId);
    }
}
