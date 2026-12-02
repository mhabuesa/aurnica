@foreach ($reviews as $review)
    @php
        $customerName = $review->customer_name ?: ($review->customer?->name ?? 'Customer');
        $source = strtolower(trim($review->source ?: 'website'));
        $sourceDetails = [
            'facebook' => ['Facebook', 'fa-brands fa-facebook-f'],
            'linkedin' => ['LinkedIn', 'fa-brands fa-linkedin-in'],
            'tiktok' => ['TikTok', 'fa-brands fa-tiktok'],
            'twitter' => ['Twitter', 'fa-brands fa-twitter'],
            'website' => ['Website', 'fa-solid fa-globe'],
        ];
        [$sourceLabel, $sourceIcon] = $sourceDetails[$source] ?? [ucfirst($source), 'fa-solid fa-globe'];
        $reviewedProducts = $review->reviewedProducts;
    @endphp

    <div class="col-12 col-md-6 mb-4">
        <article class="review-list-card">
            <div class="review-list-card__header">
                <div class="review-list-card__customer">
                    <span class="review-list-card__avatar" aria-hidden="true">
                        <i class="fa-regular fa-user"></i>
                    </span>
                    <div>
                        <div class="review-list-card__name">{{ $customerName }}</div>
                        <div class="review-list-card__stars" aria-label="{{ $review->rating }} out of 5 stars">
                            @for ($star = 1; $star <= 5; $star++)
                                <i class="fa-solid fa-star {{ $star <= $review->rating ? '' : 'text-muted' }}"></i>
                            @endfor
                        </div>
                    </div>
                </div>

                <div class="review-list-card__details">
                    <time class="review-list-card__date" datetime="{{ $review->created_at?->toDateString() }}">
                        {{ $review->created_at?->format('F d, Y') }}
                    </time>
                    <span class="review-list-card__source">
                        <i class="{{ $sourceIcon }}" aria-hidden="true"></i>
                        {{ $sourceLabel }}
                    </span>
                    <span class="review-list-card__verified">
                        <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                        Verified purchase
                    </span>
                </div>
            </div>

            <p class="review-list-card__text">{{ $review->review }}</p>

            @if ($review->image)
                <a href="{{ asset($review->image) }}" target="_blank" rel="noopener noreferrer">
                    <img class="review-list-card__proof" src="{{ asset($review->image) }}"
                        alt="Review proof image" loading="lazy">
                </a>
            @endif

            @if ($reviewedProducts->isNotEmpty())
                <div class="mt-1">
                    <button class="reviewed-products-toggle" type="button" data-toggle="collapse"
                        data-target="#reviewed-products-{{ $review->id }}"
                        aria-controls="reviewed-products-{{ $review->id }}" aria-expanded="false">
                        See reviewed products
                        <i class="fas fa-chevron-down ml-1" aria-hidden="true"></i>
                    </button>

                    <div class="collapse reviewed-products-panel mt-2" id="reviewed-products-{{ $review->id }}">
                        <div class="reviewed-products-list">
                            @foreach ($reviewedProducts as $product)
                                <a class="reviewed-product-link" href="{{ route('product', $product->slug) }}">
                                    @if ($product->image)
                                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}"
                                            loading="lazy">
                                    @endif
                                    <span>{{ $product->name }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </article>
    </div>
@endforeach
