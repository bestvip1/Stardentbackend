@php
    use App\Services\BogoOfferService;
    $bogoService = app(BogoOfferService::class);
    $bogoBadge = $bogoService->getProductBadgeInfo($product ?? null);
@endphp

@if($bogoBadge)
    <div class="bogo-badge position-absolute" style="top: 10px; {{ app()->getLocale() == 'ar' ? 'left: 10px;' : 'right: 10px;' }} z-index: 2;">
        <span class="badge badge-success text-white px-2 py-1" 
              style="font-size: 10px; background: linear-gradient(135deg, #28a745, #20c997); border-radius: 5px;">
            <i class="fas fa-gift me-1"></i>
            {{ $bogoBadge['short_badge'] }}
        </span>
    </div>
    
    {{-- Tooltip/Hover Info --}}
    <style>
        .bogo-badge .badge {
            cursor: pointer;
            transition: transform 0.2s;
        }
        .bogo-badge .badge:hover {
            transform: scale(1.1);
        }
        .bogo-tooltip {
            display: none;
            position: absolute;
            top: 35px;
            {{ app()->getLocale() == 'ar' ? 'left: 0;' : 'right: 0;' }}
            background: #fff;
            border: 1px solid #28a745;
            border-radius: 5px;
            padding: 8px 12px;
            min-width: 180px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
            z-index: 100;
        }
        .bogo-badge:hover .bogo-tooltip {
            display: block;
        }
    </style>
    <div class="bogo-tooltip">
        <div class="text-success fw-bold mb-1">{{ $bogoBadge['title'] }}</div>
        <div class="small">{{ $bogoBadge['badge_text'] }}</div>
        @if($bogoBadge['end_date'])
            <div class="small text-muted mt-1">
                <i class="fas fa-clock"></i> 
                {{ translate('ends') }}: {{ $bogoBadge['end_date']->format('d M Y') }}
            </div>
        @endif
    </div>
@endif
