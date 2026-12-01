@include('frontend.product.partials.rating', [
    'reviewCount' => $product->reviews_count ?? 0,
])

@php
    $currentPrice = productPrice($product->id);
    $previousPrice = previousPrice($product->id);
    $stock = productStock($product->id);
@endphp

<div class="product-price-custom text-black d-flex align-items-center justify-content-between">
    @if ($currentPrice < $previousPrice)
        <del class="text-gray-100 font-size-14">৳ {{ $previousPrice }}</del>
    @endif
    <span class="text-gray-100 font-size-15 font-weight-bold">৳ {{ $currentPrice }}</span>
</div>

<div class="product-cart-custom">
    @if ($stock > 0)
        <button type="button"
            class="btn btn-primary btn-sm text-white w-100 border-primary rounded transition-3d-hover py-2 ajax-add-to-cart"
            data-product-id="{{ $product->id }}">
            <i class="ec ec-add-to-cart"></i> Add to Cart
        </button>
    @else
        <button type="button" disabled
            class="btn btn-primary btn-sm text-white w-100 rounded py-2"
            style="cursor: not-allowed; background-color: #6c757d; border-color: #6c757d;">
            Out of Stock
        </button>
    @endif
</div>
