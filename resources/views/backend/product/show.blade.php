@extends('backend.layouts.app')
@section('title', 'Products Show')
@push('style')
    <link rel="stylesheet" href="{{ asset('assets') }}/js/plugins/magnific-popup/magnific-popup.css">
@endpush
@section('content')

    <div class="d-xl-none push">
        <div class="row g-sm">
            <div class="col-6">
                <button type="button" class="btn btn-alt-secondary w-100 btn-sm" data-toggle="class-toggle"
                    data-target=".js-ecom-div-nav" data-class="d-none">
                    <i class="fa fa-fw fa-boxes text-muted me-1"></i> Product Variation
                </button>
            </div>
            <div class="col-6">
                <button type="button" class="btn btn-alt-secondary w-100 btn-sm" data-toggle="class-toggle"
                    data-target=".js-ecom-div-cart" data-class="d-none">
                    <i class="fa fa-fw fa-chart-line text-muted me-1"></i> SEO Information
                </button>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-4 order-xl-1">
            @if ($product->variations->count() > 0)
                <div class="block block-rounded js-ecom-div-nav d-none d-xl-block">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">
                            <i class="fa fa-fw fa-boxes text-muted me-1"></i> Product Variation
                        </h3>
                    </div>
                    <div class="block-content table-responsive">
                        <table class="table table-borderless table-hover table-vcenter">
                            <thead>
                                <tr>
                                    <th>Attribute</th>
                                    <th>Attribute Value</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($product->variations as $key => $variation)
                                    <tr>
                                        <td>{{ $variation->attribute?->name }}</td>
                                        <td>{{ $variation->attributeValue?->value }}</td>
                                        <td>{{ $variation->price }}</td>
                                        <td>{{ $variation->stock }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            @if ($product->meta)
                <div class="block block-rounded js-ecom-div-cart d-none d-xl-block">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">
                            <i class="fa fa-fw fa-chart-line text-muted me-1"></i> SEO Information
                        </h3>
                    </div>
                    <div class="block-content">
                        <p><span class="fw-semibold">Meta Title:</span> {{ $product->meta->meta_title }}</p>
                        <p><span class="fw-semibold d-block ">Meta Description:</span>
                            {{ $product->meta->meta_description }}
                        </p>
                        <p><span class="fw-semibold d-block ">Meta Image:</span>
                            <img class="w-75" src="{{ asset($product->meta->meta_image) }}" alt="">
                        </p>
                    </div>
                </div>
            @endif

            @php
                $hasProductDetails = filled($product->origin)
                    || filled($product->origin_beauty)
                    || filled($product->weight)
                    || filled($product->skin_type)
                    || !empty($product->key_ingredients)
                    || !empty($product->benefits)
                    || filled($product->faq)
                    || filled($product->how_to_use);
            @endphp
            <div class="block block-rounded js-ecom-div-cart d-none d-xl-block">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        <i class="fa fa-fw fa-info-circle text-muted me-1"></i> Product Details
                    </h3>
                </div>
                <div class="block-content">
                    @if ($hasProductDetails)
                        <div class="table-responsive">
                            <table class="table table-borderless table-sm table-vcenter">
                                <tbody>
                                    @foreach ([
                                        'Made in / Origin' => $product->origin,
                                        'Beauty origin' => $product->origin_beauty,
                                        'Weight' => $product->weight,
                                        'Skin type' => $product->skin_type,
                                    ] as $label => $value)
                                        @if (filled($value))
                                            <tr>
                                                <th class="w-50">{{ $label }}</th>
                                                <td>{{ $value }}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                    @if (!empty($product->key_ingredients))
                                        <tr>
                                            <th>Key ingredients</th>
                                            <td>{{ implode(', ', $product->key_ingredients) }}</td>
                                        </tr>
                                    @endif
                                    @if (!empty($product->benefits))
                                        <tr>
                                            <th>Benefits</th>
                                            <td>{{ implode(', ', $product->benefits) }}</td>
                                        </tr>
                                    @endif
                                    @if (filled($product->faq))
                                        <tr>
                                            <th>FAQs</th>
                                            <td>{!! nl2br(e($product->faq)) !!}</td>
                                        </tr>
                                    @endif
                                    @if (filled($product->how_to_use))
                                        <tr>
                                            <th>How to use</th>
                                            <td>{!! nl2br(e($product->how_to_use)) !!}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">No additional product details have been added.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-xl-8 order-xl-0">
            <div class="block block-rounded">
                <div class="block-content">
                    <div class="row items-push">
                        <div class="col-md-6">
                            <div class="row g-sm js-gallery img-fluid-100">
                                <div class="col-12 mb-3">
                                    <a class="img-link img-link-zoom-in img-lightbox" href="{{ asset($product->image) }}">
                                        <img class="img-fluid" src="{{ asset($product->image) }}" alt="">
                                    </a>
                                </div>
                                @foreach ($product->galleries as $gallery)
                                    <div class="col-4">
                                        <a class="img-link img-link-zoom-in img-lightbox"
                                            href="{{ asset($gallery->image) }}">
                                            <img class="img-fluid" src="{{ asset($gallery->image) }}  " alt="">
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4>{{ $product->name }}</h4>
                                </div>
                            </div>
                            <div class="py-3">
                                <h5 class="fw-semibold mb-0">General Information</h5>
                            </div>
                            <table class="table table-borderless table-sm table-hover table-vcenter">
                                <tr>
                                    <th>Brand</th>
                                    <td>: {{ $product->brand?->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Category</th>
                                    <td>: {{ $product->category?->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Subcategory</th>
                                    <td>: {{ $product->subcategory->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Stock</th>
                                    <td>: {{ $product->variations->isNotEmpty() ? $product->variations->sum('stock') : $product->stock }}</td>
                                </tr>
                            </table>


                            <div class="py-3 mt-5">
                                <h5 class="fw-semibold mb-0">Price Information</h5>
                            </div>
                            <table class="table table-borderless table-sm table-hover table-vcenter">
                                <tr>
                                    <th>Unit Price</th>
                                    <td>: {{ $product->price }}</td>
                                </tr>
                                <tr>
                                    <th>Discount Type</th>
                                    <td class="text-capitalize">: {{ $product->discount_type }}</td>
                                </tr>
                                <tr>
                                    <th>Discount</th>
                                    <td>: {{ $product->discount }}</td>
                                </tr>
                                <tr>
                                    <th>Product SKU</th>
                                    <td>: {{ $product->sku }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="block block-rounded">
                        <ul class="nav nav-tabs nav-tabs-alt align-items-center" role="tablist">
                            <li class="nav-item">
                                <button type="button" class="nav-link active" id="ecom-product-info-tab"
                                    data-bs-toggle="tab" data-bs-target="#ecom-product-info" role="tab"
                                    aria-controls="ecom-product-info" aria-selected="true">Info</button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link" id="ecom-product-reviews-tab" data-bs-toggle="tab"
                                    data-bs-target="#ecom-product-reviews" role="tab"
                                    aria-controls="ecom-product-reviews" aria-selected="false">
                                    Reviews <span class="badge bg-primary ms-1">{{ $reviewCount }}</span>
                                </button>
                            </li>
                        </ul>
                        <div class="block-content tab-content">
                            <div class="tab-pane pull-x active" id="ecom-product-info" role="tabpanel"
                                aria-labelledby="ecom-product-info-tab" tabindex="0">
                                <h5 class="fw-semibold">Short description</h5>
                                <p>{{ $product->shortDescription ?: 'No short description available.' }}</p>
                                <hr>
                                <h5 class="fw-semibold">Full description</h5>
                                @if (filled($product->description))
                                    <div>{!! $product->description !!}</div>
                                @else
                                    <p class="text-muted mb-0">No product description available.</p>
                                @endif
                            </div>
                            <div class="tab-pane pull-x fs-sm" id="ecom-product-reviews" role="tabpanel"
                                aria-labelledby="ecom-product-reviews-tab" tabindex="0">
                                <div class="block block-rounded bg-body-light">
                                    <div class="block-content d-flex flex-wrap align-items-center justify-content-between gap-3">
                                        <div>
                                            <div class="text-warning fs-4" aria-label="Average rating {{ number_format($averageRating, 1) }} out of 5">
                                                @for ($star = 1; $star <= 5; $star++)
                                                    <i class="{{ $star <= round($averageRating) ? 'fa fa-star' : 'far fa-star' }}"></i>
                                                @endfor
                                            </div>
                                            <p class="mb-0">
                                                <strong>{{ number_format($averageRating, 1) }}</strong> / 5
                                                <span class="text-muted">from {{ $reviewCount }} {{ \Illuminate\Support\Str::plural('review', $reviewCount) }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                @forelse ($reviews as $review)
                                    @php
                                        $reviewerName = $review->customer_name ?: ($review->customer?->name ?: 'Customer');
                                    @endphp
                                    <article class="d-flex gap-3 border-bottom py-3">
                                        @if ($review->image)
                                            <a class="flex-shrink-0 img-link img-lightbox"
                                                href="{{ asset($review->image) }}">
                                                <img src="{{ asset($review->image) }}" alt="Review image"
                                                    class="rounded" width="64" height="64"
                                                    style="object-fit: cover;">
                                            </a>
                                        @else
                                            <div class="flex-shrink-0 img-avatar bg-body text-center fw-semibold">
                                                {{ mb_strtoupper(mb_substr($reviewerName, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div class="flex-grow-1 min-width-0">
                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                <strong>{{ $reviewerName }}</strong>
                                                <span class="badge {{ $review->status ? 'bg-success' : 'bg-warning text-dark' }}">
                                                    {{ $review->status ? 'Approved' : 'Pending' }}
                                                </span>
                                            </div>
                                            <div class="text-warning my-1" aria-label="{{ $review->rating }} out of 5 stars">
                                                @for ($star = 1; $star <= 5; $star++)
                                                    <i class="{{ $star <= $review->rating ? 'fa fa-star' : 'far fa-star' }}"></i>
                                                @endfor
                                            </div>
                                            <p class="mb-1 text-break">{{ $review->review }}</p>
                                            <small class="text-muted">
                                                {{ ucfirst($review->source ?: 'website') }} · {{ $review->created_at?->format('M d, Y') }}
                                            </small>
                                        </div>
                                    </article>
                                @empty
                                    <p class="py-4 text-center text-muted mb-0">No reviews have been submitted for this product.</p>
                                @endforelse
                                @if ($reviews->hasPages())
                                    <div class="pt-3">
                                        {{ $reviews->fragment('ecom-product-reviews')->links() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('footer_scripts')
    <script src="{{ asset('assets') }}/js/plugins/magnific-popup/jquery.magnific-popup.min.js"></script>
    <script>
        One.helpersOnLoad(['jq-magnific-popup']);
    </script>
@endpush
