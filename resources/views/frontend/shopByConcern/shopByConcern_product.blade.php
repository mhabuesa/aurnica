@extends('frontend.layouts.app')

@section('title', 'Shop By Concern - ' . $activeConcern->name)

@push('header_script')
    <style>
        .concern-product-feed .loading {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 70px 0;
        }

        .concern-product-feed .loader {
            width: 46px;
            height: 46px;
            border: 5px solid #eee;
            border-top-color: #dd3445;
            border-radius: 50%;
            animation: concern-feed-spin .8s linear infinite;
        }

        @keyframes concern-feed-spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
@endpush

@section('content')
    <div class="bg-gray-13 bg-md-transparent">
        <div class="container">
            <nav aria-label="breadcrumb" class="my-md-3">
                <ol class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
                    <li class="breadcrumb-item">Shop By Concern</li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $activeConcern->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="row mb-8">
            @include('frontend.category.partials.sidebar')

            <main class="col-xl-9 col-wd-9gdot5">
                <div class="flex-center-between mb-3">
                    <div>
                        <h1 class="font-size-25 mb-1">{{ $activeConcern->name }}</h1>
                        <p class="text-muted mb-0">
                            {{ number_format($activeConcern->products_count) }} {{ \Illuminate\Support\Str::plural('product', $activeConcern->products_count) }} for this skin type
                        </p>
                    </div>

                    <form method="get" action="{{ route('shopByConcern', ['data' => $activeConcern->slug]) }}">
                        <label class="sr-only" for="concern-product-sort">Sort products</label>
                        @if (request()->filled('min_price'))
                            <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                        @endif
                        @if (request()->filled('max_price'))
                            <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                        @endif
                        <select id="concern-product-sort" name="sort"
                            class="js-select selectpicker dropdown-select max-width-200 max-width-160-sm right-dropdown-0 px-2 px-xl-0"
                            data-style="btn-sm bg-white font-weight-normal py-2 border text-gray-20"
                            onchange="this.form.submit()">
                            <option value="">Sort by</option>
                            <option value="low" @selected(request('sort') === 'low')>Price: Low to High</option>
                            <option value="high" @selected(request('sort') === 'high')>Price: High to Low</option>
                            <option value="aToz" @selected(request('sort') === 'aToz')>Name: A to Z</option>
                            <option value="zToa" @selected(request('sort') === 'zToa')>Name: Z to A</option>
                            <option value="pop" @selected(request('sort') === 'pop')>Popular</option>
                        </select>
                    </form>
                </div>

                <div class="concern-product-feed" data-infinite-product-feed
                    data-feed-url="{{ request()->fullUrl() }}"
                    data-next-page="{{ $products->currentPage() + 1 }}"
                    data-has-more="{{ $products->hasMorePages() ? '1' : '0' }}">
                    <ul class="row list-unstyled products-group no-gutters">
                        @if ($products->isNotEmpty())
                            @include('frontend.product.partials.product-items', ['products' => $products])
                        @else
                            <li class="col-12 py-5 text-center">
                                <img src="{{ asset('frontend/assets/images/emptyBox.png') }}" alt=""
                                    class="img-fluid mb-4" style="opacity: .6; max-height: 180px;">
                                <h2 class="h4">No products found</h2>
                                <p class="text-muted mb-0">There are no active products for this skin type yet.</p>
                            </li>
                        @endif
                    </ul>

                    @if ($products->isNotEmpty())
                        <div class="w-100 text-center">
                            <div class="loading d-none" data-feed-loader role="status" aria-live="polite">
                                <div class="loader" aria-hidden="true"></div>
                                <span class="sr-only">Loading more products...</span>
                            </div>
                            <div class="text-danger d-none py-3" data-feed-error role="alert">
                                Could not load more products.
                                <button type="button" class="btn btn-link p-0" data-feed-retry>Try again</button>
                            </div>
                            <p class="d-none py-3 mb-0" data-feed-end>You have reached the end of the products.</p>
                            <div class="infinite-product-feed__sentinel" data-feed-sentinel aria-hidden="true"></div>
                        </div>
                    @endif
                </div>
            </main>
        </div>
    </div>

    @if ($banner)
        <div class="container mb-4">
            <a href="{{ $banner->url }}" class="d-block text-gray-90">
                <img src="{{ asset($banner->image) }}" alt="Banner" class="img-fluid w-100 banner-image"
                    loading="lazy" decoding="async">
            </a>
        </div>
    @endif
@endsection

@push('footer_script')
    @include('frontend.category.partials.infinite-scroll-script')
@endpush
