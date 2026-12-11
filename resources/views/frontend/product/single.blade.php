@extends('frontend.layouts.app')
@section('title', 'Product Page')
@push('header_script')
    <style>
        .product-short-description {
            width: 100%;
            position: relative;
        }

        .product-short-description .description-content {
            width: 100%;
            max-height: 560px;
            overflow: hidden !important;
            transition: max-height 0.35s ease-in-out;
        }

        .product-short-description .description-content p {
            margin-bottom: 16px;
        }

        .product-short-description .description-content p:last-child {
            margin-bottom: 0;
        }

        .product-short-description .description-toggle {
            display: none;
            margin-top: 10px;
            padding: 0;
            border: 0;
            background: transparent;
            color: #0b3d2e;
            font-size: 14px;
            font-weight: 600;
            line-height: 20px;
            cursor: pointer;
            text-decoration: none;
        }

        .product-short-description .description-toggle:hover {
            color: #06281e;
            text-decoration: underline;
        }

        .product-short-description .description-toggle:focus {
            outline: none;
            box-shadow: none;
        }

        @media (min-width: 992px) {

            .product-short-description .description-content {
                max-height: 315px;
            }

        }

        @media (min-width: 768px) and (max-width: 991px) {

            .product-short-description .description-content {
                max-height: 165px;
            }

        }

        @media (max-width: 767px) {

            .product-short-description .description-content {
                max-height: 215px;
            }

        }

        @media (max-width: 480px) {

            .product-short-description .description-content {
                max-height: 215px;
            }

        }

        .review-stars small {
            cursor: pointer;
        }

        .product-details-card {
            overflow: hidden;
            border: 1px solid #e3e7ec;
            border-radius: 8px;
            background: #fff;
        }

        .product-details-card__title {
            margin: 0;
            border-bottom: 1px solid #e3e7ec;
            background: #f7f8fa;
            padding: 12px 16px;
            color: #394150;
            font-size: 16px;
            font-weight: 700;
        }

        .product-details-card table {
            width: 100%;
            margin: 0;
            border-collapse: collapse;
        }

        .product-details-card th,
        .product-details-card td {
            border-bottom: 1px solid #edf0f3;
            padding: 9px 14px;
            text-align: left;
            vertical-align: top;
            font-size: 13px;
        }

        .product-details-card th {
            width: 38%;
            color: #4a5565;
            font-weight: 700;
        }

        .product-details-card tr:last-child th,
        .product-details-card tr:last-child td {
            border-bottom: 0;
        }

        .product-details-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .product-details-list li+li {
            margin-top: 4px;
        }

        .product-details-list--ingredients i {
            margin-right: 7px;
            color: #111;
        }

        .product-details-list--benefits i {
            margin-right: 7px;
            color: #37b879;
        }

        .product-main-section {
            margin-bottom: 32px;
        }

        .product-meta-list {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 16px;
            margin-bottom: 14px;
        }

        .product-stock-availability {
            white-space: nowrap;
        }

        .product-purchase-card {
            margin: 18px 0 24px;
            border: 1px solid #e1e5ea;
            border-radius: 12px;
            background: #fff;
            padding: 18px 20px;
        }

        .product-purchase-card__price {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px 12px;
            margin: 0 0 16px;
            color: #dc3545;
            font-size: 27px;
            font-weight: 700;
        }

        #product_original_price {
            color: #777e86;
            font-size: 15px;
            font-weight: 400;
        }

        .product-purchase-card__savings {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            background: #e8efe7;
            padding: 5px 10px;
            color: #68765f;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.2;
        }

        .product-purchase-card__price [hidden] {
            display: none !important;
        }

        .product-purchase-card__controls {
            display: grid;
            grid-template-columns: minmax(130px, .75fr) minmax(0, 1.25fr);
            align-items: start;
            gap: 16px;
            margin-bottom: 16px;
        }

        .product-purchase-card__quantity {
            max-width: 180px;
        }

        .product-variation-group {
            min-width: 0;
            margin: 0;
            padding: 0;
            border: 0;
        }

        .product-variation-group legend {
            color: #343a40;
        }

        .product-variation-options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .product-variation-option {
            display: inline-flex;
            min-height: 36px;
            align-items: center;
            gap: 7px;
            margin: 0;
            border: 1px solid #dfe3e8;
            border-radius: 7px;
            background: #fff;
            padding: 6px 10px;
            color: #414956;
            cursor: pointer;
            font-size: 13px;
            transition: border-color .2s ease, background-color .2s ease;
        }

        .product-variation-option.is-selected {
            border-color: #dd3445;
            background: #fff6f7;
            color: #c92f40;
        }

        .product-variation-option input {
            accent-color: #dd3445;
        }

        .product-purchase-card__actions {
            display: grid;
            grid-template-columns: max-content repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .product-purchase-card__actions.product-purchase-card__actions--without-whatsapp {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .product-purchase-card__actions [hidden] {
            display: none !important;
        }

        .product-purchase-card__whatsapp,
        .product-purchase-card__add,
        .product-purchase-card__buy,
        .product-purchase-card__out-of-stock {
            display: inline-flex;
            min-width: 0;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-weight: 700;
        }

        .product-purchase-card__whatsapp {
            gap: 6px;
            background: #198754;
            padding: 8px 11px;
            color: #fff;
            font-size: 13px;
            white-space: nowrap;
        }

        .product-purchase-card__whatsapp:hover,
        .product-purchase-card__whatsapp:focus {
            background: #157347;
            color: #fff;
        }

        .product-purchase-card__add,
        .product-purchase-card__buy,
        .product-purchase-card__out-of-stock {
            height: 44px;
            margin: 0 !important;
            padding: 8px;
            font-size: 14px;
        }

        .product-purchase-card__add i {
            margin-right: 5px !important;
            font-size: 16px !important;
        }

        .product-purchase-card__out-of-stock {
            grid-column: span 2;
        }

        .product-purchase-card__add:disabled,
        .product-purchase-card__buy:disabled {
            cursor: not-allowed;
            opacity: .6;
        }

        .product-info-tabs {
            justify-content: center;
            gap: 24px;
            border-bottom: 1px solid #e3e7ec;
            margin: 0 0 22px;
        }

        .product-info-section {
            border-top: 1px solid #bfc3c8;
            padding-top: 18px;
        }

        .product-info-tabs .nav-link {
            border: 0;
            border-bottom: 2px solid transparent;
            border-radius: 0;
            padding: 10px 4px;
            color: #777;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .product-info-tabs .nav-link.active {
            border-bottom-color: #dd3445;
            background: transparent;
            color: #dd3445;
        }

        .product-info-copy {
            color: #343a40;
            line-height: 1.7;
            white-space: pre-line;
        }

        .product-faq-question {
            margin: 0 0 2px;
            color: #151515;
            font-weight: 700;
            line-height: 1.55;
        }

        .product-faq-answer {
            margin: 0 0 14px;
            color: #343a40;
            line-height: 1.55;
        }

        .product-info-ingredients {
            margin: 0;
            padding-left: 20px;
            line-height: 1.8;
        }

        @media (max-width: 575.98px) {
            .product-purchase-card {
                padding: 15px;
            }

            .product-purchase-card__controls {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .product-info-tabs {
                gap: 12px;
            }

            .product-info-tabs .nav-link {
                font-size: 12px;
            }
        }

        @media (max-width: 380px) {
            .product-purchase-card__actions {
                grid-template-columns: max-content repeat(2, minmax(0, 1fr));
                gap: 5px;
            }

            .product-purchase-card__actions.product-purchase-card__actions--without-whatsapp {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .product-purchase-card__whatsapp {
                gap: 4px;
                padding: 7px;
                font-size: 12px;
            }

            .product-purchase-card__add,
            .product-purchase-card__buy,
            .product-purchase-card__out-of-stock {
                padding: 7px 4px;
                font-size: 12px;
            }
        }


        #quickTab-default {
            padding: 0px 35px !important;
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
                                href="{{ route('category', $product->category->slug) }}">{{ $product->category->name }}</a>
                        </li>
                        @if ($product->subcategory)
                            <li class="breadcrumb-item flex-shrink-0 flex-xl-shrink-1"><a
                                    href="{{ route('subcategory', $product->subcategory->slug) }}">{{ $product->subcategory->name ?? 'N/A' }}</a>
                            </li>
                        @endif
                        <li class="breadcrumb-item flex-shrink-0 flex-xl-shrink-1 active" aria-current="page">
                            {{ $product->name }}</li>
                    </ol>
                </nav>
            </div>
            <!-- End breadcrumb -->
        </div>
    </div>
    <!-- End breadcrumb -->
    <div class="container">
        <!-- Single Product Body -->
        <div class="product-main-section">
            @php
                $initialVariation = $product->variations->first();
                $initialStock = (int) ($initialVariation ? $initialVariation->stock : productStock($product->id));
            @endphp
            <div class="row">
                <div class="col-md-6 col-lg-6 col-xl-6 mb-4 mb-md-0">
                    <div id="sliderSyncingNav" class="js-slick-carousel u-slick mb-2" data-infinite="true"
                        data-arrows-classes="d-none d-lg-inline-block u-slick__arrow-classic u-slick__arrow-centered--y rounded-circle"
                        data-arrow-left-classes="fas fa-arrow-left u-slick__arrow-classic-inner u-slick__arrow-classic-inner--left ml-lg-2 ml-xl-4"
                        data-arrow-right-classes="fas fa-arrow-right u-slick__arrow-classic-inner u-slick__arrow-classic-inner--right mr-lg-2 mr-xl-4"
                        data-nav-for="#sliderSyncingThumb">
                        @foreach ($product->galleries as $gallery)
                            <div class="js-slide">
                                <a href="{{ asset($gallery->image) }}" class="product-zoom-link d-block"
                                    style="cursor: zoom-in;">
                                    <img class="img-fluid" src="{{ asset($gallery->image) }}" alt="{{ $product->name }}">
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <div id="sliderSyncingThumb"
                        class="js-slick-carousel u-slick u-slick--slider-syncing u-slick--slider-syncing-size u-slick--gutters-1 u-slick--transform-off"
                        data-infinite="true" data-slides-show="5" data-is-thumbs="true" data-nav-for="#sliderSyncingNav">
                        @foreach ($product->galleries as $gallery)
                            <div class="js-slide" style="cursor: pointer;">
                                <img class="img-fluid" src="{{ asset($gallery->image) }}" alt="Image Description">
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-6 mb-md-6 mb-lg-0">
                    <div class="mb-2">
                        <h2 class="font-size-25 text-lh-1dot2">{{ $product->name }}</h2>
                        <div class="mb-2">
                            <a class="d-inline-flex align-items-center small font-size-15 text-lh-1"
                                href="{{ route('product', $product->slug) }}#reviews">
                                <span class="{{ $product->reviews_count > 0 ? 'text-warning' : 'text-muted' }} mr-2">
                                    @for ($star = 0; $star < 5; $star++)
                                        <small
                                            class="{{ $product->reviews_count > 0 ? 'fas fa-star' : 'far fa-star' }}"></small>
                                    @endfor
                                </span>
                                <span class="text-secondary font-size-13">({{ $product->reviews_count }})</span>
                            </a>
                        </div>

                        <div class="mb-2">
                            <ul class="font-size-14 ml-1 text-gray-110 list-unstyled product-meta-list">
                                <li><strong class="text-dark fw-5">Category :</strong> <a
                                        href="{{ route('category', $product->category->slug) }}"
                                        class="text-primary">{{ $product->category->name }}</a></li>
                                <li><strong class="text-dark fw-5">Brand :</strong>
                                    @if ($product->brand)
                                        <a href="{{ route('brand', $product->brand->slug) }}"
                                            class="text-primary">{{ $product->brand->name }}</a>
                                    @else
                                        N/A
                                    @endif
                                </li>
                                <li><strong class="text-dark fw-5">SKU :</strong> {{ $product->sku }}</li>
                                <li><strong class="text-dark fw-5">Sold :</strong>
                                    {{ shortNumber($product->orderDetails->sum('qty')) }}</li>
                                <li class="product-stock-availability">
                                    <strong id="stock_status"
                                        class="{{ $initialStock > 0 ? 'text-dark' : 'text-danger' }} fw-5">{{ $initialStock > 0 ? 'In Stock:' : 'Out of Stock' }}</strong>
                                    <span id="stock_value"
                                        class="{{ $initialStock > 0 ? 'text-green' : 'text-danger' }} font-weight-bold">
                                        {{ $initialStock > 0 ? $initialStock : '' }}
                                    </span>
                                </li>
                            </ul>
                        </div>

                        @include('frontend.product.partials.purchase-panel', [
                            'product' => $product,
                            'initialStock' => $initialStock,
                        ])

                        <div class="product-short-description">
                            <strong class="font-size-20 text-dark">কার্যকারিতা</strong>
                            <div id="productDescription" class="description-content">
                                {{ $product->shortDescription }}
                            </div>

                            <a href="javascript:;" id="descriptionToggle" class="description-toggle">
                                See More
                            </a>
                        </div>

                        @php
                            $hasProductDetails =
                                filled($product->origin) ||
                                filled($product->weight) ||
                                filled($product->skin_type) ||
                                !empty($product->key_ingredients) ||
                                !empty($product->benefits);
                        @endphp
                        @if ($hasProductDetails)
                            <section class="product-details-card mt-4" aria-labelledby="productDetailsHeading">
                                <h3 id="productDetailsHeading" class="product-details-card__title">Product details</h3>
                                <div class="table-responsive">
                                    <table>
                                        <tbody>
                                            @if (filled($product->origin))
                                                <tr>
                                                    <th scope="row">Made in</th>
                                                    <td>{{ $product->origin }}</td>
                                                </tr>
                                            @endif
                                            @if (filled($product->weight))
                                                <tr>
                                                    <th scope="row">Weight</th>
                                                    <td>{{ $product->weight }}</td>
                                                </tr>
                                            @endif
                                            @if (filled($product->skin_type))
                                                <tr>
                                                    <th scope="row">Skin type</th>
                                                    <td class="text-capitalize">
                                                        {{ str_replace('_', ' ', $product->skin_type) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($product->key_ingredients))
                                                <tr>
                                                    <th scope="row">Key ingredients</th>
                                                    <td>
                                                        <ul class="product-details-list product-details-list--ingredients">
                                                            @foreach ($product->key_ingredients as $ingredient)
                                                                <li><i class="fas fa-check-circle"
                                                                        aria-hidden="true"></i>{{ $ingredient }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($product->benefits))
                                                <tr>
                                                    <th scope="row">Benefits</th>
                                                    <td>
                                                        <ul class="product-details-list product-details-list--benefits">
                                                            @foreach ($product->benefits as $benefit)
                                                                <li><i class="fas fa-check-square"
                                                                        aria-hidden="true"></i>{{ $benefit }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </section>
                        @endif
                    </div>
                </div>

            </div>
        </div>
        <!-- End Single Product Body -->
        <div class="mb-8">
            @php
                $productInfoTabs = [
                    ['key' => 'description', 'label' => 'Description', 'content' => $product->description],
                    ['key' => 'faq', 'label' => 'FAQs', 'content' => $product->faq ?? ''],
                    ['key' => 'how-to-use', 'label' => 'How to use', 'content' => $product->how_to_use ?? ''],
                    ['key' => 'ingredients', 'label' => 'Ingredients', 'content' => $product->key_ingredients ?? []],
                ];
            @endphp
            <section class="product-info-section mb-4" aria-label="Product information">
                <ul class="nav product-info-tabs" role="tablist">
                    @foreach ($productInfoTabs as $tab)
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $loop->first ? 'active' : '' }}"
                                id="product-info-tab-{{ $product->id }}-{{ $tab['key'] }}"
                                href="#product-info-panel-{{ $product->id }}-{{ $tab['key'] }}" data-toggle="tab"
                                role="tab"
                                aria-controls="product-info-panel-{{ $product->id }}-{{ $tab['key'] }}"
                                aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                {{ $tab['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
                <div class="tab-content px-lg-5">
                    @foreach ($productInfoTabs as $tab)
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                            id="product-info-panel-{{ $product->id }}-{{ $tab['key'] }}" role="tabpanel"
                            aria-labelledby="product-info-tab-{{ $product->id }}-{{ $tab['key'] }}">
                            @if ($tab['key'] === 'description')
                                <div>{!! $tab['content'] !!}</div>
                            @elseif ($tab['key'] === 'ingredients')
                                @if (count($tab['content']))
                                    <ul class="product-info-ingredients">
                                        @foreach ($tab['content'] as $ingredient)
                                            <li>{{ $ingredient }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="product-info-copy">No ingredients information is available yet.</p>
                                @endif
                            @elseif ($tab['key'] === 'faq')
                                @if (filled($tab['content']))
                                    <div class="product-faq-list">
                                        @foreach (preg_split('/\r\n|\r|\n/', $tab['content']) as $faqLine)
                                            @php
                                                $faqLine = trim($faqLine);
                                            @endphp
                                            @if ($faqLine !== '')
                                                @if (preg_match('/^Q\s*:/i', $faqLine))
                                                    <p class="product-faq-question"><strong>{{ $faqLine }}</strong>
                                                    </p>
                                                @else
                                                    <p class="product-faq-answer">{{ $faqLine }}</p>
                                                @endif
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <p class="product-info-copy">No FAQs are available yet.</p>
                                @endif
                            @elseif ($tab['key'] === 'how-to-use')
                                @if (filled($tab['content']))
                                    <div class="product-info-copy">{{ $tab['content'] }}</div>
                                @else
                                    <p class="product-info-copy">Usage instructions are not available yet.</p>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>

            <section id="reviews" class="borders-radius-17 border p-4 px-lg-10 py-lg-9" aria-label="Customer reviews">
                @include('frontend.product.partials.review', ['product' => $product])
            </section>
        </div>


        @if ($relatedProduct->count() > 0)
            <div class="mb-6">
                <div class="js-slick-carousel u-slick overflow-hidden u-slick-overflow-visble px-1"
                    data-pagi-classes="text-center right-0 bottom-1 left-0 u-slick__pagination u-slick__pagination--long mb-0 z-index-n1 mt-4"
                    data-slides-show="7"
                    data-responsive='[{
                          "breakpoint": 1400,
                          "settings": {
                            "slidesToShow": 5
                          }
                        }, {
                            "breakpoint": 1200,
                            "settings": {
                              "slidesToShow": 3
                            }
                        }, {
                          "breakpoint": 992,
                          "settings": {
                            "slidesToShow": 3
                          }
                        }, {
                          "breakpoint": 768,
                          "settings": {
                            "slidesToShow": 2
                          }
                        }, {
                          "breakpoint": 554,
                          "settings": {
                            "slidesToShow": 2
                          }
                        }]'>

                    @foreach ($relatedProduct as $relProduct)
                        <div class="js-slide px-1">
                            <div class="product-item remove-divider">
                                <div class="product-item__outer">
                                    <div class="product-item__inner p-2 p-md-3 border rounded bg-light">
                                        <div class="product-card-custom">

                                            {{-- Product Image --}}
                                            <div class="product-image-box rounded">
                                                <a href="{{ route('product', $relProduct->slug) }}">
                                                    <img class="img-fluid" src="{{ asset($relProduct->image) }}"
                                                        alt="{{ $relProduct->name }}" loading="lazy">
                                                </a>
                                            </div>

                                            {{-- Product Name --}}
                                            <h5 class="product-title-custom">
                                                <a href="{{ route('product', $relProduct->slug) }}"
                                                    class="text-primary font-weight-bold">
                                                    {{ $relProduct->name }}
                                                </a>
                                            </h5>

                                            {{-- Product Price --}}
                                            <div class="product-price-custom text-black">
                                                ৳ {{ productPrice($relProduct->id) }}
                                            </div>

                                            {{-- Add to Cart Button --}}
                                            <div class="product-cart-custom">
                                                <button type="button"
                                                    class="btn btn-primary btn-sm text-white w-100 border-primary rounded transition-3d-hover py-2 ajax-add-to-cart"
                                                    data-product-id="{{ $relProduct->id }}">
                                                    <i class="ec ec-add-to-cart"></i> Add to Cart
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        @endif
        <!-- End Related products -->

        <!-- Full banner -->
        @if ($productBanner)
            <div class="mb-4">
                <a href="{{ $productBanner->url }}" class="d-block text-gray-90">
                    <img src="{{ asset($productBanner->image) }}" alt="Banner" class="img-fluid w-100 banner-image"
                        loading="eager" fetchpriority="high" decoding="async">
                </a>
            </div>
        @endif
        <!-- End Full banner -->
    </div>
@endsection

@push('footer_script')
    <link rel="stylesheet" href="{{ asset('frontend/assets/vendor/glightbox/glightbox.min.css') }}">
    <script src="{{ asset('frontend/assets/vendor/glightbox/glightbox.min.js') }}"></script>
    <script>
        // slick clones are skipped so every gallery image appears once
        document.addEventListener('click', function(e) {
            var link = e.target.closest('#sliderSyncingNav .product-zoom-link');
            if (!link) {
                return;
            }
            e.preventDefault();

            var links = document.querySelectorAll(
                '#sliderSyncingNav .slick-slide:not(.slick-cloned) .product-zoom-link');
            var elements = Array.prototype.map.call(links, function(a) {
                return {
                    href: a.href,
                    type: 'image'
                };
            });
            var slide = link.closest('.slick-slide');
            var slideIndex = parseInt(slide ? slide.getAttribute('data-slick-index') : 0, 10) || 0;
            var index = ((slideIndex % elements.length) + elements.length) % elements.length;

            var lightbox = GLightbox({
                elements: elements,
                loop: true,
                touchNavigation: true,
                zoomable: true,
                draggable: true
            });
            lightbox.openAt(index);
        });
    </script>
@endpush

@push('footer_script')
    <!-- JS Implementing Plugins -->
    <script src="{{ asset('frontend/assets') }}/vendor/appear.js"></script>
    <script src="{{ asset('frontend/assets') }}/vendor/jquery.countdown.min.js"></script>
    <script src="{{ asset('frontend/assets') }}/vendor/hs-megamenu/src/hs.megamenu.js"></script>
    <script src="{{ asset('frontend/assets') }}/vendor/svg-injector/dist/svg-injector.min.js"></script>
    <script
        src="{{ asset('frontend/assets') }}/vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js">
    </script>
    <script src="{{ asset('frontend/assets') }}/vendor/jquery-validation/dist/jquery.validate.min.js"></script>
    <script src="{{ asset('frontend/assets') }}/vendor/fancybox/jquery.fancybox.min.js"></script>
    <script src="{{ asset('frontend/assets') }}/vendor/typed.js/lib/typed.min.js"></script>
    <script src="{{ asset('frontend/assets') }}/vendor/slick-carousel/slick/slick.js"></script>
    <script src="{{ asset('frontend/assets') }}/vendor/appear.js"></script>
    <script src="{{ asset('frontend/assets') }}/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>

    <!-- JS Electro -->
    <script src="{{ asset('frontend/assets') }}/js/hs.core.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.countdown.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.header.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.hamburgers.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.unfold.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.focus-state.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.malihu-scrollbar.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.validation.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.fancybox.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.onscroll-animation.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.slick-carousel.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.quantity-counter.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.show-animation.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.svg-injector.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.scroll-nav.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.go-to.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/components/hs.selectpicker.js"></script>

    <!-- JS Plugins Init. -->
    <script>
        $(window).on('load', function() {
            // initialization of HSMegaMenu component
            $('.js-mega-menu').HSMegaMenu({
                event: 'hover',
                direction: 'horizontal',
                pageContainer: $('.container'),
                breakpoint: 767.98,
                hideTimeOut: 0
            });
        });

        $(document).on('ready', function() {
            // initialization of header
            $.HSCore.components.HSHeader.init($('#header'));

            // initialization of animation
            $.HSCore.components.HSOnScrollAnimation.init('[data-animation]');

            // initialization of unfold component
            $.HSCore.components.HSUnfold.init($('[data-unfold-target]'), {
                afterOpen: function() {
                    $(this).find('input[type="search"]').focus();
                }
            });

            // initialization of HSScrollNav component
            $.HSCore.components.HSScrollNav.init($('.js-scroll-nav'), {
                duration: 700
            });

            // initialization of popups
            $.HSCore.components.HSFancyBox.init('.js-fancybox');

            // initialization of countdowns
            var countdowns = $.HSCore.components.HSCountdown.init('.js-countdown', {
                yearsElSelector: '.js-cd-years',
                monthsElSelector: '.js-cd-months',
                daysElSelector: '.js-cd-days',
                hoursElSelector: '.js-cd-hours',
                minutesElSelector: '.js-cd-minutes',
                secondsElSelector: '.js-cd-seconds'
            });

            // initialization of malihu scrollbar
            $.HSCore.components.HSMalihuScrollBar.init($('.js-scrollbar'));

            // initialization of forms
            $.HSCore.components.HSFocusState.init();

            // initialization of form validation
            $.HSCore.components.HSValidation.init('.js-validate', {
                rules: {
                    confirmPassword: {
                        equalTo: '#signupPassword'
                    }
                }
            });

            // initialization of show animations
            $.HSCore.components.HSShowAnimation.init('.js-animation-link');

            // initialization of fancybox
            $.HSCore.components.HSFancyBox.init('.js-fancybox');

            // initialization of slick carousel
            $.HSCore.components.HSSlickCarousel.init('.js-slick-carousel');

            // initialization of go to
            $.HSCore.components.HSGoTo.init('.js-go-to');

            // initialization of hamburgers
            $.HSCore.components.HSHamburgers.init('#hamburgerTrigger');

            // initialization of unfold component
            $.HSCore.components.HSUnfold.init($('[data-unfold-target]'), {
                beforeClose: function() {
                    $('#hamburgerTrigger').removeClass('is-active');
                },
                afterClose: function() {
                    $('#headerSidebarList .collapse.show').collapse('hide');
                }
            });

            $('#headerSidebarList [data-toggle="collapse"]').on('click', function(e) {
                e.preventDefault();

                var target = $(this).data('target');

                if ($(this).attr('aria-expanded') === "true") {
                    $(target).collapse('hide');
                } else {
                    $(target).collapse('show');
                }
            });

            // initialization of unfold component
            $.HSCore.components.HSUnfold.init($('[data-unfold-target]'));

            // initialization of select picker
            $.HSCore.components.HSSelectPicker.init('.js-select');
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const description = document.getElementById('productDescription');
            const toggle = document.getElementById('descriptionToggle');

            if (!description || !toggle) {
                return;
            }

            let isExpanded = false;


            /*
            |--------------------------------------------------------------------------
            | Check whether description is longer than the CSS max-height
            |--------------------------------------------------------------------------
            */

            function checkDescription() {

                /*
                 * Temporarily get the current visible height
                 */
                const visibleHeight = description.clientHeight;

                /*
                 * Get complete content height
                 */
                const fullHeight = description.scrollHeight;


                /*
                 * If content is longer than visible area,
                 * show See More button.
                 */
                if (fullHeight > visibleHeight + 5) {

                    toggle.style.display = 'inline-block';

                } else {

                    toggle.style.display = 'none';
                }
            }


            /*
            |--------------------------------------------------------------------------
            | Initial check
            |--------------------------------------------------------------------------
            */

            checkDescription();


            /*
            |--------------------------------------------------------------------------
            | SEE MORE / SEE LESS
            |--------------------------------------------------------------------------
            */

            toggle.addEventListener('click', function(event) {

                event.preventDefault();


                if (!isExpanded) {

                    /*
                    |--------------------------------------------------------------------------
                    | SEE MORE
                    |--------------------------------------------------------------------------
                    */

                    description.style.maxHeight =
                        description.scrollHeight + 'px';

                    toggle.innerText = 'See Less';

                    isExpanded = true;


                } else {

                    /*
                    |--------------------------------------------------------------------------
                    | SEE LESS
                    |--------------------------------------------------------------------------
                    */

                    /*
                     * Remove inline max-height.
                     *
                     * CSS-এর max-height আবার automatically apply হবে।
                     */
                    description.style.maxHeight = '';

                    toggle.innerText = 'See More';

                    isExpanded = false;


                    /*
                     * Optional:
                     * Collapse হওয়ার পর description-এর জায়গায়
                     * user-কে ফিরিয়ে আনা।
                     */
                    setTimeout(function() {

                        const top =
                            description.getBoundingClientRect().top +
                            window.pageYOffset -
                            100;

                        window.scrollTo({
                            top: top,
                            behavior: 'smooth'
                        });

                    }, 50);
                }

            });


            /*
            |--------------------------------------------------------------------------
            | Window Resize
            |--------------------------------------------------------------------------
            */

            let resizeTimer;

            window.addEventListener('resize', function() {

                clearTimeout(resizeTimer);

                resizeTimer = setTimeout(function() {

                    /*
                     * Expanded অবস্থায় resize করার সময়
                     * নতুন height calculate করবে।
                     */
                    if (isExpanded) {

                        description.style.maxHeight =
                            description.scrollHeight + 'px';

                    } else {

                        /*
                         * Collapsed অবস্থায় CSS max-height
                         * আবার apply হতে দাও।
                         */
                        description.style.maxHeight = '';

                        checkDescription();
                    }

                }, 150);

            });

        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ==========================================
            // ELEMENTS
            // ==========================================
            const priceElement = document.getElementById('product_price');
            const originalPriceElement = document.getElementById('product_original_price');
            const savingsElement = document.getElementById('product_savings');
            const stockStatusElement = document.getElementById('stock_status');
            const stockElement = document.getElementById('stock_value');
            const quantityInput = document.getElementById('sidebar_qty');
            const purchaseButtons = document.querySelectorAll('[data-product-purchase-button]');

            // ==========================================
            // INITIAL PRODUCT DATA
            // ==========================================
            let currentPrice = {{ $product->price ?? 0 }};
            let currentStock = {{ $initialStock }};
            const discountType = @json(strtolower(trim((string) $product->discount_type)));
            const discountAmount = Number(@json((float) ($product->discount ?? 0)));


            // ==========================================
            // FORMAT PRICE
            // ==========================================
            function formatPrice(price) {

                return '৳' + Number(price).toLocaleString('en-BD', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

            }


            // ==========================================
            // UPDATE PRICE
            // ==========================================
            function updatePrice() {

                if (priceElement) {
                    priceElement.textContent = formatPrice(currentPrice);
                }

                let originalPrice = 0;
                let savingsLabel = '';

                if (discountAmount > 0 && discountType === 'flat') {
                    originalPrice = currentPrice + discountAmount;
                    savingsLabel = discountAmount.toLocaleString('en-BD', {
                        minimumFractionDigits: 1,
                        maximumFractionDigits: 2
                    }) + '৳ SAVE';
                } else if (discountAmount > 0 && discountType === 'percentage' && discountAmount < 100) {
                    originalPrice = currentPrice * (1 + discountAmount / 100);
                    savingsLabel = discountAmount.toLocaleString('en-BD', {
                        maximumFractionDigits: 2
                    }) + '% SAVE';
                }

                const hasDiscount = originalPrice > currentPrice && savingsLabel !== '';
                if (originalPriceElement) {
                    originalPriceElement.textContent = hasDiscount ? formatPrice(originalPrice) : '';
                    originalPriceElement.hidden = !hasDiscount;
                }
                if (savingsElement) {
                    savingsElement.textContent = hasDiscount ? savingsLabel : '';
                    savingsElement.hidden = !hasDiscount;
                }

            }


            // ==========================================
            // UPDATE STOCK
            // ==========================================
            function updateStock() {

                if (stockElement) {
                    stockElement.textContent = currentStock > 0 ? currentStock : '';
                    stockElement.classList.toggle('text-green', currentStock > 0);
                    stockElement.classList.toggle('text-danger', currentStock <= 0);
                }

                if (stockStatusElement) {
                    stockStatusElement.textContent = currentStock > 0 ? 'In Stock:' : 'Out of Stock';
                    stockStatusElement.classList.toggle('text-dark', currentStock > 0);
                    stockStatusElement.classList.toggle('text-danger', currentStock <= 0);
                }

                if (quantityInput) {
                    quantityInput.max = currentStock > 0 ? Math.min(10, currentStock) : 1;
                    quantityInput.value = Math.min(
                        Math.max(parseInt(quantityInput.value, 10) || 1, 1),
                        parseInt(quantityInput.max, 10)
                    );
                }

                purchaseButtons.forEach(function(button) {
                    button.disabled = currentStock <= 0;
                    button.hidden = currentStock <= 0;
                });

                const outOfStockButton = document.querySelector('[data-product-out-of-stock]');
                if (outOfStockButton) {
                    outOfStockButton.hidden = currentStock > 0;
                }

            }


            // ==========================================
            // RESET QUANTITY
            // ==========================================
            function resetQuantity() {

                if (quantityInput) {

                    quantityInput.value = 1;
                }

            }


            // ==========================================
            // VARIATION SELECT CHANGE
            // ==========================================
            document.querySelectorAll('.dropdown-select, .product-variation-radio').forEach(function(control) {
                control.addEventListener('change', function() {
                    const selectedOption = this.matches('.product-variation-radio') ?
                        this :
                        this.options[this.selectedIndex];

                    if (!selectedOption) {
                        return;
                    }

                    const selectedPrice = Number(selectedOption.dataset.price);
                    const selectedStock = Number.parseInt(selectedOption.dataset.stock, 10);
                    currentPrice = Number.isFinite(selectedPrice) ? selectedPrice : 0;
                    currentStock = Number.isFinite(selectedStock) ? Math.max(0, selectedStock) : 0;

                    if (this.matches('.product-variation-radio')) {
                        document.querySelectorAll('.product-variation-option').forEach(function(
                            option) {
                            option.classList.toggle('is-selected', option.contains(
                                control));
                        });
                    }

                    updatePrice();
                    updateStock();
                    resetQuantity();
                });
            });


            // ==========================================
            const plusButton = document.querySelector('.js-quantity .js-plus');
            const minusButton = document.querySelector('.js-quantity .js-minus');

            if (plusButton) {
                plusButton.addEventListener('click', function(event) {
                    event.preventDefault();

                    if (!quantityInput || currentStock <= 0) {
                        return;
                    }

                    const quantity = parseInt(quantityInput.value, 10) || 1;
                    const maximum = parseInt(quantityInput.max, 10) || 1;
                    if (quantity < maximum) {
                        quantityInput.value = quantity + 1;
                    }
                });
            }

            if (minusButton) {
                minusButton.addEventListener('click', function(event) {
                    event.preventDefault();

                    if (!quantityInput) {
                        return;
                    }

                    const quantity = parseInt(quantityInput.value, 10) || 1;
                    if (quantity > 1) {
                        quantityInput.value = quantity - 1;
                    }
                });
            }


            // ==========================================
            // MANUAL QUANTITY INPUT
            // ==========================================
            if (quantityInput) {

                quantityInput.addEventListener('change', function() {

                    let quantity =
                        parseInt(this.value);

                    if (isNaN(quantity) || quantity < 1) {
                        quantity = 1;
                    }

                    if (
                        currentStock > 0 &&
                        quantity > currentStock
                    ) {
                        quantity = currentStock;
                    }

                    this.value = quantity;

                });

            }


            // ==========================================
            // INITIAL SELECTED VARIATION
            // ==========================================
            function initVariation() {
                const selectedRadio = document.querySelector('.product-variation-radio:checked');
                const firstSelect = document.querySelector('.dropdown-select');
                const selectedOption = selectedRadio || (
                    firstSelect ? firstSelect.options[firstSelect.selectedIndex] : null
                );

                if (!selectedOption) {
                    updatePrice();
                    updateStock();
                    return;
                }

                const selectedPrice = Number(selectedOption.dataset.price);
                const selectedStock = Number.parseInt(selectedOption.dataset.stock, 10);
                currentPrice = Number.isFinite(selectedPrice) ? selectedPrice : currentPrice;
                currentStock = Number.isFinite(selectedStock) ? Math.max(0, selectedStock) : currentStock;

                updatePrice();
                updateStock();
                resetQuantity();

            }


            // ==========================================
            // INIT
            // ==========================================
            initVariation();

        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('.review-stars .star');
            const ratingInput = document.getElementById('rating');
            stars.forEach(function(
                star) {
                star.addEventListener('click', function() {
                    const selectedRating = parseInt(this.dataset.rating);
                    ratingInput.value = selectedRating;
                    stars.forEach(function(item) {
                        const itemRating = parseInt(item.dataset.rating);
                        if (itemRating <= selectedRating) {
                            item.classList.remove('far', 'text-muted');
                            item.classList.add('fas');
                        } else {
                            item.classList.remove('fas');
                            item.classList.add('far', 'text-muted');
                        }
                    });
                });
            });
        });
    </script>
    <script>
        $(document).ready(function() {

            let currentPage = 1;
            let loading = false;

            const productId = {{ $product->id }};

            const reviewUrl = "{{ route('product.reviews', ':productId') }}"
                .replace(':productId', productId);

            // Escape HTML to prevent XSS.
            function escapeHtml(text) {
                return $('<div>').text(text || '').html();
            }

            // Load Reviews
            function loadReviews(page = 1) {

                if (loading) return;

                loading = true;

                $('#reviewLoading').show();

                $.ajax({
                    url: reviewUrl,
                    type: 'GET',
                    data: {
                        page: page
                    },
                    dataType: 'json',

                    success: function(response) {

                        console.log('Review Response:', response);

                        if (!response.success) {
                            console.error('Review response unsuccessful.');
                            return;
                        }

                        // Rating Summary
                        if (page === 1) {

                            $('#totalReviews').text(
                                response.rating.total_reviews
                            );

                            $('#averageRating').text(
                                response.rating.average_rating
                            );

                            for (let star = 5; star >= 1; star--) {

                                let count = response.rating.counts[star] ?? 0;

                                let total = response.rating.total_reviews;

                                let percentage = total > 0 ?
                                    (count / total) * 100 :
                                    0;

                                $('#ratingCount' + star)
                                    .text(count)
                                    .toggleClass('text-gray-90', count > 0)
                                    .toggleClass('text-muted', count === 0);

                                $('#ratingProgress' + star)
                                    .css('width', percentage + '%')
                                    .attr('aria-valuenow', percentage);
                            }

                        }

                        // Reviews
                        const reviews = response.reviews || [];

                        if (reviews.length === 0 && page === 1) {

                            $('#reviewList').html(
                                '<p class="text-muted text-center">No reviews yet.</p>'
                            );

                        } else {

                            reviews.forEach(function(review) {

                                let stars = '';

                                for (let i = 1; i <= 5; i++) {

                                    if (i <= review.rating) {
                                        stars += '<small class="fas fa-star"></small>';
                                    } else {
                                        stars +=
                                            '<small class="far fa-star text-muted"></small>';
                                    }

                                }

                                let customerName = review.customer_name ||
                                    (review.customer ? review.customer.name : 'Customer');

                                let reviewDate = new Date(review.created_at)
                                    .toLocaleDateString('en-US', {
                                        year: 'numeric',
                                        month: 'long',
                                        day: 'numeric'
                                    });

                                const sourceLabels = {
                                    facebook: 'Facebook',
                                    twitter: 'Twitter',
                                    tiktok: 'TikTok',
                                    website: 'Website'
                                };
                                const source = sourceLabels[(review.source || 'website')
                                        .toLowerCase()] ||
                                    'Website';
                                const reviewImage = review.review_image_url ?
                                    `<a href="${escapeHtml(review.review_image_url)}" target="_blank" rel="noopener noreferrer" class="d-inline-block mb-3"><img src="${escapeHtml(review.review_image_url)}" alt="Review proof image" class="img-fluid rounded border" style="max-width: 100%; max-height: 360px; object-fit: contain;"></a>` :
                                    '';

                                let reviewHtml = `
                            <div class="border-bottom border-color-1 pb-4 mb-4">

                                <div class="text-warning text-ls-n2 font-size-16 mb-2">
                                    ${stars}
                                </div>

                                <p class="text-gray-90">
                                    ${escapeHtml(review.review)}
                                </p>

                                ${reviewImage}

                                <div>
                                    <strong>${escapeHtml(customerName)}</strong>
                                    <div class="font-size-13 text-gray-23">
                                        ${reviewDate} · ${escapeHtml(source)}
                                    </div>
                                </div>

                            </div>
                        `;

                                $('#reviewList').append(reviewHtml);

                            });

                        }

                        // Pagination
                        currentPage = response.current_page;

                        if (response.has_more) {
                            $('#loadMoreWrapper').show();
                        } else {
                            $('#loadMoreWrapper').hide();
                        }

                    },

                    error: function(xhr) {

                        console.error('Review loading failed:', xhr);

                        console.error('Response:', xhr.responseText);

                    },

                    complete: function() {

                        loading = false;

                        $('#reviewLoading').hide();

                        const button = $('#loadMoreReviews');

                        button.prop('disabled', false);

                        button.find('.load-more-text').removeClass('d-none');

                        button.find('.load-more-loading').addClass('d-none');

                    }

                });

            }

            // Load More Reviews
            $('#loadMoreReviews').on('click', function() {

                if (loading) return;

                const button = $(this);

                button.prop('disabled', true);

                button.find('.load-more-text').addClass('d-none');

                button.find('.load-more-loading').removeClass('d-none');

                loadReviews(currentPage + 1);

            });

            // Initial Request
            loadReviews(1);

        });
    </script>
@endpush
