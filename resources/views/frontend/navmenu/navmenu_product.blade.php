@extends('frontend.layouts.app')

@section('title', $navMenu->name)

@push('header_script')
    <style>
        .loading {
            text-align: center;
            padding: 50px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('frontend/assets/vendor/ion-rangeslider/css/ion.rangeSlider.css') }}">
@endpush

@section('content')
    <div class="bg-gray-13 bg-md-transparent">
        <div class="container">
            <div class="my-md-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-3 flex-nowrap flex-xl-wrap overflow-auto overflow-xl-visble">
                        <li class="breadcrumb-item flex-shrink-0 flex-xl-shrink-1">
                            <a href="{{ route('index') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item flex-shrink-0 flex-xl-shrink-1 active" aria-current="page">
                            {{ $navMenu->name }}
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row mb-8">
            @include('frontend.category.partials.sidebar')

            <div class="col-xl-9 col-wd-9gdot5">
                <div class="flex-center-between mb-3">
                    <h3 class="font-size-25 mb-0">{{ $navMenu->name }}</h3>
                </div>

                <div class="py-1 d-flex justify-content-end">
                    <form method="get" action="{{ route('navmenu.products', $navMenu->slug) }}"
                        id="product-sort-form">
                        <input type="hidden" name="min_price" value="{{ request('min_price', 0) }}">
                        <input type="hidden" name="max_price" value="{{ request('max_price', 10000) }}">
                        <select id="product-sort" name="sort"
                            class="js-select selectpicker dropdown-select max-width-200 max-width-160-sm right-dropdown-0 px-2 px-xl-0"
                            data-style="btn-sm bg-white font-weight-normal py-2 border text-gray-20 bg-lg-down-transparent border-lg-down-0">
                            <option value="" {{ request('sort') ? '' : 'selected' }}>Sort By</option>
                            <option value="low" {{ request('sort') === 'low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="high" {{ request('sort') === 'high' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="aToz" {{ request('sort') === 'aToz' ? 'selected' : '' }}>Name: A to Z</option>
                            <option value="zToa" {{ request('sort') === 'zToa' ? 'selected' : '' }}>Name: Z to A</option>
                            <option value="pop" {{ request('sort') === 'pop' ? 'selected' : '' }}>Popular</option>
                        </select>
                    </form>
                </div>

                <div class="row infinite-product-feed" data-infinite-product-feed
                    data-feed-url="{{ route('navmenu.products', array_merge(['slug' => $navMenu->slug], request()->except('page'))) }}"
                    data-next-page="{{ $products->currentPage() + 1 }}"
                    data-has-more="{{ $products->hasMorePages() ? '1' : '0' }}">
                    <ul id="product-list" class="row list-unstyled products-group no-gutters w-100">
                        @include('frontend.product.partials.product-items', ['products' => $products])
                    </ul>

                    @if ($products->isEmpty())
                        <div class="col-12 w-100 text-center py-5">
                            <h3 class="fw-bold text-dark">Oops! No Products Found</h3>
                            <p class="text-muted">This menu does not have any products yet.</p>
                        </div>
                    @endif

                    <div class="w-100 text-center">
                        <div class="loading d-none justify-content-center" data-feed-loader role="status"
                            aria-live="polite">
                            <div class="loader"></div>
                            <span class="sr-only">Loading more products...</span>
                        </div>
                        <div class="text-danger d-none py-3" data-feed-error role="alert">
                            Could not load more products.
                            <button type="button" class="btn btn-link p-0" data-feed-retry>Try again</button>
                        </div>
                        <p class="d-none py-3 mb-0" data-feed-end>You've reached the end of the products.</p>
                        <div class="infinite-product-feed__sentinel" data-feed-sentinel aria-hidden="true"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($banner)
        <section class="section-t-space pt-2">
            <div class="custom-container">
                <a href="{{ $banner->url }}" class="banner-box">
                    <img class="lazy img-fluid" data-src="{{ asset($banner->image) }}" alt="">
                </a>
            </div>
        </section>
    @endif
@endsection

@push('footer_script')
    <script src="{{ asset('frontend/assets/vendor/ion-rangeslider/js/ion.rangeSlider.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            const sortForm = $('#product-sort-form');

            $('.js-range-slider').ionRangeSlider({
                onStart: function(data) {
                    $('#rangeSliderExample3MinResult').text(data.from);
                    $('#rangeSliderExample3MaxResult').text(data.to);
                },
                onChange: function(data) {
                    $('#rangeSliderExample3MinResult').text(data.from);
                    $('#rangeSliderExample3MaxResult').text(data.to);
                },
                onFinish: function(data) {
                    sortForm.find('[name="min_price"]').val(data.from);
                    sortForm.find('[name="max_price"]').val(data.to);
                    sortForm.trigger('submit');
                }
            });

            $('#product-sort').on('change', function() {
                sortForm.trigger('submit');
            });
        });
    </script>
    @include('frontend.category.partials.infinite-scroll-script')
@endpush
