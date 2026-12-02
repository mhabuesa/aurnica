@extends('backend.layouts.app')
@section('title', 'Add Customer Review')

@push('style')
    <link rel="stylesheet" href="{{ asset('assets') }}/js/plugins/select2/css/select2.min.css">
@endpush

@section('content')
    <div class="container-fluid">
        <div class="row">
            @include('backend.review.partials.sidebar')

            <div class="col-md-7 col-xl-9">
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Add Customer Review</h3>
                    </div>

                    <div class="block-content block-content-full">
                        @if (session('success'))
                            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                        @endif

                        <form action="{{ route('admin.review.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @php
                                $oldProductIds = old('product_ids', []);
                                $selectedProductIds = is_array($oldProductIds)
                                    ? array_map('strval', $oldProductIds)
                                    : [];
                            @endphp

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <label class="form-label" for="product_ids">Products (Optional)</label>
                                        <select class="js-select2 form-select @error('product_ids') is-invalid @enderror"
                                            id="product_ids" name="product_ids[]" multiple>
                                            @foreach ($products as $product)
                                                <option value="{{ $product->id }}"
                                                    {{ in_array((string) $product->id, $selectedProductIds, true) ? 'selected' : '' }}>
                                                    {{ $product->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="form-text text-muted">
                                            Select one or more products, or leave empty for a general review.
                                        </small>
                                        @error('product_ids')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                        @foreach ($errors->get('product_ids.*') as $messages)
                                            @foreach ($messages as $message)
                                                <div class="text-danger small">{{ $message }}</div>
                                            @endforeach
                                        @endforeach
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label" for="customer_name">Customer Name</label>
                                        <input class="form-control @error('customer_name') is-invalid @enderror"
                                            type="text" id="customer_name" name="customer_name"
                                            value="{{ old('customer_name') }}" maxlength="255"
                                            placeholder="Enter the customer's name" required>
                                        @error('customer_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label" for="image">Review Image (Proof)</label>
                                        <input class="form-control @error('image') is-invalid @enderror"
                                            type="file" id="image" name="image"
                                            accept="image/jpeg,image/png,image/webp">
                                        <small class="form-text text-muted">
                                            Optional screenshot or image proving the review; JPG, PNG or WebP, max 2 MB.
                                        </small>
                                        @error('image')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                        <div class="mt-3">
                                            <img id="reviewImagePreview" src="" alt="Review proof preview"
                                                class="img-fluid rounded border d-none"
                                                style="max-width: 180px; max-height: 180px; object-fit: contain;">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <label class="form-label" for="source">Source</label>
                                        <select class="form-select @error('source') is-invalid @enderror"
                                            id="source" name="source" required>
                                            <option value="">Select a source</option>
                                            <option value="facebook" {{ old('source') === 'facebook' ? 'selected' : '' }}>
                                                Facebook
                                            </option>
                                            <option value="linkedin" {{ old('source') === 'linkedin' ? 'selected' : '' }}>
                                                LinkedIn
                                            </option>
                                            <option value="twitter" {{ old('source') === 'twitter' ? 'selected' : '' }}>
                                                Twitter
                                            </option>
                                            <option value="tiktok" {{ old('source') === 'tiktok' ? 'selected' : '' }}>
                                                TikTok
                                            </option>
                                        </select>
                                        @error('source')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label" for="review">Review</label>
                                        <textarea class="form-control @error('review') is-invalid @enderror" id="review" name="review"
                                            rows="8" maxlength="5000" placeholder="Enter the customer's review" required>{{ old('review') }}</textarea>
                                        @error('review')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <p class="text-muted mb-0">
                                    This review will be published with a 5-star rating for each selected product.
                                </p>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-plus me-1" aria-hidden="true"></i>
                                    Add Review
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('footer_scripts')
    <script src="{{ asset('assets') }}/js/plugins/select2/js/select2.full.min.js"></script>
    <script>
        $('#product_ids').select2({
            placeholder: 'Select one or more products',
            width: '100%'
        });

        document.getElementById('image').addEventListener('change', function(event) {
            const preview = document.getElementById('reviewImagePreview');
            const file = event.target.files[0];

            if (!file) {
                preview.src = '';
                preview.classList.add('d-none');
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        });
    </script>
@endpush
