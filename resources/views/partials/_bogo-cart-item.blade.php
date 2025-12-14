@php
    use App\Services\BogoOfferService;
    $bogoService = app(BogoOfferService::class);
    $bogoResult = $bogoService->calculateCartItemDiscount($cartItem ?? null, auth('customer')->id());
@endphp

@if($bogoResult['has_offer'])
    <div class="bogo-cart-info mt-2 p-2 rounded" style="background: linear-gradient(135deg, #d4edda, #c3e6cb); border: 1px solid #28a745;">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <i class="fas fa-gift text-success me-2"></i>
                <span class="fw-bold text-success small">{{ translate('BOGO_Offer') }}</span>
            </div>
            @if($bogoResult['discount'] > 0)
                <span class="badge bg-success text-white">
                    -{{ webCurrencyConverter(amount: $bogoResult['discount']) }}
                </span>
            @endif
        </div>
        
        @if($bogoResult['free_items'] > 0)
            <div class="small text-success mt-1">
                <i class="fas fa-check-circle"></i>
                {{ sprintf(translate('you_get_%d_items_free_or_discounted'), $bogoResult['free_items']) }}
            </div>
        @elseif(isset($bogoResult['items_needed']) && $bogoResult['items_needed'] > 0)
            <div class="small text-muted mt-1">
                <i class="fas fa-info-circle"></i>
                {{ sprintf(translate('add_%d_more_to_get_the_offer'), $bogoResult['items_needed']) }}
            </div>
        @endif
        
        @if($bogoResult['offer'])
            <div class="small text-muted mt-1">
                {{ translate('buy') }} {{ $bogoResult['offer']->buy_quantity }} 
                {{ translate('get') }} {{ $bogoResult['offer']->get_quantity }} 
                @if($bogoResult['offer']->discount_type == 'free')
                    {{ translate('free') }}
                @else
                    {{ $bogoResult['offer']->discount_value }}{{ $bogoResult['offer']->discount_type == 'percentage' ? '%' : '' }} {{ translate('off') }}
                @endif
            </div>
        @endif
    </div>
@endif
