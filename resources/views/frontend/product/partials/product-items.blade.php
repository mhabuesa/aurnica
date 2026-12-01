@foreach ($products as $product)
    <li class="col-6 col-md-3 col-lg-2 product-item remove-divider mt-2">
        <div class="product-item__outer h-100 m-1">
            <div class="product-item__inner p-2 p-md-3 border rounded bg-light h-100">
                <div class="product-card-custom">
                    <div class="product-image-box rounded">
                        <a href="{{ route('product', $product->slug) }}">
                            <img class="img-fluid" src="{{ asset($product->image) }}"
                                alt="{{ $product->name }}" loading="lazy">
                        </a>
                    </div>
                    <h5 class="product-title-custom">
                        <a href="{{ route('product', $product->slug) }}"
                            class="text-primary font-weight-bold product_name">
                            {{ $product->name }}
                        </a>
                    </h5>
                    @include('frontend.product.partials.card-details')
                </div>
            </div>
        </div>
    </li>
@endforeach
