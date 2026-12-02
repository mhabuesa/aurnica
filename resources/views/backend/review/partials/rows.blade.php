
@forelse ($reviews as $review)
    @php
        $customerName = $review->customer_name ?: ($review->customer?->name ?? 'Customer');
        $productName = $review->product_names ?: 'General review';
        $source = strtolower($review->source ?: 'website');
        $sourceName = [
            'facebook' => 'Facebook',
            'linkedin' => 'LinkedIn',
            'twitter' => 'Twitter',
            'tiktok' => 'TikTok',
            'website' => 'Website',
        ][$source] ?? ucfirst($source);
    @endphp
    <tr class="review-row" tabindex="0" aria-label="Open review details for {{ $customerName }}"
        aria-haspopup="dialog" aria-controls="one-inbox-message"
        data-id="{{ $review->id }}"
        data-product="{{ $productName }}"
        data-customer="{{ $customerName }}"
        data-review-image="{{ $review->image ? asset($review->image) : '' }}"
        data-source="{{ $sourceName }}"
        data-date="{{ $review->created_at?->format('M d, Y') }}"
        data-review="{{ $review->review }}"
        data-rating="{{ $review->rating }}">
        <td>
            <div class="d-flex align-items-center">
                @if ($review->image)
                    <img src="{{ asset($review->image) }}" alt="Review proof image"
                        class="rounded border me-2" width="48" height="48" loading="lazy"
                        style="object-fit: cover;">
                @endif
                <div class="min-width-0">
                    <div class="fw-semibold">{{ $customerName }}</div>
                    <span class="d-block text-muted">
                        {{ \Illuminate\Support\Str::limit($review->review, 65) }}
                    </span>
                </div>
            </div>
        </td>
        <td>{{ $productName }}</td>
        <td>{{ $sourceName }}</td>
        <td>
            <span class="text-warning" aria-label="{{ $review->rating }} out of 5 stars">
                @for ($star = 1; $star <= 5; $star++)
                    <i class="{{ $star <= $review->rating ? 'fas' : 'far' }} fa-star"></i>
                @endfor
            </span>
        </td>
        <td>{{ $review->created_at?->format('M d, Y') }}</td>
        <td class="text-end text-nowrap">
            @if ((string) $review->status === '0')
                <button type="button" class="btn btn-sm btn-success approve-review-btn"
                    data-id="{{ $review->id }}" aria-label="Approve review">
                    <i class="fa fa-check" aria-hidden="true"></i>
                </button>
            @endif
            <button type="button" class="btn btn-sm btn-alt-secondary" aria-label="View review">
                <i class="fa fa-eye" aria-hidden="true"></i>
            </button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="text-center py-5 text-muted">No reviews found.</td>
    </tr>
@endforelse
