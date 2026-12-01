<div class="mb-2">
    <a class="d-inline-flex align-items-center small font-size-15 text-lh-1"
        href="{{ route('product', $product->slug) }}#reviews">
        <span class="{{ $reviewCount > 0 ? 'text-warning' : 'text-muted' }} mr-2">
            @for ($star = 0; $star < 5; $star++)
                <small class="{{ $reviewCount > 0 ? 'fas fa-star' : 'far fa-star' }}"></small>
            @endfor
        </span>
        <span class="text-secondary font-size-13">({{ $reviewCount }})</span>
    </a>
</div>
