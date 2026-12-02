<form action="{{ route('addToCart') }}" method="POST" class="product-purchase-form">
    @csrf
    @php
        $variationGroups = $product->variations->groupBy('attribute_id');
        $whatsappMessage = "I want to order this product:\n" . route('product', $product->slug);
        $whatsappNumber = preg_replace('/\D+/', '', (string) setting()->whatsapp);
        $whatsappUrl = $whatsappNumber !== ''
            ? 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode($whatsappMessage)
            : null;
    @endphp
    <div class="product-purchase-card">
        <div class="product-purchase-card__price">
            <span id="product_price">৳{{ number_format($product->price, 0) }}</span>
            <del id="product_original_price" hidden></del>
            <span id="product_savings" class="product-purchase-card__savings" hidden></span>
        </div>

        <div class="product-purchase-card__controls">
            <div class="product-purchase-card__quantity">
                <h6 class="font-size-14 mb-2">Quantity</h6>
                <div class="border rounded-pill py-1 px-3 border-color-1">
                    <div class="js-quantity row align-items-center">
                        <div class="col">
                            <input class="js-result form-control h-auto border-0 rounded p-0 shadow-none"
                                id="sidebar_qty" type="number" value="1" min="1"
                                max="{{ max(1, $initialStock) }}" name="quantity" readonly>
                        </div>
                        <div class="col-auto pr-1">
                            <a class="js-minus btn btn-icon btn-xs btn-outline-secondary rounded-circle border-0"
                                href="javascript:;" aria-label="Decrease quantity">
                                <small class="fas fa-minus btn-icon__inner"></small>
                            </a>
                            <a class="js-plus btn btn-icon btn-xs btn-outline-secondary rounded-circle border-0"
                                href="javascript:;" aria-label="Increase quantity">
                                <small class="fas fa-plus btn-icon__inner"></small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @if ($variationGroups->count() === 1)
                @foreach ($variationGroups as $variations)
                    <fieldset class="product-variation-group">
                        <legend class="font-size-14 font-weight-bold mb-2">
                            {{ $variations->first()?->attribute?->name }}
                        </legend>
                        <div class="product-variation-options">
                            @foreach ($variations as $variation)
                                <label class="product-variation-option {{ $loop->first ? 'is-selected' : '' }}"
                                    for="product-variation-{{ $variation->id }}">
                                    <input type="radio" class="product-variation-radio" name="variation"
                                        id="product-variation-{{ $variation->id }}" value="{{ $variation->id }}"
                                        data-price="{{ $variation->price }}" data-stock="{{ $variation->stock }}"
                                        data-name="{{ $variation->attributeValue?->value }}"
                                        {{ $loop->first ? 'checked' : '' }}>
                                    <span>{{ $variation->attributeValue?->value }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
            @elseif ($variationGroups->isNotEmpty())
                <div class="product-variation-group">
                    @foreach ($variationGroups as $variations)
                        <h6 class="font-size-14 mb-2">{{ $variations->first()?->attribute?->name }}</h6>
                        <select class="js-select selectpicker dropdown-select btn-block col-12 px-0 mb-3"
                            data-style="btn-sm bg-white font-weight-normal py-2 border"
                            data-attribute-id="{{ $variations->first()->attribute_id }}" name="variation">
                            @foreach ($variations as $key => $variation)
                                <option value="{{ $variation->id }}" data-price="{{ $variation->price }}"
                                    data-stock="{{ $variation->stock }}"
                                    data-name="{{ $variation->attributeValue?->value }}"
                                    {{ $key === 0 ? 'selected' : '' }}>
                                    {{ $variation->attributeValue?->value }}
                                </option>
                            @endforeach
                        </select>
                    @endforeach
                </div>
            @endif
        </div>

        <input type="hidden" name="product_id" value="{{ $product->id }}">

        <div
            class="product-purchase-card__actions {{ $whatsappUrl ? '' : 'product-purchase-card__actions--without-whatsapp' }}">
            @if ($whatsappUrl)
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                    class="product-purchase-card__whatsapp" aria-label="Order this product by WhatsApp">
                    Order By <i class="fab fa-whatsapp font-size-18" aria-hidden="true"></i>
                </a>
            @endif
            <button type="submit" data-product-purchase-button
                {{ $initialStock <= 0 ? 'hidden disabled' : '' }}
                class="btn btn-block btn-primary-dark product-purchase-card__add">
                <i class="ec ec-add-to-cart mr-2 font-size-20"></i> Add to Cart
            </button>
            <button type="submit" name="submitBtn" value="buyNow"
                data-product-purchase-button {{ $initialStock <= 0 ? 'hidden disabled' : '' }}
                class="btn btn-block btn-dark product-purchase-card__buy">
                Buy Now
            </button>
            <button type="button" data-product-out-of-stock
                {{ $initialStock > 0 ? 'hidden' : '' }}
                class="btn btn-block btn-secondary product-purchase-card__out-of-stock" disabled>
                Out of Stock
            </button>
        </div>
    </div>

    @error('quantity')
        <div class="text-danger mt-2">{{ $message }}</div>
    @enderror
    @error('variation')
        <div class="text-danger mt-2">{{ $message }}</div>
    @enderror
    @error('variation_id')
        <div class="text-danger mt-2">{{ $message }}</div>
    @enderror
</form>
