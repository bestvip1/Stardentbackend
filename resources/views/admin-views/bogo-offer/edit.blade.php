@extends('layouts.admin.app')

@section('title', translate('Edit_BOGO_Offer'))

@push('css')
    <link href="{{ asset('/public/assets/back-end/css/select2.min.css') }}" rel="stylesheet">
    <style>
        .apply-type-section {
            display: none;
        }
        .apply-type-section.active {
            display: block;
        }
        .product-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border: 1px solid #e5e5e5;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .product-item img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 10px;
        }
        .product-item .remove-product {
            margin-left: auto;
            cursor: pointer;
            color: #dc3545;
        }
        .selected-products {
            max-height: 300px;
            overflow-y: auto;
        }
    </style>
@endpush

@section('content')
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h2 class="h1 mb-1 text-capitalize d-flex align-items-center gap-2">
                    <img width="20" src="{{ asset('/public/assets/back-end/img/icons/coupon.png') }}" alt="">
                    {{ translate('edit_BOGO_Offer') }}
                </h2>
                <span>{{ translate('edit_buy_one_get_one_offer') }}</span>
            </div>
            <div>
                <a href="{{ route('admin.bogo-offer.index') }}" class="btn btn-outline-primary">
                    <i class="fi fi-rr-arrow-left me-1"></i>
                    {{ translate('back_to_list') }}
                </a>
            </div>
        </div>

        <form action="{{ route('admin.bogo-offer.update', $offer->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <!-- Basic Info Card -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">{{ translate('basic_information') }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="title-color" for="title">
                                            {{ translate('title') }} ({{ translate('English') }})
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="title" id="title" class="form-control"
                                               placeholder="{{ translate('enter_offer_title') }}" required
                                               value="{{ old('title', $offer->title) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="title-color" for="title_ar">
                                            {{ translate('title') }} ({{ translate('Arabic') }})
                                        </label>
                                        <input type="text" name="title_ar" id="title_ar" class="form-control"
                                               placeholder="{{ translate('enter_offer_title_arabic') }}"
                                               value="{{ old('title_ar', $offer->title_ar) }}" dir="rtl">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="title-color" for="description">
                                            {{ translate('description') }} ({{ translate('English') }})
                                        </label>
                                        <textarea name="description" id="description" class="form-control" rows="3"
                                                  placeholder="{{ translate('enter_description') }}">{{ old('description', $offer->description) }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="title-color" for="description_ar">
                                            {{ translate('description') }} ({{ translate('Arabic') }})
                                        </label>
                                        <textarea name="description_ar" id="description_ar" class="form-control" rows="3"
                                                  placeholder="{{ translate('enter_description_arabic') }}" dir="rtl">{{ old('description_ar', $offer->description_ar) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Offer Configuration Card -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">{{ translate('offer_configuration') }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="title-color" for="buy_quantity">
                                            {{ translate('buy_quantity') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" name="buy_quantity" id="buy_quantity" class="form-control"
                                               min="1" value="{{ old('buy_quantity', $offer->buy_quantity) }}" required>
                                        <small class="text-muted">{{ translate('customer_must_buy_this_quantity') }}</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="title-color" for="get_quantity">
                                            {{ translate('get_quantity') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" name="get_quantity" id="get_quantity" class="form-control"
                                               min="1" value="{{ old('get_quantity', $offer->get_quantity) }}" required>
                                        <small class="text-muted">{{ translate('customer_will_get_this_quantity_with_discount') }}</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="title-color" for="discount_type">
                                            {{ translate('discount_type') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="discount_type" id="discount_type" class="form-control" required>
                                            <option value="free" {{ $offer->discount_type == 'free' ? 'selected' : '' }}>
                                                {{ translate('free') }} (100%)
                                            </option>
                                            <option value="percentage" {{ $offer->discount_type == 'percentage' ? 'selected' : '' }}>
                                                {{ translate('percentage') }}
                                            </option>
                                            <option value="fixed" {{ $offer->discount_type == 'fixed' ? 'selected' : '' }}>
                                                {{ translate('fixed_amount') }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6" id="discount-value-container" style="{{ $offer->discount_type == 'free' ? 'display: none;' : '' }}">
                                    <div class="form-group">
                                        <label class="title-color" for="discount_value">
                                            {{ translate('discount_value') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" name="discount_value" id="discount_value" class="form-control"
                                               min="0" step="0.01" value="{{ old('discount_value', $offer->discount_value) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="title-color" for="start_date">
                                            {{ translate('start_date') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="datetime-local" name="start_date" id="start_date" class="form-control"
                                               value="{{ old('start_date', $offer->start_date->format('Y-m-d\TH:i')) }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="title-color" for="end_date">
                                            {{ translate('end_date') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="datetime-local" name="end_date" id="end_date" class="form-control"
                                               value="{{ old('end_date', $offer->end_date->format('Y-m-d\TH:i')) }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Apply To Card -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">{{ translate('apply_offer_to') }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="title-color" for="apply_type">
                                            {{ translate('apply_type') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="apply_type" id="apply_type" class="form-control" required>
                                            <option value="all" {{ $offer->apply_type == 'all' ? 'selected' : '' }}>{{ translate('all_products') }}</option>
                                            <option value="category" {{ $offer->apply_type == 'category' ? 'selected' : '' }}>{{ translate('main_category') }}</option>
                                            <option value="sub_category" {{ $offer->apply_type == 'sub_category' ? 'selected' : '' }}>{{ translate('sub_category') }}</option>
                                            <option value="sub_sub_category" {{ $offer->apply_type == 'sub_sub_category' ? 'selected' : '' }}>{{ translate('sub_sub_category') }}</option>
                                            <option value="product" {{ $offer->apply_type == 'product' ? 'selected' : '' }}>{{ translate('specific_products') }}</option>
                                            <option value="tag" {{ $offer->apply_type == 'tag' ? 'selected' : '' }}>{{ translate('tags') }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Category Selection -->
                            <div id="category-section" class="apply-type-section {{ $offer->apply_type == 'category' ? 'active' : '' }}">
                                <div class="form-group">
                                    <label class="title-color">{{ translate('select_categories') }}</label>
                                    <select name="category_ids[]" id="category-select" class="form-control select2" multiple>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" 
                                                {{ $offer->categories->where('category_type', 'main')->pluck('category_id')->contains($category->id) ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Sub Category Selection -->
                            <div id="sub-category-section" class="apply-type-section {{ $offer->apply_type == 'sub_category' ? 'active' : '' }}">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="title-color">{{ translate('select_main_category') }}</label>
                                            <select id="main-category-for-sub" class="form-control select2">
                                                <option value="">{{ translate('select_category') }}</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="title-color">{{ translate('select_sub_categories') }}</label>
                                            <select name="category_ids[]" id="sub-category-select" class="form-control select2" multiple>
                                                @if($offer->apply_type == 'sub_category')
                                                    @foreach($subCategories as $subCat)
                                                        <option value="{{ $subCat->id }}"
                                                            {{ $offer->categories->where('category_type', 'sub')->pluck('category_id')->contains($subCat->id) ? 'selected' : '' }}>
                                                            {{ $subCat->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Sub Sub Category Selection -->
                            <div id="sub-sub-category-section" class="apply-type-section {{ $offer->apply_type == 'sub_sub_category' ? 'active' : '' }}">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="title-color">{{ translate('select_main_category') }}</label>
                                            <select id="main-category-for-sub-sub" class="form-control select2">
                                                <option value="">{{ translate('select_category') }}</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="title-color">{{ translate('select_sub_category') }}</label>
                                            <select id="sub-category-for-sub-sub" class="form-control select2">
                                                <option value="">{{ translate('select_sub_category') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="title-color">{{ translate('select_sub_sub_categories') }}</label>
                                            <select name="category_ids[]" id="sub-sub-category-select" class="form-control select2" multiple>
                                                @if($offer->apply_type == 'sub_sub_category')
                                                    @foreach($subSubCategories as $subSubCat)
                                                        <option value="{{ $subSubCat->id }}"
                                                            {{ $offer->categories->where('category_type', 'sub_sub')->pluck('category_id')->contains($subSubCat->id) ? 'selected' : '' }}>
                                                            {{ $subSubCat->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Product Selection -->
                            <div id="product-section" class="apply-type-section {{ $offer->apply_type == 'product' ? 'active' : '' }}">
                                <div class="form-group">
                                    <label class="title-color">{{ translate('search_and_select_products') }}</label>
                                    <input type="text" id="product-search" class="form-control"
                                           placeholder="{{ translate('search_product_by_name_or_code') }}">
                                </div>
                                <div id="product-search-results" class="mt-3"></div>
                                <hr>
                                <h6>{{ translate('selected_products') }}</h6>
                                <div id="selected-products" class="selected-products">
                                    @foreach($offer->products as $offerProduct)
                                        @if($offerProduct->product)
                                            <div class="product-item" data-id="{{ $offerProduct->product_id }}">
                                                <input type="hidden" name="product_ids[]" value="{{ $offerProduct->product_id }}">
                                                <img src="{{ $offerProduct->product->thumbnail_full_url['path'] ?? asset('/public/assets/back-end/img/placeholder.png') }}" 
                                                     alt="{{ $offerProduct->product->name }}">
                                                <span>{{ $offerProduct->product->name }}</span>
                                                <span class="remove-product" data-id="{{ $offerProduct->product_id }}">
                                                    <i class="fi fi-rr-cross-small"></i>
                                                </span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>

                            <!-- Tag Selection -->
                            <div id="tag-section" class="apply-type-section {{ $offer->apply_type == 'tag' ? 'active' : '' }}">
                                <div class="form-group">
                                    <label class="title-color">{{ translate('select_tags') }}</label>
                                    <select name="tag_ids[]" id="tag-select" class="form-control select2" multiple>
                                        @foreach($tags as $tag)
                                            <option value="{{ $tag->id }}"
                                                {{ $offer->tags->pluck('tag_id')->contains($tag->id) ? 'selected' : '' }}>
                                                {{ $tag->tag }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-4">
                    <!-- Limits Card -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">{{ translate('limits_optional') }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label class="title-color" for="min_purchase_amount">
                                    {{ translate('minimum_purchase_amount') }}
                                </label>
                                <input type="number" name="min_purchase_amount" id="min_purchase_amount" 
                                       class="form-control" min="0" value="{{ old('min_purchase_amount', $offer->min_purchase_amount) }}">
                            </div>
                            <div class="form-group">
                                <label class="title-color" for="max_discount_amount">
                                    {{ translate('maximum_discount_amount') }}
                                </label>
                                <input type="number" name="max_discount_amount" id="max_discount_amount" 
                                       class="form-control" min="0" value="{{ old('max_discount_amount', $offer->max_discount_amount) }}">
                            </div>
                            <div class="form-group">
                                <label class="title-color" for="usage_limit">
                                    {{ translate('total_usage_limit') }}
                                </label>
                                <input type="number" name="usage_limit" id="usage_limit" 
                                       class="form-control" min="0" value="{{ old('usage_limit', $offer->usage_limit) }}">
                                <small class="text-muted">{{ translate('leave_empty_for_unlimited') }}</small>
                            </div>
                            <div class="form-group">
                                <label class="title-color">{{ translate('usage_count') }}: <strong>{{ $offer->usage_count }}</strong></label>
                            </div>
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" name="customer_limit_per_offer" id="customer_limit_per_offer" 
                                           class="form-check-input" value="1" {{ $offer->customer_limit_per_offer ? 'checked' : '' }}>
                                    <label class="form-check-label" for="customer_limit_per_offer">
                                        {{ translate('limit_per_customer') }}
                                    </label>
                                </div>
                            </div>
                            <div class="form-group" id="customer-limit-container" style="{{ $offer->customer_limit_per_offer ? '' : 'display: none;' }}">
                                <label class="title-color" for="customer_usage_limit">
                                    {{ translate('usage_limit_per_customer') }}
                                </label>
                                <input type="number" name="customer_usage_limit" id="customer_usage_limit" 
                                       class="form-control" min="1" value="{{ old('customer_usage_limit', $offer->customer_usage_limit ?? 1) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Banner Image Card -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">{{ translate('banner_image') }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <div class="custom-file">
                                    <input type="file" name="banner_image" id="banner_image" class="custom-file-input"
                                           accept="image/*" onchange="previewImage(this)">
                                    <label class="custom-file-label" for="banner_image">{{ translate('choose_file') }}</label>
                                </div>
                                <div class="mt-3 text-center">
                                    <img id="banner-preview" 
                                         src="{{ $offer->banner_image_full_url['path'] ?? asset('/public/assets/back-end/img/placeholder.png') }}"
                                         class="img-fluid max-h-200" alt="Preview">
                                </div>
                                <small class="text-muted">{{ translate('recommended_size') }}: 1920x500px</small>
                            </div>
                        </div>
                    </div>

                    <!-- Status Card -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">{{ translate('status') }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <div class="form-check form-switch">
                                    <input type="checkbox" name="status" id="status" class="form-check-input" 
                                           value="1" {{ $offer->status ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status">{{ translate('active') }}</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.bogo-offer.index') }}" class="btn btn-secondary">{{ translate('cancel') }}</a>
                        <button type="submit" class="btn btn-primary">{{ translate('update_offer') }}</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('script')
    <script src="{{ asset('/public/assets/back-end/js/select2.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            // Initialize Select2
            $('.select2').select2();

            // Discount type change
            $('#discount_type').on('change', function () {
                if ($(this).val() === 'free') {
                    $('#discount-value-container').hide();
                    $('#discount_value').val(100);
                } else {
                    $('#discount-value-container').show();
                }
            });

            // Apply type change
            $('#apply_type').on('change', function () {
                $('.apply-type-section').removeClass('active');
                
                switch ($(this).val()) {
                    case 'category':
                        $('#category-section').addClass('active');
                        break;
                    case 'sub_category':
                        $('#sub-category-section').addClass('active');
                        break;
                    case 'sub_sub_category':
                        $('#sub-sub-category-section').addClass('active');
                        break;
                    case 'product':
                        $('#product-section').addClass('active');
                        break;
                    case 'tag':
                        $('#tag-section').addClass('active');
                        break;
                }
            });

            // Customer limit toggle
            $('#customer_limit_per_offer').on('change', function () {
                if ($(this).is(':checked')) {
                    $('#customer-limit-container').show();
                } else {
                    $('#customer-limit-container').hide();
                }
            });

            // Load sub categories
            $('#main-category-for-sub').on('change', function () {
                loadSubCategories($(this).val(), '#sub-category-select');
            });

            // Load sub categories for sub-sub
            $('#main-category-for-sub-sub').on('change', function () {
                loadSubCategories($(this).val(), '#sub-category-for-sub-sub');
            });

            // Load sub-sub categories
            $('#sub-category-for-sub-sub').on('change', function () {
                loadSubCategories($(this).val(), '#sub-sub-category-select');
            });

            function loadSubCategories(parentId, targetSelector) {
                if (!parentId) {
                    $(targetSelector).html('').trigger('change');
                    return;
                }

                $.ajax({
                    url: "{{ route('admin.bogo-offer.get-sub-categories') }}",
                    type: 'GET',
                    data: { parent_id: parentId },
                    success: function (response) {
                        if (response.success) {
                            let options = '';
                            response.sub_categories.forEach(function (cat) {
                                options += `<option value="${cat.id}">${cat.name}</option>`;
                            });
                            $(targetSelector).html(options).trigger('change');
                        }
                    }
                });
            }

            // Product search
            let searchTimeout;
            let selectedProducts = [];
            
            // Initialize selected products from existing data
            $('#selected-products .product-item').each(function() {
                selectedProducts.push(parseInt($(this).data('id')));
            });

            $('#product-search').on('keyup', function () {
                clearTimeout(searchTimeout);
                let search = $(this).val();

                if (search.length < 2) {
                    $('#product-search-results').html('');
                    return;
                }

                searchTimeout = setTimeout(function () {
                    $.ajax({
                        url: "{{ route('admin.bogo-offer.search-products') }}",
                        type: 'GET',
                        data: { search: search },
                        success: function (response) {
                            if (response.success) {
                                let html = '<div class="list-group">';
                                response.products.forEach(function (product) {
                                    if (!selectedProducts.includes(product.id)) {
                                        html += `
                                            <a href="javascript:void(0)" class="list-group-item list-group-item-action product-result"
                                               data-id="${product.id}" data-name="${product.name}" 
                                               data-image="${product.thumbnail_full_url?.path || ''}">
                                                <div class="d-flex align-items-center">
                                                    <img src="${product.thumbnail_full_url?.path || '{{ asset('/public/assets/back-end/img/placeholder.png') }}'}" 
                                                         style="width: 40px; height: 40px; object-fit: cover; margin-right: 10px;">
                                                    <div>
                                                        <strong>${product.name}</strong>
                                                        <br><small class="text-muted">${product.code || ''}</small>
                                                    </div>
                                                </div>
                                            </a>
                                        `;
                                    }
                                });
                                html += '</div>';
                                $('#product-search-results').html(html);
                            }
                        }
                    });
                }, 500);
            });

            // Add product to selection
            $(document).on('click', '.product-result', function () {
                let id = $(this).data('id');
                let name = $(this).data('name');
                let image = $(this).data('image') || '{{ asset('/public/assets/back-end/img/placeholder.png') }}';

                if (!selectedProducts.includes(id)) {
                    selectedProducts.push(id);
                    
                    let html = `
                        <div class="product-item" data-id="${id}">
                            <input type="hidden" name="product_ids[]" value="${id}">
                            <img src="${image}" alt="${name}">
                            <span>${name}</span>
                            <span class="remove-product" data-id="${id}">
                                <i class="fi fi-rr-cross-small"></i>
                            </span>
                        </div>
                    `;
                    $('#selected-products').append(html);
                    $(this).remove();
                }
            });

            // Remove product from selection
            $(document).on('click', '.remove-product', function () {
                let id = parseInt($(this).data('id'));
                selectedProducts = selectedProducts.filter(p => p !== id);
                $(this).closest('.product-item').remove();
            });
        });

        function previewImage(input) {
            if (input.files && input.files[0]) {
                let reader = new FileReader();
                reader.onload = function (e) {
                    $('#banner-preview').attr('src', e.target.result);
                };
                reader.readAsDataURL(input.files[0]);
                $(input).next('.custom-file-label').text(input.files[0].name);
            }
        }
    </script>
@endpush
