<script>
    (function () {
        document.querySelectorAll('[data-infinite-product-feed]').forEach(function (feed) {
            const productList = feed.querySelector('#product-list, .products-group');
            const sentinel = feed.querySelector('[data-feed-sentinel]');
            const loader = feed.querySelector('[data-feed-loader]');
            const errorMessage = feed.querySelector('[data-feed-error]');
            const retryButton = feed.querySelector('[data-feed-retry]');
            const endMessage = feed.querySelector('[data-feed-end]');
            const catalogResults = feed.querySelector('[data-catalog-results]');
            const filterLoader = feed.querySelector('[data-catalog-filter-loader]');
            const filterError = feed.querySelector('[data-catalog-filter-error]');
            const filterRetryButton = feed.querySelector('[data-catalog-filter-retry]');
            const emptyMessage = feed.querySelector('[data-catalog-empty]');
            const isCatalog = Boolean(catalogResults && filterLoader && filterError && emptyMessage);
            const catalogRoot = isCatalog ? feed.closest('.container') : null;

            if (!productList || !sentinel || !loader || !errorMessage || !retryButton || !endMessage) {
                console.error('Infinite product feed is missing required elements.');
                return;
            }

            let nextPage = Number(feed.dataset.nextPage);
            let hasMore = feed.dataset.hasMore === '1';
            let isLoading = false;
            let isFilterLoading = false;
            let filterVersion = 0;
            let appendController = null;
            let filterController = null;
            let observer;

            function currentFilterParams() {
                const params = new URLSearchParams();

                if (!isCatalog) {
                    return params;
                }

                if (feed.dataset.searchQuery) {
                    params.set('q', feed.dataset.searchQuery);
                }

                catalogRoot.querySelectorAll('[data-catalog-filter]:checked').forEach(function (input) {
                    params.append(input.dataset.catalogFilter + '[]', input.value);
                });

                const priceForm = catalogRoot.querySelector('[data-catalog-price-filter]');
                if (priceForm && priceForm.dataset.priceActive === '1') {
                    params.set('min_price', priceForm.querySelector('[name="min_price"]').value);
                    params.set('max_price', priceForm.querySelector('[name="max_price"]').value);
                }

                const sort = catalogRoot.querySelector('[data-catalog-sort]');
                if (sort && sort.value) {
                    params.set('sort', sort.value);
                }

                return params;
            }

            function productsUrl(page) {
                const url = new URL(feed.dataset.feedUrl, window.location.origin);

                if (!isCatalog) {
                    if (page) {
                        url.searchParams.set('page', page);
                    }
                    return url;
                }

                const params = currentFilterParams();

                if (page) {
                    params.set('page', page);
                }

                url.search = params.toString();
                return url;
            }

            function updateAddressBar() {
                const url = productsUrl();
                window.history.replaceState({}, '', url.pathname + url.search);
            }

            function clearCatalogSearchTerm() {
                if (!feed.dataset.searchQuery) {
                    return;
                }

                feed.dataset.searchQuery = '';
                document.querySelectorAll('[data-product-search-input]').forEach(function (input) {
                    input.value = '';
                });

                const title = catalogRoot.querySelector('[data-catalog-title]');
                if (title) {
                    title.textContent = title.dataset.defaultTitle || 'Shop';

                    const documentTitle = document.querySelector('title');
                    if (documentTitle) {
                        const suffix = documentTitle.textContent.match(/ \| .+$/);
                        documentTitle.textContent = title.textContent + (suffix ? suffix[0] : '');
                    }
                }

                const breadcrumb = catalogRoot.querySelector('[data-catalog-search-breadcrumb]');
                if (breadcrumb) {
                    breadcrumb.textContent = breadcrumb.dataset.defaultLabel || 'Shop';
                }

                updateAddressBar();
            }

            async function loadMoreProducts() {
                if (!hasMore || isLoading || isFilterLoading) {
                    return;
                }

                const requestVersion = filterVersion;
                appendController = new AbortController();
                isLoading = true;
                loader.classList.remove('d-none');
                errorMessage.classList.add('d-none');

                try {
                    const response = await fetch(productsUrl(nextPage).toString(), {
                        signal: appendController.signal,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                    });

                    if (!response.ok) {
                        throw new Error('Product request failed with status ' + response.status);
                    }

                    const result = await response.json();
                    if (typeof result.html !== 'string' || typeof result.hasMore !== 'boolean') {
                        throw new Error('The product response has an invalid format.');
                    }

                    if (requestVersion !== filterVersion) {
                        return;
                    }

                    productList.insertAdjacentHTML('beforeend', result.html);
                    nextPage += 1;
                    hasMore = result.hasMore;
                    feed.dataset.hasMore = hasMore ? '1' : '0';

                    if (!hasMore) {
                        observer.unobserve(sentinel);
                        endMessage.classList.remove('d-none');
                    }
                } catch (error) {
                    if (error.name !== 'AbortError' && requestVersion === filterVersion) {
                        console.error('Unable to load more products.', error);
                        errorMessage.classList.remove('d-none');
                        observer.unobserve(sentinel);
                    }
                } finally {
                    if (requestVersion === filterVersion) {
                        isLoading = false;
                        loader.classList.add('d-none');
                    }
                }
            }

            async function refreshCatalogProducts() {
                if (!isCatalog) {
                    return;
                }

                filterVersion += 1;
                const requestVersion = filterVersion;

                if (appendController) {
                    appendController.abort();
                }
                if (filterController) {
                    filterController.abort();
                }

                isLoading = false;
                isFilterLoading = true;
                loader.classList.add('d-none');
                errorMessage.classList.add('d-none');
                filterError.classList.add('d-none');
                filterLoader.classList.remove('d-none');
                catalogResults.setAttribute('aria-busy', 'true');
                filterController = new AbortController();

                try {
                    const response = await fetch(productsUrl().toString(), {
                        signal: filterController.signal,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                    });

                    if (!response.ok) {
                        throw new Error('Product request failed with status ' + response.status);
                    }

                    const result = await response.json();
                    if (typeof result.html !== 'string' || typeof result.hasMore !== 'boolean') {
                        throw new Error('The product response has an invalid format.');
                    }

                    if (requestVersion !== filterVersion) {
                        return;
                    }

                    productList.innerHTML = result.html;
                    nextPage = 2;
                    hasMore = result.hasMore;
                    feed.dataset.nextPage = String(nextPage);
                    feed.dataset.hasMore = hasMore ? '1' : '0';
                    emptyMessage.classList.toggle('d-none', result.html.trim() !== '');
                    endMessage.classList.toggle('d-none', hasMore || result.html.trim() === '');
                    updateAddressBar();

                    if (hasMore) {
                        observer.observe(sentinel);
                    } else {
                        observer.unobserve(sentinel);
                    }
                } catch (error) {
                    if (error.name !== 'AbortError' && requestVersion === filterVersion) {
                        console.error('Unable to update catalog products.', error);
                        filterError.classList.remove('d-none');
                    }
                } finally {
                    if (requestVersion === filterVersion) {
                        isFilterLoading = false;
                        filterLoader.classList.add('d-none');
                        catalogResults.removeAttribute('aria-busy');
                    }
                }
            }

            observer = new IntersectionObserver(function (entries) {
                if (entries.some(function (entry) {
                    return entry.isIntersecting;
                })) {
                    loadMoreProducts();
                }
            }, {
                rootMargin: '250px',
            });

            if (hasMore) {
                observer.observe(sentinel);
            }

            retryButton.addEventListener('click', function () {
                errorMessage.classList.add('d-none');
                observer.observe(sentinel);
                loadMoreProducts();
            });

            if (!isCatalog) {
                return;
            }

            catalogRoot.querySelectorAll('[data-catalog-filter]').forEach(function (input) {
                input.addEventListener('change', function () {
                    clearCatalogSearchTerm();
                    refreshCatalogProducts();
                });
            });

            const sort = catalogRoot.querySelector('[data-catalog-sort]');
            if (sort) {
                sort.addEventListener('change', refreshCatalogProducts);
            }

            const applyPriceButton = catalogRoot.querySelector('[data-apply-catalog-price]');
            const priceForm = catalogRoot.querySelector('[data-catalog-price-filter]');
            if (applyPriceButton && priceForm) {
                applyPriceButton.addEventListener('click', function () {
                    priceForm.dataset.priceActive = '1';
                    clearCatalogSearchTerm();
                    refreshCatalogProducts();
                });
            }

            catalogRoot.querySelectorAll('[data-reset-catalog-filters]').forEach(function (button) {
                button.addEventListener('click', function () {
                    catalogRoot.querySelectorAll('[data-catalog-filter]:checked').forEach(function (input) {
                        input.checked = false;
                    });

                    if (sort) {
                        sort.value = '';
                        if (window.jQuery && jQuery.fn.selectpicker) {
                            jQuery(sort).selectpicker('refresh');
                        }
                    }

                    if (priceForm) {
                        const maxPrice = priceForm.querySelector('[name="max_price"]');
                        const maxValue = priceForm.querySelector('.js-range-slider').dataset.max;
                        priceForm.dataset.priceActive = '0';
                        priceForm.querySelector('[name="min_price"]').value = '0';
                        maxPrice.value = maxValue;

                        const slider = window.jQuery
                            ? jQuery(priceForm).find('.js-range-slider').data('ionRangeSlider')
                            : null;
                        if (slider) {
                            slider.update({ from: 0, to: Number(maxValue) });
                        }
                        priceForm.querySelector('[data-price-min-label]').textContent = '0';
                        priceForm.querySelector('[data-price-max-label]').textContent =
                            Number(maxValue).toLocaleString();
                    }

                    refreshCatalogProducts();
                });
            });

            if (filterRetryButton) {
                filterRetryButton.addEventListener('click', refreshCatalogProducts);
            }
        });
    })();
</script>
