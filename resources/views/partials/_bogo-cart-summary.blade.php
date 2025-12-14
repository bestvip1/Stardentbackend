@php
    use App\Services\BogoOfferService;
    $bogoService = app(BogoOfferService::class);
    $bogoSummary = $bogoService->calculateCartTotalDiscount($cartItems ?? collect(), auth('customer')->id());
@endphp

@if($bogoSummary['total_discount'] > 0)
    <div class="bogo-summary-box p-3 mb-3 rounded" style="background: linear-gradient(135deg, #d4edda, #c3e6cb); border: 1px solid #28a745;">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <div class="d-flex align-items-center">
                <i class="fas fa-gift text-success me-2 fa-lg"></i>
                <span class="fw-bold text-success">{{ translate('BOGO_Discount') }}</span>
            </div>
            <span class="badge bg-success text-white px-3 py-2" style="font-size: 14px;">
                -{{ webCurrencyConverter(amount: $bogoSummary['total_discount']) }}
            </span>
        </div>
        
        @if(count($bogoSummary['applied_offers']) > 0)
            <div class="small text-muted border-top pt-2">
                <strong>{{ translate('applied_offers') }}:</strong>
                <ul class="mb-0 ps-3 mt-1">
                    @foreach($bogoSummary['applied_offers'] as $appliedOffer)
                        <li>
                            {{ $appliedOffer->title }}
                            <span class="text-success">(B{{ $appliedOffer->buy_quantity }}G{{ $appliedOffer->get_quantity }})</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@elseif(count($bogoSummary['applied_offers'] ?? []) > 0)
    {{-- Show available offers even if no discount yet --}}
    <div class="bogo-available-offers p-3 mb-3 rounded" style="background: #fff3cd; border: 1px solid #ffc107;">
        <div class="d-flex align-items-center mb-2">
            <i class="fas fa-percentage text-warning me-2"></i>
            <span class="fw-bold text-warning">{{ translate('BOGO_Offers_Available') }}</span>
        </div>
        <div class="small text-muted">
            {{ translate('add_more_items_to_qualify_for_buy_one_get_one_offers') }}
        </div>
    </div>
@endif
