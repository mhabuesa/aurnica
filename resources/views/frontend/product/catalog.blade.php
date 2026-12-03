@extends('frontend.layouts.app')

@section('title', $title)

@push('header_script')
    <style>
        .catalog-product-results {
            min-height: 180px;
            position: relative;
        }

        .catalog-filter-overlay {
            align-items: center;
            background: rgba(255, 255, 255, .76);
            display: flex;
            inset: 0;
            justify-content: center;
            position: absolute;
            z-index: 3;
        }

        .catalog-filter-overlay .loader {
            animation: catalog-filter-spin .8s linear infinite;
            border: 5px solid #eee;
            border-radius: 50%;
            border-top-color: #0d3123;
            height: 46px;
            width: 46px;
        }

        @keyframes catalog-filter-spin {
            to { transform: rotate(360deg); }
        }

        .catalog-sidebar-checkbox {
            align-items: center;
            cursor: pointer;
            display: flex;
            gap: 7px;
        }

        .catalog-sidebar-checkbox input {
            flex: 0 0 auto;
        }
    </style>
@endpush

@section('content')
    <div class="bg-gray-13 bg-md-transparent">
        <div class="container">
            <nav aria-label="breadcrumb" class="my-md-3">
                <ol class="breadcrumb mb-3 flex-nowrap flex-xl-wrap overflow-auto overflow-xl-visble">
                    @foreach ($breadcrumbs as $breadcrumb)
                        <li class="breadcrumb-item flex-shrink-0 flex-xl-shrink-1 {{ empty($breadcrumb['url']) ? 'active' : '' }}"
                            @if (empty($breadcrumb['url'])) aria-current="page" @endif
                            @if ($loop->last && $filters['q'] !== '') data-catalog-search-breadcrumb
                                data-default-label="{{ $defaultTitle }}" @endif>
                            @if (!empty($breadcrumb['url']))
                                <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['label'] }}</a>
                            @else
                                {{ $breadcrumb['label'] }}
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="row mb-8">
            @include('frontend.category.partials.sidebar')

            <main class="col-xl-9 col-wd-9gdot5">
                <div class="flex-center-between mb-3">
                    <h1 class="font-size-25 mb-0" data-catalog-title
                        data-default-title="{{ $defaultTitle }}">{{ $title }}</h1>
                    <label class="sr-only" for="catalog-product-sort">Sort products</label>
                    <select id="catalog-product-sort" data-catalog-sort
                        class="js-select selectpicker dropdown-select max-width-200 max-width-160-sm right-dropdown-0 px-2 px-xl-0"
                        data-style="btn-sm bg-white font-weight-normal py-2 border text-gray-20">
                        <option value="" @selected(empty($filters['sort']))>Sort by</option>
                        <option value="low" @selected($filters['sort'] === 'low')>Price: Low to High</option>
                        <option value="high" @selected($filters['sort'] === 'high')>Price: High to Low</option>
                        <option value="aToz" @selected($filters['sort'] === 'aToz')>Name: A to Z</option>
                        <option value="zToa" @selected($filters['sort'] === 'zToa')>Name: Z to A</option>
                        <option value="pop" @selected($filters['sort'] === 'pop')>Popular</option>
                    </select>
                </div>

                @if ($children && $children->isNotEmpty())
                    @include('frontend.category.partials.child-categories', [
                        'children' => $children,
                        'routeName' => $childRouteName,
                    ])
                @endif

                <div class="infinite-product-feed" data-infinite-product-feed
                    data-feed-url="{{ route('products') }}"
                    data-search-query="{{ $filters['q'] }}"
                    data-next-page="{{ $products->currentPage() + 1 }}"
                    data-has-more="{{ $products->hasMorePages() ? '1' : '0' }}">
                    <div class="catalog-product-results" data-catalog-results>
                        <div class="catalog-filter-overlay d-none" data-catalog-filter-loader
                            role="status" aria-live="polite">
                            <span class="loader" aria-hidden="true"></span>
                            <span class="sr-only">Updating products...</span>
                        </div>

                        <ul id="product-list" class="row list-unstyled products-group no-gutters">
                            @include('frontend.product.partials.product-items', ['products' => $products])
                        </ul>

                        <div class="col-12 text-center py-5 {{ $products->isEmpty() ? '' : 'd-none' }}"
                            data-catalog-empty>
                            <img src="{{ asset('frontend/assets/images/emptyBox.png') }}" alt=""
                                class="img-fluid mb-4" style="opacity: .6; max-height: 180px;">
                            <h2 class="h4">No products found</h2>
                            <p class="text-muted mb-0">Try changing or resetting your filters.</p>
                        </div>

                        <div class="text-danger d-none py-3 text-center" data-catalog-filter-error role="alert">
                            Could not update products.
                            <button type="button" class="btn btn-link p-0" data-catalog-filter-retry>Try again</button>
                        </div>
                    </div>

                    <div class="w-100 text-center">
                        <div class="loading d-none justify-content-center py-4" data-feed-loader role="status"
                            aria-live="polite">
                            <div class="loader"></div>
                            <span class="sr-only">Loading more products...</span>
                        </div>
                        <div class="text-danger d-none py-3" data-feed-error role="alert">
                            Could not load more products.
                            <button type="button" class="btn btn-link p-0" data-feed-retry>Try again</button>
                        </div>
                        <p class="d-none py-3 mb-0" data-feed-end>You have reached the end of the products.</p>
                        <div class="infinite-product-feed__sentinel" data-feed-sentinel aria-hidden="true"></div>
                    </div>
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
