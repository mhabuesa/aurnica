<div>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h3 class="font-size-20 mb-2 mb-md-0">Customer Reviews</h3>

        @if (auth('customer')->user())
            <button type="button" class="btn btn-primary-dark btn-wide" data-toggle="collapse"
                data-target="#reviewFormCollapse-{{ $product->id }}" aria-expanded="false"
                aria-controls="reviewFormCollapse-{{ $product->id }}">
                Write a review
            </button>
        @else
            <button type="button" class="btn btn-primary-dark btn-wide" data-toggle="collapse"
                data-target="#reviewLoginPrompt-{{ $product->id }}" aria-expanded="false"
                aria-controls="reviewLoginPrompt-{{ $product->id }}">
                Write a review
            </button>
        @endif
    </div>

    @if (auth('customer')->user())
        <div class="collapse mb-5" id="reviewFormCollapse-{{ $product->id }}">
            <div class="border rounded p-4">
                <h3 class="font-size-18 mb-4">Add a review</h3>

                <form class="js-validate" method="POST" action="{{ route('review.store') }}">
                    @csrf

                    <div class="row align-items-center mb-4">
                        <div class="col-md-4 col-lg-3">
                            <label for="rating" class="form-label mb-0">Your rating</label>
                        </div>
                        <div class="col-md-8 col-lg-9">
                            <input type="hidden" name="rating" id="rating" value="1">
                            <div class="review-stars text-warning text-ls-n2 font-size-16" id="reviewStars">
                                <small class="fa-star star fas" data-rating="1"></small>
                                <small class="far fa-star text-muted star" data-rating="2"></small>
                                <small class="far fa-star text-muted star" data-rating="3"></small>
                                <small class="far fa-star text-muted star" data-rating="4"></small>
                                <small class="far fa-star text-muted star" data-rating="5"></small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-4 col-lg-3">
                            <label for="descriptionTextarea" class="form-label">Your review</label>
                        </div>
                        <div class="col-md-8 col-lg-9">
                            <textarea class="form-control" rows="3" id="descriptionTextarea" name="review"
                                placeholder="Write your review..." required maxlength="1000"></textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-4 col-lg-3">
                            <label class="form-label">Name</label>
                        </div>
                        <div class="col-md-8 col-lg-9">
                            <p class="form-label mb-0">{{ auth('customer')->user()->name }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="offset-md-4 offset-lg-3 col-auto">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn btn-primary-dark btn-wide transition-3d-hover">
                                Submit review
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="collapse mb-5" id="reviewLoginPrompt-{{ $product->id }}">
            <div class="alert alert-info mb-0">
                Please <a href="{{ route('customer.login') }}">log in</a> before writing a review.
            </div>
        </div>
    @endif

    <div class="mb-4">
        <h3 class="font-size-18 mb-2">
            Based on <span id="totalReviews">0</span> approved reviews
        </h3>
        <div class="d-flex align-items-center">
            <h2 class="font-size-30 font-weight-bold text-lh-1 mb-0 mr-2" id="averageRating">0.0</h2>
            <span class="text-muted">overall rating</span>
        </div>
    </div>

    <ul class="list-unstyled row mb-4">
        @for ($star = 5; $star >= 1; $star--)
            <li class="col-12 col-md-6 py-1">
                <div class="row align-items-center mx-gutters-2 font-size-1">
                    <div class="col-auto">
                        <div class="text-warning text-ls-n2 font-size-16" style="width: 80px;">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $star)
                                    <small class="fas fa-star"></small>
                                @else
                                    <small class="far fa-star text-muted"></small>
                                @endif
                            @endfor
                        </div>
                    </div>
                    <div class="col">
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar rating-progress" id="ratingProgress{{ $star }}"
                                role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0"
                                aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div class="col-auto text-right">
                        <span id="ratingCount{{ $star }}" class="text-muted">0</span>
                    </div>
                </div>
            </li>
        @endfor
    </ul>

    <div id="reviewList">
        <p id="reviewLoading" class="text-muted text-center">Loading reviews...</p>
    </div>

    <div class="text-center mt-4" id="loadMoreWrapper" style="display: none;">
        <button type="button" id="loadMoreReviews" class="btn btn-primary-dark btn-wide">
            <span class="load-more-text">Load More</span>
            <span class="load-more-loading d-none">
                <span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                Loading...
            </span>
        </button>
    </div>
</div>
