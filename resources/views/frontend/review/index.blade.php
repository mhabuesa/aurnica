@extends('frontend.layouts.app')
@section('title', 'Customer Reviews')

@push('header_script')
    <style>
        .reviews-page-heading {
            margin-bottom: 20px;
            border-bottom: 1px solid #e8e8e8;
            padding-bottom: 12px;
        }

        .reviews-page-heading h1 {
            margin-bottom: 0;
            color: #252525;
            font-size: 28px;
            font-weight: 700;
        }

        .review-list-card {
            height: 100%;
            border: 1px solid #e5e5e5;
            border-top: 3px solid #ed3b55;
            border-radius: 3px;
            background: #fff;
            padding: 18px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .06);
        }

        .review-list-card__header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px solid #eee;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .review-list-card__customer {
            display: flex;
            min-width: 0;
            align-items: center;
            gap: 10px;
        }

        .review-list-card__avatar {
            display: inline-flex;
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            align-items: center;
            justify-content: center;
            border: 1px solid #c9c9c9;
            border-radius: 50%;
            color: #8b8b8b;
            font-size: 20px;
        }

        .review-list-card__name {
            color: #272727;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.25;
        }

        .review-list-card__stars {
            margin-top: 3px;
            color: #f4a900;
            font-size: 14px;
            letter-spacing: 1px;
        }

        .review-list-card__details {
            flex: 0 0 auto;
            text-align: right;
        }

        .review-list-card__date {
            display: block;
            margin-bottom: 5px;
            color: #777;
            font-size: 13px;
        }

        .review-list-card__source {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border-radius: 12px;
            background: #edf4ff;
            padding: 3px 9px;
            color: #2874c8;
            font-size: 12px;
            white-space: nowrap;
        }

        .review-list-card__source .fa-facebook-f,
        .review-list-card__source .fa-facebook {
            color: #1877f2;
        }

        .review-list-card__source .fa-linkedin-in,
        .review-list-card__source .fa-linkedin {
            color: #0a66c2;
        }

        .review-list-card__source .fa-tiktok {
            color: #111;
        }

        .review-list-card__verified {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 6px;
            color: #23ad5b;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .review-list-card__text {
            margin: 0 0 14px;
            border-left: 3px solid #f2a4af;
            background: #fff7f8;
            padding: 12px 16px;
            color: #343434;
            line-height: 1.65;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .review-list-card__proof {
            display: block;
            max-width: 140px;
            max-height: 120px;
            margin-bottom: 12px;
            border: 1px solid #eee;
            object-fit: contain;
        }

        .reviewed-products-toggle {
            border: 0;
            background: transparent;
            padding: 0;
            color: #df334b;
            font-size: 14px;
            font-weight: 700;
            text-decoration: underline;
        }

        .reviewed-products-list {
            display: grid;
            gap: 8px;
            border: 1px solid #e7e7e7;
            border-radius: 4px;
            background: #f8f8f8;
            padding: 10px;
        }

        .reviewed-product-link {
            display: flex;
            min-height: 70px;
            align-items: center;
            gap: 12px;
            border: 1px solid #e5e5e5;
            background: #fff;
            padding: 8px;
            color: #333;
            font-weight: 600;
            text-decoration: none;
        }

        .reviewed-product-link:hover {
            color: #df334b;
        }

        .reviewed-product-link img {
            width: 54px;
            height: 54px;
            flex: 0 0 54px;
            object-fit: contain;
        }

        .reviews-feed-loader {
            padding: 28px 0;
            color: #777;
        }

        .reviews-feed-spinner {
            display: inline-block;
            width: 30px;
            height: 30px;
            margin-right: 8px;
            border: 3px solid #eee;
            border-top-color: #df334b;
            border-radius: 50%;
            animation: reviews-spin .75s linear infinite;
            vertical-align: middle;
        }

        @keyframes reviews-spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 767.98px) {
            .reviews-page-heading h1 {
                font-size: 23px;
            }

            .review-list-card {
                padding: 14px;
            }

            .review-list-card__header {
                gap: 6px;
            }

            .review-list-card__name {
                font-size: 14px;
            }

            .review-list-card__date {
                font-size: 11px;
            }

            .review-list-card__verified {
                font-size: 12px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <div class="row mb-8">
            @include('frontend.category.partials.sidebar')

            <main class="col-xl-9 col-wd-9gdot5">
                <div class="reviews-page-heading">
                    <h1>Beautiegen Customers Reviews</h1>
                </div>

                @if ($reviews->isEmpty())
                    <div class="py-5 text-center text-muted">
                        No customer reviews are available yet.
                    </div>
                @else
                    <div class="reviews-feed" data-infinite-review-feed
                        data-feed-url="{{ route('reviews.index') }}"
                        data-next-page="{{ $reviews->currentPage() + 1 }}"
                        data-has-more="{{ $reviews->hasMorePages() ? '1' : '0' }}">
                        <div class="row" id="reviews-list">
                            @include('frontend.review.partials.cards', ['reviews' => $reviews])
                        </div>

                        <div class="text-center" aria-live="polite">
                            <div class="reviews-feed-loader d-none" data-review-loader>
                                <span class="reviews-feed-spinner" aria-hidden="true"></span>
                                Loading more reviews...
                            </div>
                            <div class="d-none py-3 text-danger" data-review-error role="alert">
                                Could not load more reviews.
                                <button type="button" class="btn btn-link p-0" data-review-retry>Try again</button>
                            </div>
                            <p class="d-none py-3 text-muted" data-review-end>You've reached the end of the reviews.</p>
                            <div data-review-sentinel aria-hidden="true"></div>
                        </div>
                    </div>
                @endif
            </main>
        </div>
    </div>
@endsection

@push('footer_script')
    <script>
        (function() {
            document.querySelectorAll('[data-infinite-review-feed]').forEach(function(feed) {
                const reviewList = feed.querySelector('#reviews-list');
                const sentinel = feed.querySelector('[data-review-sentinel]');
                const loader = feed.querySelector('[data-review-loader]');
                const errorMessage = feed.querySelector('[data-review-error]');
                const retryButton = feed.querySelector('[data-review-retry]');
                const endMessage = feed.querySelector('[data-review-end]');

                if (!reviewList || !sentinel || !loader || !errorMessage || !retryButton || !endMessage) {
                    console.error('Infinite review feed is missing required elements.');
                    return;
                }

                let nextPage = Number(feed.dataset.nextPage);
                let hasMore = feed.dataset.hasMore === '1';
                let isLoading = false;
                let observer;

                async function loadMoreReviews() {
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
                            throw new Error('Review request failed with status ' + response.status);
                        }

                        const result = await response.json();
                        if (typeof result.html !== 'string' || typeof result.hasMore !== 'boolean') {
                            throw new Error('The review response has an invalid format.');
                        }

                        reviewList.insertAdjacentHTML('beforeend', result.html);
                        nextPage += 1;
                        hasMore = result.hasMore;

                        if (!hasMore) {
                            observer.disconnect();
                            endMessage.classList.remove('d-none');
                        }
                    } catch (error) {
                        console.error('Unable to load more reviews.', error);
                        errorMessage.classList.remove('d-none');
                        observer.unobserve(sentinel);
                    } finally {
                        isLoading = false;
                        loader.classList.add('d-none');
                    }
                }

                observer = new IntersectionObserver(function(entries) {
                    if (entries.some(function(entry) {
                            return entry.isIntersecting;
                        })) {
                        loadMoreReviews();
                    }
                }, {
                    rootMargin: '250px',
                });

                if (hasMore) {
                    observer.observe(sentinel);
                } else {
                    endMessage.classList.remove('d-none');
                }

                retryButton.addEventListener('click', function() {
                    errorMessage.classList.add('d-none');
                    observer.observe(sentinel);
                    loadMoreReviews();
                });
            });

            $(document).on('shown.bs.collapse', '.reviewed-products-panel', function() {
                const toggle = document.querySelector('[aria-controls="' + this.id + '"]');
                if (toggle) {
                    toggle.innerHTML = 'Hide reviewed products <i class="fas fa-chevron-up ml-1" aria-hidden="true"></i>';
                }
            });

            $(document).on('hidden.bs.collapse', '.reviewed-products-panel', function() {
                const toggle = document.querySelector('[aria-controls="' + this.id + '"]');
                if (toggle) {
                    toggle.innerHTML = 'See reviewed products <i class="fas fa-chevron-down ml-1" aria-hidden="true"></i>';
                }
            });
        })();
    </script>
@endpush
