<div class="col-12 col-xl-3 col-wd-2gdot5 category-sidebar">
    <button type="button" class="btn btn-outline-primary d-xl-none w-100 text-left mb-3 category-sidebar__toggle"
        data-sidebar-open aria-controls="categorySidebarFilters"
        aria-expanded="false">
        <i class="fas fa-filter mr-2" aria-hidden="true"></i>
        Filters
    </button>
    <div class="category-sidebar__backdrop" data-sidebar-close></div>
    <aside id="categorySidebarFilters" class="category-sidebar__panel" aria-label="Product filters">
        <div class="category-sidebar__mobile-header">
            <h3 class="font-size-18 mb-0">Filters</h3>
            <button type="button" class="category-sidebar__close" data-sidebar-close aria-label="Close filters">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <div class="mb-6">
        <div class="border-bottom border-color-1 mb-5">
            <h3 class="section-title section-title__sm mb-0 pb-2 font-size-18">Filters</h3>
        </div>
        @if (!empty($catalogMode))
            <button type="button" class="btn btn-sm btn-outline-secondary mb-4"
                data-reset-catalog-filters>
                Reset filters
            </button>
        @endif

        <div class="border-bottom pb-4 mb-4">
            <h4 class="font-size-14 mb-3 font-weight-bold">Categories</h4>

            @php
                $activeCategoryId = isset($category) ? $category->id : null;
                $activeSubcategoryId = isset($subcategory) ? $subcategory->id : null;
                $activeSubsubcategoryId = isset($subsubcategory) ? $subsubcategory->id : null;
                $selectedCategoryIds = $filters['category_ids'] ?? [];
                $selectedSubcategoryIds = $filters['subcategory_ids'] ?? [];
                $selectedSubsubcategoryIds = $filters['subsubcategory_ids'] ?? [];
            @endphp

            <ul class="list-unstyled category-tree mb-0">
                @foreach ($categories as $categoryItem)
                    @php
                        $categoryIsActive = $activeCategoryId == $categoryItem->id
                            || in_array((int) $categoryItem->id, $selectedCategoryIds, true);
                        $categoryHasSubcategories = $categoryItem->subcategories->isNotEmpty();
                        $categoryHasSelectedSubcategory = $categoryItem->subcategories->contains(function ($item) use ($selectedSubcategoryIds, $selectedSubsubcategoryIds, $activeSubcategoryId, $activeSubsubcategoryId) {
                            return in_array((int) $item->id, $selectedSubcategoryIds, true)
                                || $activeSubcategoryId == $item->id
                                || $item->subsubcategories->contains(function ($child) use ($selectedSubsubcategoryIds, $activeSubsubcategoryId) {
                                    return in_array((int) $child->id, $selectedSubsubcategoryIds, true)
                                        || $activeSubsubcategoryId == $child->id;
                                });
                        });
                        $categoryIsExpanded = $categoryIsActive || $categoryHasSelectedSubcategory;
                    @endphp
                    <li class="category-tree__item mb-2">
                        <div class="category-tree__row">
                            @if (!empty($catalogMode))
                                <label class="category-tree__link catalog-sidebar-checkbox text-gray-90 mb-0">
                                    <input type="checkbox" data-catalog-filter="category_ids"
                                        value="{{ $categoryItem->id }}"
                                        @checked(in_array((int) $categoryItem->id, $selectedCategoryIds, true))>
                                    {{ $categoryItem->name }}
                                    <span class="text-gray-25 font-size-12 font-weight-normal">
                                        ({{ $categoryItem->products_count }})
                                    </span>
                                </label>
                            @else
                                <a href="{{ route('category', $categoryItem->slug) }}"
                                    class="category-tree__link text-gray-90 hover-on-primary {{ $categoryIsActive ? 'active' : '' }}">
                                    {{ $categoryItem->name }}
                                    <span class="text-gray-25 font-size-12 font-weight-normal">
                                        ({{ $categoryItem->products_count }})
                                    </span>
                                </a>
                            @endif
                            @if ($categoryHasSubcategories)
                                <button type="button" class="category-tree__toggle" data-toggle="collapse"
                                    data-target="#category-subcategories-{{ $categoryItem->id }}"
                                    aria-controls="category-subcategories-{{ $categoryItem->id }}"
                                    aria-expanded="{{ $categoryIsExpanded ? 'true' : 'false' }}"
                                    aria-label="Toggle {{ $categoryItem->name }} subcategories"></button>
                            @endif
                        </div>

                        @if ($categoryHasSubcategories)
                            <ul id="category-subcategories-{{ $categoryItem->id }}"
                                class="collapse list-unstyled category-tree__children {{ $categoryIsExpanded ? 'show' : '' }}">
                                @foreach ($categoryItem->subcategories as $subcategoryItem)
                                    @php
                                        $subcategoryIsActive = $activeSubcategoryId == $subcategoryItem->id
                                            || in_array((int) $subcategoryItem->id, $selectedSubcategoryIds, true);
                                        $subcategoryHasChildren = $subcategoryItem->subsubcategories->isNotEmpty();
                                        $subcategoryHasSelectedChild = $subcategoryItem->subsubcategories->contains(function ($item) use ($selectedSubsubcategoryIds, $activeSubsubcategoryId) {
                                            return in_array((int) $item->id, $selectedSubsubcategoryIds, true)
                                                || $activeSubsubcategoryId == $item->id;
                                        });
                                        $subcategoryIsExpanded = $subcategoryIsActive || $subcategoryHasSelectedChild;
                                    @endphp
                                    <li class="category-tree__item mb-1">
                                        <div class="category-tree__row">
                                            @if (!empty($catalogMode))
                                                <label class="category-tree__link catalog-sidebar-checkbox text-gray-90 mb-0">
                                                    <input type="checkbox" data-catalog-filter="subcategory_ids"
                                                        value="{{ $subcategoryItem->id }}"
                                                        @checked(in_array((int) $subcategoryItem->id, $selectedSubcategoryIds, true))>
                                                    {{ $subcategoryItem->name }}
                                                    <span class="text-gray-25 font-size-12 font-weight-normal">
                                                        ({{ $subcategoryItem->products_count ?? 0 }})
                                                    </span>
                                                </label>
                                            @else
                                                <a href="{{ route('subcategory', $subcategoryItem->slug) }}"
                                                    class="category-tree__link text-gray-90 hover-on-primary {{ $subcategoryIsActive ? 'active' : '' }}">
                                                    {{ $subcategoryItem->name }}
                                                    <span class="text-gray-25 font-size-12 font-weight-normal">
                                                        ({{ $subcategoryItem->products_count ?? 0 }})
                                                    </span>
                                                </a>
                                            @endif
                                            @if ($subcategoryHasChildren)
                                                <button type="button" class="category-tree__toggle" data-toggle="collapse"
                                                    data-target="#subcategory-subcategories-{{ $subcategoryItem->id }}"
                                                    aria-controls="subcategory-subcategories-{{ $subcategoryItem->id }}"
                                                    aria-expanded="{{ $subcategoryIsExpanded ? 'true' : 'false' }}"
                                                    aria-label="Toggle {{ $subcategoryItem->name }} sub-subcategories"></button>
                                            @endif
                                        </div>

                                        @if ($subcategoryHasChildren)
                                            <ul id="subcategory-subcategories-{{ $subcategoryItem->id }}"
                                                class="collapse list-unstyled category-tree__children {{ $subcategoryIsExpanded ? 'show' : '' }}">
                                                @foreach ($subcategoryItem->subsubcategories as $subsubcategoryItem)
                                                    <li class="category-tree__item mb-1">
                                                        @if (!empty($catalogMode))
                                                            <label class="category-tree__link catalog-sidebar-checkbox text-gray-90 mb-0">
                                                                <input type="checkbox" data-catalog-filter="subsubcategory_ids"
                                                                    value="{{ $subsubcategoryItem->id }}"
                                                                    @checked(in_array((int) $subsubcategoryItem->id, $selectedSubsubcategoryIds, true))>
                                                                {{ $subsubcategoryItem->name }}
                                                                <span class="text-gray-25 font-size-12 font-weight-normal">
                                                                    ({{ $subsubcategoryItem->products_count ?? 0 }})
                                                                </span>
                                                            </label>
                                                        @else
                                                            <a href="{{ route('subsubcategory', $subsubcategoryItem->slug) }}"
                                                                class="category-tree__link text-gray-90 hover-on-primary {{ $activeSubsubcategoryId == $subsubcategoryItem->id ? 'active' : '' }}">
                                                                {{ $subsubcategoryItem->name }}
                                                                <span class="text-gray-25 font-size-12 font-weight-normal">
                                                                    ({{ $subsubcategoryItem->products_count ?? 0 }})
                                                                </span>
                                                            </a>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>

        @if (isset($concerns) && $concerns->isNotEmpty())
            <div class="border-bottom pb-4 mb-4">
                <h4 class="font-size-14 mb-3 font-weight-bold">Skin Type</h4>
                @foreach ($concerns as $concern)
                    @php
                        $concernIsActive = isset($activeConcern) && $activeConcern->slug === $concern->slug;
                        $selectedSkinTypes = $filters['skin_types'] ?? [];
                    @endphp
                    <div class="form-group d-flex align-items-center justify-content-between mb-2 pb-1">
                        @if (!empty($catalogMode))
                            <label class="brand-filter-link catalog-sidebar-checkbox text-gray-90 mb-0 text-capitalize">
                                <input type="checkbox" data-catalog-filter="skin_types"
                                    value="{{ $concern->slug }}"
                                    @checked(in_array($concern->slug, $selectedSkinTypes, true))>
                                {{ str_replace('_', ' ', $concern->name) }}
                                <span class="text-gray-25 font-size-12 font-weight-normal">
                                    ({{ number_format($concern->products_count) }})
                                </span>
                            </label>
                        @else
                            <a href="{{ route('shopByConcern', ['data' => $concern->slug]) }}"
                                class="brand-filter-link text-gray-90 hover-on-primary text-capitalize {{ $concernIsActive ? 'active' : '' }}"
                                @if ($concernIsActive) aria-current="page" @endif>
                                {{ str_replace('_', ' ', $concern->name) }}
                                <span class="text-gray-25 font-size-12 font-weight-normal">
                                    ({{ number_format($concern->products_count) }})
                                </span>
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        @if (isset($beautyOrigins) && $beautyOrigins->isNotEmpty())
            @php
                $selectedBeautyOrigins = $filters['origin_beauty'] ?? [];
            @endphp
            <div class="border-bottom pb-4 mb-4">
                <h4 class="font-size-14 mb-3 font-weight-bold">Beauty Origin</h4>
                @foreach ($beautyOrigins as $origin)
                    <div class="form-group d-flex align-items-center justify-content-between mb-2 pb-1">
                        @if (!empty($catalogMode))
                            <label class="brand-filter-link catalog-sidebar-checkbox text-gray-90 mb-0">
                                <input type="checkbox" data-catalog-filter="origin_beauty"
                                    value="{{ $origin['value'] }}"
                                    @checked(in_array($origin['value'], $selectedBeautyOrigins, true))>
                                {{ $origin['name'] }}
                                <span class="text-gray-25 font-size-12 font-weight-normal">
                                    ({{ number_format($origin['products_count']) }})
                                </span>
                            </label>
                        @else
                            <a href="{{ route('products', ['origin_beauty' => [$origin['value']]]) }}"
                                class="brand-filter-link text-gray-90 hover-on-primary">
                                {{ $origin['name'] }}
                                <span class="text-gray-25 font-size-12 font-weight-normal">
                                    ({{ number_format($origin['products_count']) }})
                                </span>
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <div class="border-bottom pb-4 mb-4">
            <h4 class="font-size-14 mb-3 font-weight-bold">Brands</h4>
            @php
                $activeBrandId = isset($brand) ? $brand->id : null;
                $selectedBrandIds = $filters['brand_ids'] ?? [];
                $hiddenBrandSelected = $brands->skip(7)->contains(function ($item) use ($selectedBrandIds) {
                    return in_array((int) $item->id, $selectedBrandIds, true);
                }) || $brands->skip(7)->contains(function ($item) use ($activeBrandId) {
                    return $activeBrandId == $item->id;
                });
            @endphp

            <!-- First 5 Brands -->
            @foreach ($brands->take(7) as $brandItem)
                <div class="form-group d-flex align-items-center justify-content-between mb-2 pb-1">
                    @if (!empty($catalogMode))
                        <label class="brand-filter-link catalog-sidebar-checkbox text-gray-90 mb-0">
                            <input type="checkbox" data-catalog-filter="brand_ids" value="{{ $brandItem->id }}"
                                @checked(in_array((int) $brandItem->id, $selectedBrandIds, true))>
                            {{ $brandItem->name }}
                            <span class="text-gray-25 font-size-12 font-weight-normal">
                                ({{ $brandItem->products_count }})
                            </span>
                        </label>
                    @else
                        <a href="{{ route('brand', $brandItem->slug) }}"
                            class="brand-filter-link text-gray-90 hover-on-primary {{ $activeBrandId == $brandItem->id ? 'active' : '' }}">
                            {{ $brandItem->name }}
                            <span class="text-gray-25 font-size-12 font-weight-normal">
                                ({{ $brandItem->products_count }})
                            </span>
                        </a>
                    @endif
                </div>
            @endforeach
            <!-- End First 5 Brands -->


            @if ($brands->count() > 7)

                <!-- Remaining Brands -->
                <div class="collapse {{ $hiddenBrandSelected ? 'show' : '' }}" id="collapseBrand">

                    @foreach ($brands->skip(7) as $brandItem)
                        <div class="form-group d-flex align-items-center justify-content-between mb-2 pb-1">
                            @if (!empty($catalogMode))
                                <label class="brand-filter-link catalog-sidebar-checkbox text-gray-90 mb-0">
                                    <input type="checkbox" data-catalog-filter="brand_ids" value="{{ $brandItem->id }}"
                                        @checked(in_array((int) $brandItem->id, $selectedBrandIds, true))>
                                    {{ $brandItem->name }}
                                    <span class="text-gray-25 font-size-12 font-weight-normal">
                                        ({{ $brandItem->products_count }})
                                    </span>
                                </label>
                            @else
                                <a href="{{ route('brand', $brandItem->slug) }}"
                                    class="brand-filter-link text-gray-90 hover-on-primary {{ $activeBrandId == $brandItem->id ? 'active' : '' }}">
                                    {{ $brandItem->name }}
                                    <span class="text-gray-25 font-size-12 font-weight-normal">
                                        ({{ $brandItem->products_count }})
                                    </span>
                                </a>
                            @endif
                        </div>
                    @endforeach

                </div>
                <!-- End Remaining Brands -->


                <!-- Show More / Less -->
                <a class="link link-collapse small font-size-13 text-gray-27 d-inline-flex mt-2" data-toggle="collapse"
                    href="#collapseBrand" role="button" aria-expanded="false" aria-controls="collapseBrand">

                    <span class="link__icon text-gray-27 bg-white">
                        <span class="link__icon-inner">+</span>
                    </span>

                    <span class="link-collapse__default">Show more</span>
                    <span class="link-collapse__active">Show less</span>
                </a>
                <!-- End Show More / Less -->

            @endif

        </div>

        @unless (request()->routeIs('reviews.index'))
            @php
                $priceRangeMax = max(
                    (float) ($priceMax ?? 10000),
                    (float) ($filters['max_price'] ?? request('max_price', $priceMax ?? 10000)),
                    1000,
                );
                $selectedMinPrice = !empty($catalogMode)
                    ? ($filters['min_price'] ?? 0)
                    : request('min_price', 0);
                $selectedMaxPrice = !empty($catalogMode)
                    ? ($filters['max_price'] ?? $priceRangeMax)
                    : request('max_price', $priceRangeMax);
                $priceFilterIsActive = !empty($catalogMode)
                    && ($filters['min_price'] !== null || $filters['max_price'] !== null);
            @endphp
            <section class="category-price-filter" aria-labelledby="category-price-filter-title">
                <div class="category-price-filter__heading">
                    <span class="category-price-filter__icon" aria-hidden="true">
                        <i class="fas fa-tag"></i>
                    </span>
                    <div>
                        <h4 id="category-price-filter-title">Price range</h4>
                        <p>Choose your budget</p>
                    </div>
                </div>

                <form method="get" action="{{ !empty($catalogMode) ? route('products') : request()->url() }}"
                    class="category-price-filter__form"
                    @if (!empty($catalogMode)) data-catalog-price-filter data-price-active="{{ $priceFilterIsActive ? '1' : '0' }}" @endif>
                    @if (empty($catalogMode) && request()->filled('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif
                    <input type="hidden" name="min_price" value="{{ $selectedMinPrice }}">
                    <input type="hidden" name="max_price" value="{{ $selectedMaxPrice }}">

                    <input class="js-range-slider" type="text"
                        data-type="double"
                        data-grid="false"
                        data-hide-from-to="true"
                        data-prefix="৳"
                        data-min="0"
                        data-max="{{ $priceRangeMax }}"
                        data-from="{{ $selectedMinPrice }}"
                        data-to="{{ $selectedMaxPrice }}"
                        aria-label="Select minimum and maximum product prices">

                    <div class="category-price-filter__values" aria-live="polite">
                        <div>
                            <span>Minimum</span>
                            <strong>৳<span data-price-min-label>{{ number_format((float) $selectedMinPrice) }}</span></strong>
                        </div>
                        <span class="category-price-filter__separator" aria-hidden="true">–</span>
                        <div>
                            <span>Maximum</span>
                            <strong>৳<span data-price-max-label>{{ number_format((float) $selectedMaxPrice) }}</span></strong>
                        </div>
                    </div>

                    <div class="category-price-filter__actions">
                        <button type="{{ !empty($catalogMode) ? 'button' : 'submit' }}"
                            class="category-price-filter__apply"
                            @if (!empty($catalogMode)) data-apply-catalog-price @endif>
                            Apply filter
                        </button>
                        @if (empty($catalogMode) && (request()->filled('min_price') || request()->filled('max_price')))
                            <a class="category-price-filter__reset" href="{{ request()->url() }}">Reset</a>
                        @endif
                    </div>
                </form>
            </section>
        @endunless
    </div>
    </aside>
</div>

@unless (request()->routeIs('reviews.index'))
    @push('header_script')
        <link rel="stylesheet" href="{{ asset('frontend/assets/vendor/ion-rangeslider/css/ion.rangeSlider.css') }}">
    @endpush
@endunless

@push('footer_script')
    @unless (request()->routeIs('reviews.index'))
        <script src="{{ asset('frontend/assets/vendor/ion-rangeslider/js/ion.rangeSlider.min.js') }}"></script>
        <script>
            $(function() {
                $('.category-price-filter .js-range-slider').each(function() {
                    const slider = $(this);
                    const form = slider.closest('form');
                    const minInput = form.find('[name="min_price"]');
                    const maxInput = form.find('[name="max_price"]');
                    const minLabel = form.find('[data-price-min-label]');
                    const maxLabel = form.find('[data-price-max-label]');

                    function updatePriceRange(data) {
                        minInput.val(data.from);
                        maxInput.val(data.to);
                        minLabel.text(Number(data.from).toLocaleString());
                        maxLabel.text(Number(data.to).toLocaleString());
                    }

                    slider.ionRangeSlider({
                        onStart: updatePriceRange,
                        onChange: updatePriceRange
                    });
                });
            });
        </script>
    @endunless
    <script>
        (function () {
            document.querySelectorAll('.category-sidebar').forEach(function (sidebar) {
                const openButton = sidebar.querySelector('[data-sidebar-open]');
                const panel = sidebar.querySelector('.category-sidebar__panel');
                const closeButtons = sidebar.querySelectorAll('[data-sidebar-close]');
                const closeButton = sidebar.querySelector('.category-sidebar__close');

                if (!openButton || !panel || !closeButton) {
                    return;
                }

                function setOpen(isOpen) {
                    sidebar.classList.toggle('is-open', isOpen);
                    openButton.setAttribute('aria-expanded', String(isOpen));
                    document.body.classList.toggle('category-sidebar-open', isOpen);

                    if (isOpen) {
                        closeButton.focus();
                    } else {
                        openButton.focus();
                    }
                }

                openButton.addEventListener('click', function () {
                    setOpen(true);
                });

                closeButtons.forEach(function (button) {
                    button.addEventListener('click', function () {
                        setOpen(false);
                    });
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape' && sidebar.classList.contains('is-open')) {
                        setOpen(false);
                    }
                });
            });
        })();
    </script>
@endpush
