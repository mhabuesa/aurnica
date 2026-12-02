@extends('frontend.layouts.app')
@section('title', 'Subcategory Product')
@push('header_script')
    <style>
        .select-option-box {
            opacity: 0;
            visibility: hidden;
            transition: 0.3s;
        }

        .select-option-box.active {
            opacity: 1;
            visibility: visible;
        }
    </style>

    <style>
        .loading {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 80px 0;
        }

        .loader {
            width: 50px;
            height: 50px;
            border: 5px solid #eee;
            border-top: 5px solid #0d6efd;
            /* primary color */
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
@endpush
@section('content')

    <!-- breadcrumb -->
    <div class="bg-gray-13 bg-md-transparent">
        <div class="container">
            <!-- breadcrumb -->
            <div class="my-md-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-3 flex-nowrap flex-xl-wrap overflow-auto overflow-xl-visble">
                        <li class="breadcrumb-item flex-shrink-0 flex-xl-shrink-1"><a href="{{ route('index') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item flex-shrink-0 flex-xl-shrink-1"><a
                                href="{{ route('category', $category->slug) }}">{{ $category->name }}</a>
                        </li>
                        @if (isset($subsubcategory))
                            <li class="breadcrumb-item flex-shrink-0 flex-xl-shrink-1">
                                <a href="{{ route('subcategory', $subcategory->slug) }}">{{ $subcategory->name }}</a>
                            </li>
                        @endif
                        <li class="breadcrumb-item flex-shrink-0 flex-xl-shrink-1 active" aria-current="page">
                            {{ $subsubcategory->name ?? $subcategory->name }}</li>
                    </ol>
                </nav>
            </div>
            <!-- End breadcrumb -->
        </div>
    </div>
    <!-- End breadcrumb -->

    <div class="container">
        <div class="row mb-8">
            @include('frontend.category.partials.sidebar')
            <div class="col-xl-9 col-wd-9gdot5">
                <div class="mb-8">
                    <!-- Shop-control-bar Title -->
                    <div class="flex-center-between mb-3">
                        <h3 class="font-size-25 mb-0">{{ $subsubcategory->name ?? $subcategory->name }}</h3>
                    </div>
                    <!-- End shop-control-bar Title -->
                    @if (!isset($subsubcategory) && $subcategory->subsubcategories->isNotEmpty())
                        @include('frontend.category.partials.child-categories', [
                            'children' => $subcategory->subsubcategories,
                            'routeName' => 'subsubcategory',
                        ])
                    @endif

                    <!-- Shop Body -->
                    <!-- Tab Content -->
                    <div class="infinite-product-feed" data-infinite-product-feed
                        data-feed-url="{{ request()->fullUrl() }}"
                        data-next-page="{{ $products->currentPage() + 1 }}"
                        data-has-more="{{ $products->hasMorePages() ? '1' : '0' }}">
                        <ul class="row list-unstyled products-group no-gutters">
                    @forelse ($products as $product)
                        <li class="col-6 col-md-3 col-lg-2 product-item remove-divider mt-2">

                            <div class="product-item__outer h-100 m-1">

                                <div class="product-item__inner p-2 p-md-3 border rounded bg-light h-100">

                                    <div class="product-card-custom">

                                        {{-- Product Image --}}
                                        <div class="product-image-box rounded">
                                            <a href="{{ route('product', $product->slug) }}">
                                                <img class="img-fluid" src="{{ asset($product->image) }}"
                                                    alt="{{ $product->name }}" loading="lazy">
                                            </a>
                                        </div>

                                        {{-- Product Name --}}
                                        <h5 class="product-title-custom">
                                            <a href="{{ route('product', $product->slug) }}"
                                                class="text-primary font-weight-bold ">
                                                {{ $product->name }}
                                            </a>
                                        </h5>

                                        @include('frontend.product.partials.card-details')

                                    </div>

                                </div>

                            </div>

                        </li>
                    @empty
                        <div class="no-product-found mx-auto text-center" style="max-width: 400px;">
                            <img src="{{ asset('frontend/assets/images/emptyBox.png') }}" alt="No Product Found"
                                class="img-fluid mb-4" style="opacity: 0.6; max-height: 200px;">
                            <h3 class="fw-bold text-dark">Oops! No Products Found</h3>
                            <p class="">Sorry, we couldn't find any products matching your current
                                {{ isset($subsubcategory) ? 'Sub-subcategory' : 'Subcategory' }}.</p>
                            <a href="{{ route('index') }}"
                                class="btn btn-primary btn-sm mt-3 px-4 rounded-pill text-white">
                                <i class="ri-refresh-line"></i> Home
                            </a>
                        </div>
                    @endforelse
                        </ul>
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
                    <!-- End Tab Content -->
                    <!-- End Shop Body -->
                </div>
            </div>
        </div>
    </div>

    @if ($banner)
        <!-- Banner Section Start --->

        <div class="mb-4">
            <a href="{{ $banner->url }}" class="d-block text-gray-90">
                <img src="{{ asset($banner->image) }}" alt="Banner" class="img-fluid w-100 banner-image" loading="eager"
                    fetchpriority="high" decoding="async">
            </a>
        </div>
        <!-- Banner Section End -->
    @endif

@endsection

@push('footer_script')
    @include('frontend.category.partials.infinite-scroll-script')
@endpush
