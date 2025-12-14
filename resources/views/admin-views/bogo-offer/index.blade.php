@extends('layouts.admin.app')

@section('title', translate('BOGO_Offers'))

@section('content')
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h2 class="h1 mb-1 text-capitalize d-flex align-items-center gap-2">
                    <img width="20" src="{{ asset('/public/assets/back-end/img/icons/bogo-icon.png') }}" 
                         onerror="this.src='{{ asset('/public/assets/back-end/img/icons/coupon.png') }}'" 
                         alt="">
                    {{ translate('BOGO_Offers') }}
                    <span class="badge badge-soft-dark radius-50 fz-12">{{ $offers->total() }}</span>
                </h2>
                <span>{{ translate('buy_one_get_one_free_or_discounted_offers') }}</span>
            </div>
            <div class="d-flex flex-wrap justify-content-end gap-3">
                <a href="{{ route('admin.bogo-offer.create') }}" class="btn btn-primary text-nowrap">
                    <i class="fi fi-rr-plus me-1"></i>
                    {{ translate('add_new_offer') }}
                </a>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="card mb-3">
            <div class="card-body">
                <form action="{{ route('admin.bogo-offer.index') }}" method="GET">
                    <div class="row gy-3 gx-3 align-items-end">
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="form-group mb-0">
                                <label class="title-color" for="search">{{ translate('search') }}</label>
                                <input type="text" name="search" id="search" class="form-control" 
                                       value="{{ $search ?? '' }}" placeholder="{{ translate('search_by_title') }}">
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="form-group mb-0">
                                <label class="title-color" for="status">{{ translate('status') }}</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="">{{ translate('all') }}</option>
                                    <option value="1" {{ isset($status) && $status == '1' ? 'selected' : '' }}>{{ translate('active') }}</option>
                                    <option value="0" {{ isset($status) && $status == '0' ? 'selected' : '' }}>{{ translate('inactive') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fi fi-rr-filter me-1"></i>
                                {{ translate('filter') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Offers Table -->
        <div class="card">
            <div class="card-header border-0">
                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center w-100">
                    <h5 class="mb-0 text-capitalize">{{ translate('offer_list') }}</h5>
                </div>
            </div>
            <div class="table-responsive datatable-custom">
                <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                    <thead class="thead-light">
                        <tr>
                            <th>{{ translate('SL') }}</th>
                            <th>{{ translate('title') }}</th>
                            <th>{{ translate('offer_type') }}</th>
                            <th>{{ translate('buy_get') }}</th>
                            <th>{{ translate('discount') }}</th>
                            <th>{{ translate('duration') }}</th>
                            <th>{{ translate('apply_to') }}</th>
                            <th>{{ translate('status') }}</th>
                            <th class="text-center">{{ translate('action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($offers as $key => $offer)
                            <tr>
                                <td>{{ $offers->firstItem() + $key }}</td>
                                <td>
                                    <div class="max-w-200 text-wrap">
                                        <strong>{{ $offer->title }}</strong>
                                        @if($offer->title_ar)
                                            <br><small class="text-muted">{{ $offer->title_ar }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $now = now();
                                        $isRunning = $offer->status && $now >= $offer->start_date && $now <= $offer->end_date;
                                        $isExpired = $now > $offer->end_date;
                                        $isUpcoming = $now < $offer->start_date;
                                    @endphp
                                    @if($isRunning)
                                        <span class="badge badge-soft-success">{{ translate('running') }}</span>
                                    @elseif($isExpired)
                                        <span class="badge badge-soft-danger">{{ translate('expired') }}</span>
                                    @elseif($isUpcoming)
                                        <span class="badge badge-soft-info">{{ translate('upcoming') }}</span>
                                    @else
                                        <span class="badge badge-soft-secondary">{{ translate('inactive') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-soft-primary">
                                        {{ translate('buy') }} {{ $offer->buy_quantity }} 
                                        {{ translate('get') }} {{ $offer->get_quantity }}
                                    </span>
                                </td>
                                <td>
                                    @if($offer->discount_type == 'free')
                                        <span class="badge badge-soft-success">{{ translate('free') }}</span>
                                    @elseif($offer->discount_type == 'percentage')
                                        <span class="badge badge-soft-warning">{{ $offer->discount_value }}%</span>
                                    @else
                                        <span class="badge badge-soft-info">{{ currencyConverter($offer->discount_value) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <small>{{ translate('start') }}: {{ $offer->start_date->format('d M Y') }}</small>
                                        <small>{{ translate('end') }}: {{ $offer->end_date->format('d M Y') }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-soft-secondary text-capitalize">
                                        {{ str_replace('_', ' ', $offer->apply_type) }}
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        @if($offer->apply_type == 'product')
                                            {{ $offer->products->count() }} {{ translate('products') }}
                                        @elseif(in_array($offer->apply_type, ['category', 'sub_category', 'sub_sub_category']))
                                            {{ $offer->categories->count() }} {{ translate('categories') }}
                                        @elseif($offer->apply_type == 'tag')
                                            {{ $offer->tags->count() }} {{ translate('tags') }}
                                        @else
                                            {{ translate('all_products') }}
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <label class="switcher">
                                        <input type="checkbox" class="switcher_input status-toggle"
                                               id="status-{{ $offer->id }}"
                                               data-id="{{ $offer->id }}"
                                               {{ $offer->status ? 'checked' : '' }}>
                                        <span class="switcher_control"></span>
                                    </label>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.bogo-offer.edit', $offer->id) }}"
                                           class="btn btn-outline-info btn-sm" title="{{ translate('edit') }}">
                                            <i class="fi fi-rr-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.bogo-offer.delete', $offer->id) }}" method="POST"
                                              class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm delete-btn"
                                                    title="{{ translate('delete') }}">
                                                <i class="fi fi-rr-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="text-center p-4">
                                        <img class="mb-3 w-160" 
                                             src="{{ asset('/public/assets/back-end/img/empty-state.png') }}"
                                             onerror="this.src='{{ asset('/public/assets/back-end/svg/illustrations/sorry.svg') }}'"
                                             alt="">
                                        <p class="text-muted">{{ translate('no_data_found') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-responsive mt-4">
                <div class="d-flex justify-content-lg-end">
                    {{ $offers->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function () {
            // Status toggle
            $('.status-toggle').on('change', function () {
                let id = $(this).data('id');
                let status = $(this).is(':checked') ? 1 : 0;

                $.ajax({
                    url: "{{ route('admin.bogo-offer.status-update') }}",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        status: status
                    },
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                        }
                    },
                    error: function () {
                        toastr.error('{{ translate("something_went_wrong") }}');
                    }
                });
            });

            // Delete confirmation
            $('.delete-btn').on('click', function (e) {
                e.preventDefault();
                let form = $(this).closest('form');

                Swal.fire({
                    title: '{{ translate("are_you_sure") }}',
                    text: '{{ translate("you_will_not_be_able_to_revert_this") }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: '{{ translate("yes_delete_it") }}',
                    cancelButtonText: '{{ translate("cancel") }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
