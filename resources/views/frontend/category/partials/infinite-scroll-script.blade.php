<script>
    (function () {
        document.querySelectorAll('[data-infinite-product-feed]').forEach(function (feed) {
            const productList = feed.querySelector('#product-list, .products-group');
            const sentinel = feed.querySelector('[data-feed-sentinel]');
            const loader = feed.querySelector('[data-feed-loader]');
            const errorMessage = feed.querySelector('[data-feed-error]');
            const retryButton = feed.querySelector('[data-feed-retry]');
            const endMessage = feed.querySelector('[data-feed-end]');

            if (!productList || !sentinel || !loader || !errorMessage || !retryButton || !endMessage) {
                console.error('Infinite product feed is missing required elements.');
                return;
            }

            let nextPage = Number(feed.dataset.nextPage);
            let hasMore = feed.dataset.hasMore === '1';
            let isLoading = false;
            let observer;

            async function loadMoreProducts() {
                if (!hasMore || isLoading) {
                    return;
                }

                isLoading = true;
                loader.classList.remove('d-none');
                errorMessage.classList.add('d-none');

                const url = new URL(feed.dataset.feedUrl, window.location.origin);
                url.searchParams.set('page', nextPage);

                try {
                    const response = await fetch(url.toString(), {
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

                    productList.insertAdjacentHTML('beforeend', result.html);
                    nextPage += 1;
                    hasMore = result.hasMore;

                    if (!hasMore) {
                        observer.disconnect();
                        endMessage.classList.remove('d-none');
                    }
                } catch (error) {
                    console.error('Unable to load more products.', error);
                    errorMessage.classList.remove('d-none');
                    observer.unobserve(sentinel);
                } finally {
                    isLoading = false;
                    loader.classList.add('d-none');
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
        });
    })();
</script>
