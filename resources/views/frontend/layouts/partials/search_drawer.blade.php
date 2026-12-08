{{-- Search Drawer Overlay --}}
<div id="searchDrawerOverlay" class="search-drawer-overlay u-sidebar"></div>

{{-- Search Drawer --}}
<aside id="searchDrawer" class="search-drawer">

    <div class="search-drawer-header">
        <h5 class="mb-0">Search Products</h5>

        <button type="button" id="closeSearchDrawer" class="search-drawer-close">
            <i class="fas fa-times"></i>
        </button>
    </div>

    {{-- Search Form --}}

    {{-- Search Form --}}
    <form action="{{ route('products') }}" method="GET" class="search-drawer-form product-search-form">

        <label for="searchDrawerInput" class="search-input-label">
            What are you looking for?
        </label>

        <div class="product-search-field">
            <div class="search-input-wrapper">

                <i class="fas fa-search search-input-icon"></i>

                <input type="text" name="q" id="searchDrawerInput" class="search-drawer-input"
                    placeholder="Search products..." value="{{ request('q') }}" autocomplete="off" required
                    aria-autocomplete="list" aria-controls="mobileProductSearchSuggestions" aria-expanded="false"
                    data-product-search-input data-suggestions-url="{{ route('search.product.ajax') }}">

                <button type="submit" class="search-submit-btn">
                    Search
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>

            <div id="mobileProductSearchSuggestions" class="product-search-suggestions" data-product-search-suggestions
                role="listbox" aria-label="Product suggestions" hidden></div>
        </div>

        <small class="search-input-hint">
            Find your favorite Sunnah products easily.
        </small>

    </form>


    {{-- Featured Products --}}
    <div class="search-drawer-content">

        <h6 class="search-section-title">Featured Products</h6>

        <div class="row g-3">

            @forelse(($featuredProducts->take(4) ?? collect()) as $product)
                <div class="col-4 p-1">
                    <a href="{{ route('product', $product->slug) }}" class="search-featured-product border rounded p-1">

                        <div class="search-product-image">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" loading="lazy">
                        </div>

                        <div class="search-product-info">
                            <h6 class="text-center">{{ Str::limit($product->name, 15) }}</h6>

                            @php
                                $currentPrice = productPrice($product->id);
                                $previousPrice = previousPrice($product->id);
                                $stock = productStock($product->id);
                            @endphp

                            <div
                                class="product-price-custom text-black d-flex align-items-center justify-content-between">
                                @if ($currentPrice < $previousPrice)
                                    <del class="text-gray-100 font-size-12">৳ {{ $previousPrice }}</del>
                                @endif
                                <span class="text-gray-100 font-size-12 font-weight-bold">৳ {{ $currentPrice }}</span>
                            </div>
                        </div>

                    </a>
                </div>

            @empty

                <div class="col-12 text-center py-4">
                    <p class="text-muted mb-0">
                        No featured products available.
                    </p>
                </div>
            @endforelse

        </div>
    </div>

</aside>

@push('footer_script')
    <script>
        (function() {
            document.querySelectorAll('[data-product-search-input]').forEach(function(input) {
                const field = input.closest('.product-search-field');
                const suggestions = field.querySelector('[data-product-search-suggestions]');
                let debounceTimer;
                let requestController;
                let requestVersion = 0;

                function hideSuggestions() {
                    suggestions.hidden = true;
                    input.setAttribute('aria-expanded', 'false');
                }

                function showMessage(message) {
                    suggestions.replaceChildren();
                    const status = document.createElement('div');
                    status.className = 'product-search-message';
                    status.setAttribute('role', 'status');
                    status.textContent = message;
                    suggestions.appendChild(status);
                    suggestions.hidden = false;
                    input.setAttribute('aria-expanded', 'true');
                }

                function renderProducts(products) {
                    suggestions.replaceChildren();

                    if (products.length === 0) {
                        showMessage('No matching products found.');
                        return;
                    }

                    products.forEach(function(product) {
                        const link = document.createElement('a');
                        link.className = 'product-search-suggestion';
                        link.href = product.url;
                        link.setAttribute('role', 'option');

                        if (product.image) {
                            const image = document.createElement('img');
                            image.src = product.image;
                            image.alt = '';
                            image.loading = 'lazy';
                            link.appendChild(image);
                        }

                        const name = document.createElement('span');
                        name.textContent = product.name;
                        link.appendChild(name);
                        suggestions.appendChild(link);
                    });

                    suggestions.hidden = false;
                    input.setAttribute('aria-expanded', 'true');
                }

                input.addEventListener('input', function() {
                    window.clearTimeout(debounceTimer);
                    requestVersion += 1;

                    if (requestController) {
                        requestController.abort();
                    }

                    const query = input.value.trim();
                    if (query.length < 2) {
                        hideSuggestions();
                        return;
                    }

                    const currentVersion = requestVersion;
                    debounceTimer = window.setTimeout(async function() {
                        requestController = new AbortController();
                        showMessage('Searching...');

                        const url = new URL(input.dataset.suggestionsUrl, window.location
                            .origin);
                        url.searchParams.set('q', query);

                        try {
                            const response = await fetch(url.toString(), {
                                signal: requestController.signal,
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                },
                            });

                            if (!response.ok) {
                                throw new Error('Suggestion request failed with status ' +
                                    response.status);
                            }

                            const result = await response.json();
                            if (!Array.isArray(result.products)) {
                                throw new Error(
                                    'The suggestion response has an invalid format.');
                            }

                            if (currentVersion === requestVersion) {
                                renderProducts(result.products);
                            }
                        } catch (error) {
                            if (error.name !== 'AbortError' && currentVersion ===
                                requestVersion) {
                                console.error('Unable to load product suggestions.', error);
                                showMessage(
                                    'Suggestions are unavailable. Press Search to view results.'
                                    );
                            }
                        }
                    }, 250);
                });

                input.addEventListener('keydown', function(event) {
                    if (event.key === 'Escape' && !suggestions.hidden) {
                        hideSuggestions();
                    }
                });
            });

            document.addEventListener('click', function(event) {
                document.querySelectorAll('[data-product-search-input]').forEach(function(input) {
                    const field = input.closest('.product-search-field');
                    if (!field.contains(event.target)) {
                        const suggestions = field.querySelector('[data-product-search-suggestions]');
                        suggestions.hidden = true;
                        input.setAttribute('aria-expanded', 'false');
                    }
                });
            });
        })();
    </script>
@endpush
