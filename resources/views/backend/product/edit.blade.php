@extends('backend.layouts.app')
@section('title', 'Edit Product')
@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.15.2/css/selectize.default.min.css"
        integrity="sha512-pTaEn+6gF1IeWv3W1+7X7eM60TFu/agjgoHmYhAfLEU8Phuf6JKiiE8YmsNC0aCgQv4192s4Vai8YZ6VNM6vyQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('assets') }}/js/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/richtexteditor/rte_theme_default.css" />
    <link rel="stylesheet" href="{{ asset('assets') }}/custom/css/product_page.css">
    <script type="text/javascript" src="{{ asset('assets') }}/richtexteditor/rte.js"></script>
    <script type="text/javascript" src='{{ asset('assets') }}/richtexteditor/plugins/all_plugins.js'></script>
@endpush
@section('content')

    <div class="text-center text-md-start">
        <div class="flex-grow-1 mb-1 mb-md-0">
            <h1 class="m-3 h4 fw-bold mb-2">
                <img class="png_icon" src="{{ asset('assets/icon/png/product_cart2.png') }}" alt=""> Edit Product
            </h1>
        </div>
    </div>

    <div class="container-fluid">
        <form action="{{ route('admin.product.update', $product->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="row">

                <div class="col-lg-12 m-auto mt-2">
                    <div class="block block-rounded">
                        <div class="block-header block-header-default">
                            <h3 class="block-title text-capitalize">Name & Description</h3>
                        </div>
                        <div class="block-content block-content-full overflow-x-auto">
                            <div class="mb-3">
                                <label class="form-label" for="name">Product name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="Enter Product Name.." value="{{ old('name') ?? $product->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="shortDescription">Functionality <span
                                        class="text-danger">*</span></label>
                                <textarea id="shortDescription" class="form-control" rows="10" name="shortDescription">{{ old('shortDescription') ?? $product->shortDescription }}</textarea>
                                @error('shortDescription')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="description">Description <span
                                        class="text-danger">*</span></label>
                                <textarea id="description" name="description" required>
                                    {{ old('description') ?? $product->description }}
                                </textarea>
                                @error('description')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>
                        </div>
                    </div>
                </div>

                @include('backend.product.partials.product-details-fields')

                <div class="col-lg-12 m-auto mt-2">
                    <div class="block block-rounded">
                        <div class="block-header block-header-default">
                            <h3 class="block-title text-capitalize">General setup</h3>
                        </div>
                        <div class="block-content block-content-full overflow-x-auto">
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">Category<span
                                                class="text-danger">*</span></label>
                                        <select class="form-select" id="category" name="category" style="width: 100%;"
                                            data-placeholder="Choose one.." required>
                                            @foreach ($categories as $key => $category)
                                                <option {{ $product->category_id == $category->id ? 'selected' : '' }}
                                                    value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="mb-3">
                                        <label class="form-label" for="subcategory">Subcategory</label>
                                        <select class="js-select2 form-select" id="subcategory" name="subcategory"
                                            style="width: 100%;" data-placeholder="Choose Sub Category  .."
                                            data-selectedsubcategory="{{ $product->subcategory_id ?? '' }}">
                                            <option value="">Select Sub Category</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="mb-3">
                                        <label class="form-label" for="subsubcategory">Sub Subcategory</label>
                                        <select class="js-select2 form-select" id="subsubcategory" name="subsubcategory"
                                            style="width: 100%;" data-placeholder="Choose Sub Subcategory  .."
                                            data-selectedsubsubcategory="{{ $product->subsubcategory_id ?? '' }}">
                                            <option value="">Select Sub Subcategory</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="mb-3">
                                        <label class="form-label" for="brand">Brand</label>
                                        <select class="form-select" id="brand" name="brand" style="width: 100%;"
                                            data-placeholder="Choose brand..">
                                            <option value="">Select Brand</option>
                                            @foreach ($brands as $key => $brand)
                                                <option {{ $product->brand_id == $brand->id ? 'selected' : '' }}
                                                    value="{{ $brand->id }}">{{ $brand->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-lg-12 m-auto mt-2">
                    <div class="block block-rounded">
                        <div class="block-header block-header-default">
                            <h3 class="block-title text-capitalize">Pricing & others</h3>
                        </div>
                        <div id="baseValue" class="block-content block-content-full overflow-x-auto"
                            style="display: block;">
                            <div class="row">
                                <div class="col-lg-2 m-auto">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">Unit Price
                                            <i class="fas fa-info-circle js-bs-tooltip-enabled" data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="Set the selling price for each unit of this product. This Unit Price section won’t be applied if you set a variation wise price."></i>
                                        </label>
                                        <input type="number" class="form-control" id="unit_price" name="unit_price"
                                            placeholder="Unit Price.." value="{{ $product->price }}">
                                    </div>
                                </div>
                                <div class="col-lg-2 m-auto">
                                    <div class="mb-3">
                                        <label class="form-label" for="current_stock">Current stock qty
                                            <i class="fas fa-info-circle js-bs-tooltip-enabled" data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="Add the Stock Quantity of this product that will be visible to customers."></i>
                                        </label>
                                        <input type="number" class="form-control" id="current_stock"
                                            name="current_stock" value="{{ $product->stock }}">
                                    </div>
                                </div>
                                <div class="col-lg-2 m-auto">
                                    <div class="mb-3">
                                        <label class="form-label" for="discount_type">Discount Type
                                            <i class="fas fa-info-circle js-bs-tooltip-enabled" data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="If “Flat”  discount amount will be set as fixed amount. If “Percentage”  discount amount will be set as percentage."></i>
                                        </label>
                                        <select name="discount_type" id="discount_type" class="form-control">
                                            <option {{ $product->discount_type == 'flat' ? 'selected' : '' }}
                                                value="flat">Flat</option>
                                            <option {{ $product->discount_type == 'percentage' ? 'selected' : '' }}
                                                value="percentage">Percentage</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 m-auto">
                                    <div class="mb-3">
                                        <label class="form-label" for="discount">Discount Amount
                                            <i class="fas fa-info-circle js-bs-tooltip-enabled" data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="Add the discount amount in percentage or a fixed value here."></i>
                                        </label>
                                        <input type="number" class="form-control" id="discount" name="discount"
                                            value="{{ $product->discount }}">
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between">
                                            <label class="form-label" for="sku">SKU <i
                                                    class="fas fa-info-circle js-bs-tooltip-enabled"
                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                    title="Create a unique product code by clicking on the “Generate Code” button"></i></label>

                                            <a href="javascript:void(0)" id="generate_code" class="text-end">Generate
                                                Code</a>
                                        </div>
                                        <input type="text" class="form-control barcode_input" id="barcodeInput" name="sku"
                                            autocomplete="off" placeholder="Enter Product SKU.."
                                            value="{{ $product->sku }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 m-auto mt-3">
                    <div class="block block-rounded">
                        <div class="block-header block-header-default">
                            <div class="d-flex">
                                <h3 class="block-title text-capitalize">Product Variation Setup</h3>
                                <div class="form-check form-switch text-center mx-3">
                                    <input class="form-check-input" id="status" type="checkbox"
                                        {{ $product->variations->count() > 0 ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>
                        <div id="variationBody" class="block-content block-content-full"
                            style="display:
                            {{ $product->variations->count() > 0 ? '' : 'none' }};">

                            <div id="variationContent">

                                <div id="variationContainer" class="d-flex flex-column gap-3">
                                    <div class="mt-2">
                                        <span class="fw-semibold">Previous Variation</span>
                                    </div>
                                    @foreach ($product->variations as $variation)
                                        <div
                                            class="variationRow d-flex gap-3 overflow-auto py-2 align-items-end justify-content-center">

                                            <div class="flex-shrink-0" style="min-width: 150px;">
                                                <label class="form-label" for="attribute">Select Attribute<span
                                                        class="text-danger">*</span></label>
                                                <select class="form-select attribute" id="attribute" name="attribute[]"
                                                    style="width: 100%;" data-placeholder="Choose one..">
                                                    <option value="">Select Attribute</option>
                                                    @foreach ($attributes as $attribute)
                                                        <option
                                                            {{ $variation->attribute_id == $attribute->id ? 'selected' : '' }}
                                                            value="{{ $attribute->id }}">{{ $attribute->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="flex-shrink-0" style="min-width: 150px;">
                                                <label class="form-label" for="attributeValue">Attribute Value</label>
                                                <select class="form-select attributeValue" name="value[]"
                                                    style="width: 100%;"
                                                    data-selected="{{ $variation->attributeValue_id }}">
                                                    <option value="">Select Attribute Value</option>
                                                </select>
                                            </div>

                                            <div class="flex-shrink-0" style="min-width: 150px;">
                                                <label class="form-label">Variation Wise Price</label>
                                                <input type="number" name="price_variation[]" class="form-control"
                                                    placeholder="Price" value="{{ $variation->price }}">
                                            </div>

                                            <div class="flex-shrink-0" style="min-width: 150px;">
                                                <label class="form-label">Variation Wise Stock</label>
                                                <input type="number" name="stock_variation[]" class="form-control"
                                                    value="{{ $variation->stock }}">
                                            </div>
                                            <div class="flex-shrink-0" style="min-width: 150px;">
                                                <label class="form-label">Variation Wise SKU</label>
                                                <input type="text" name="sku_variation[]" class="form-control barcode_input"
                                                    placeholder="Enter Variation SKU" value="{{ $variation->sku }}">
                                            </div>

                                            <div class="flex-shrink-0 d-flex align-items-end" style="min-width: 50px;">
                                                <button type="button" class="btn btn-outline-danger removeRow">x</button>
                                            </div>

                                        </div>
                                    @endforeach

                                    <div class="mt-2">
                                        <span class="fw-semibold">New Variation</span>
                                    </div>

                                </div>

                                <div class="addRowBtn text-center mt-3">
                                    <button type="button" class="btn btn-outline-success" id="addVariationRow">
                                        <i class="fa fa-plus"></i> Add Variation
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 mt-3">
                    <div class="block block-rounded">
                        <div class="block-header block-header-default">
                            <h3 class="block-title text-capitalize">Product Thumbnail</h3>
                        </div>

                        <div class="block-content block-content-full">
                            <div class="border rounded p-3 text-center" style="background:#f8f9fa; min-height: 220px;">

                                <div class="thumbnail-box" id="thumbnailBox"
                                    style="height: {{ $product->image == null ? '220px' : 'auto' }};">
                                    @if ($product->image == null)
                                        <span id="thumbnailText">Upload Image</span>
                                    @endif
                                    <img id="thumbnailPreview" src="{{ asset($product->image) }}"
                                        style="display:{{ $product->image == null ? 'none' : 'block' }}; padding: 10px;">
                                    <input type="file" id="thumbnailInput" name="image" accept=".jpg,.jpeg,.png"
                                        hidden>
                                </div>

                                <small class="text-muted mt-2 d-block">
                                    Supported: <b>.jpg .jpeg .png</b> (400x500px)
                                </small>

                                @error('image')
                                    <small class="text-danger mt-2 d-block">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-9 mt-3">
                    <div class="block block-rounded additional-image-box">
                        <div class="block-header block-header-default">
                            <h3 class="block-title text-capitalize">Additional Product Images</h3>
                        </div>

                        <div class="block-content block-content-full h-100">
                            <div class="border rounded p-3 h-100" style="background:#f8f9fa">

                                <div id="imagePreviewContainer" class="d-flex flex-wrap gap-3">
                                    @foreach ($product->galleries as $gallery)
                                        <div class="image-box previous-image" data-id="{{ $gallery->id }}"
                                            style="width: 200px; height: 200px; border: 2px dashed rgb(204, 204, 204); border-radius: 8px; position: relative; cursor: pointer; display: flex; align-items: center; justify-content: center; background: rgb(255, 255, 255);">
                                            <img src="{{ asset($gallery->image) }}"
                                                style="width:100%;height:100%;object-fit:cover;border-radius:6px;">
                                            <button type="button" class="delete-gallery-img"
                                                onclick="deleteGalleryImage({{ $gallery->id }}, this)"
                                                style="position:absolute;top:5px;right:5px;background:red;color:white;border:none;border-radius:50%;width:25px;height:25px;">
                                                ×
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                                <small class="text-muted mt-2 d-block">
                                    Supported: <b>.jpg .jpeg .png</b>
                                </small>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-3">
                    <div class="block block-rounded">
                        <div class="block-header block-header-default">
                            <h3 class="block-title text-capitalize">Product video
                                <i class="fas fa-info-circle js-bs-tooltip-enabled" data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Add the YouTube video link here. Only the YouTube-embedded link is supported."></i>
                            </h3>
                        </div>

                        <div class="block-content block-content-full h-100">
                            <label for="">Youtube video link <small class="text-info">(Optional please provide
                                    embed link not direct
                                    link.)</small></label>
                            <input type="text" name="video" class="form-control"
                                placeholder="Ex: https://www.youtube.com/embed/5R06LRdUCSE"
                                value="{{ $product->video_url }}">
                        </div>
                    </div>
                </div>


                <div class="col-12 mt-3">
                    <div class="block block-rounded">
                        <div class="block-header block-header-default">
                            <h3 class="block-title text-capitalize">Seo section
                                <i class="fas fa-info-circle js-bs-tooltip-enabled" data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Add meta titles descriptions and images for products, This will help more people to find them on search engines and see the right details while sharing on other social platforms"></i>
                            </h3>
                        </div>

                        <div class="block-content block-content-full h-100">
                            <div class="row">
                                <div class="col-lg-8">
                                    <div class="mb-3">
                                        <label for="">Meta Title</label>
                                        <input type="text" name="meta_title" class="form-control"
                                            placeholder="Meta Title" value="{{ $product->meta?->meta_title }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="">Meta Description</label>
                                        <textarea name="meta_description" class="form-control" rows="6" placeholder="Meta Description">{{ $product->meta?->meta_description }}</textarea>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label for="">Meta Image</label>
                                    <div class="metaImg-box mt-1" id="metaImgBox">
                                        @if ($product->meta?->meta_image == null)
                                            <span id="metaImgText">Upload Image</span>
                                        @endif
                                        <img id="metaImgPreview" src="{{ asset($product->meta?->meta_image) }}"
                                            style="display:{{ $product->meta?->meta_image != null ? '' : 'none' }};">
                                        <input type="file" id="metaImgInput" name="meta_image"
                                            accept=".jpg,.jpeg,.png" hidden>
                                    </div>

                                    @error('image')
                                        <small class="text-danger mt-2 d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="my-3 text-end">
                <button class="btn btn-primary  mx-2" type="submit">Update</button>
            </div>
        </form>
    </div>


@endsection

@push('footer_scripts')
    <script src="{{ asset('assets') }}/js/plugins/select2/js/select2.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.15.2/js/selectize.min.js"
        integrity="sha512-IOebNkvA/HZjMM7MxL0NYeLYEalloZ8ckak+NDtOViP7oiYzG5vn6WVXyrJDiJPhl4yRdmNAG49iuLmhkUdVsQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('assets') }}/custom/js/product_page.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const variationContainer = document.getElementById('variationContainer');
            const addBtn = document.getElementById('addVariationRow');

            // Function to create new variation row
            function createVariationRow() {
                const row = document.createElement('div');
                row.classList.add('variationRow', 'd-flex', 'gap-3', 'overflow-auto', 'py-2', 'align-items-end',
                    'justify-content-center');

                row.innerHTML = `
            <div class="flex-shrink-0" style="min-width: 150px;">
                <label class="form-label" for="attribute">Select Attribute<span
                        class="text-danger">*</span></label>
                <select class="form-select attribute" id="attribute" name="attribute[]"
                    style="width: 100%;" data-placeholder="Choose one..">
                    <option value="">Select Attribute</option>
                    @foreach ($attributes as $attribute)
                        <option value="{{ $attribute->id }}">{{ $attribute->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex-shrink-0" style="min-width: 150px;">
                <label class="form-label" for="attributeValue">Attribute Value</label>
                <select class="form-select attributeValue" id="attributeValue" name="value[]"
                    style="width: 100%;" data-placeholder="Choose Attribute Value  ..">
                    <option value="">Select Attribute Value</option>
                </select>
            </div>
            <div class="flex-shrink-0" style="min-width: 150px;">
                <label class="form-label">Variation Wise Price</label>
                <input type="number" name="price_variation[]" class="form-control" placeholder="Price">
            </div>
            <div class="flex-shrink-0" style="min-width: 150px;">
                <label class="form-label">Variation Wise Stock</label>
                <input type="number" name="stock_variation[]" class="form-control" value="0">
            </div>
            <div class="flex-shrink-0" style="min-width: 150px;">
                <label class="form-label">Variation Wise SKU</label>
                <input type="text" name="sku_variation[]" class="form-control barcode_input" placeholder="Enter Variation SKU">
            </div>
            <div class="flex-shrink-0 d-flex align-items-end" style="min-width: 50px;">
                <button type="button" class="btn btn-outline-danger removeRow">x</button>
            </div>
        `;

                // Add remove button functionality
                row.querySelector('.removeRow').addEventListener('click', function() {
                    // Only remove if more than 1 row exists
                    if (variationContainer.querySelectorAll('.variationRow').length > 1) {
                        row.remove();
                    }
                });

                variationContainer.appendChild(row);
            }

            // Add new row on click
            addBtn.addEventListener('click', function() {
                createVariationRow();
            });

            // Remove button for initial row
            document.querySelectorAll('.removeRow').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    const rows = variationContainer.querySelectorAll('.variationRow');
                    if (rows.length > 1) {
                        e.target.closest('.variationRow').remove();
                    }
                });
            });

        });

        document.addEventListener('DOMContentLoaded', function() {
            let barcode = '';
            let typingTimer;
            let typingInterval = 50; // max interval between keypresses
            let enterKey = 13;

            const barcodeInput = document.getElementById('barcodeInput');

            // Listen to all keydown events
            document.addEventListener('keydown', function(e) {

                // If Enter key pressed
                if (e.keyCode === enterKey) {
                    if (barcode.length > 0) {
                        e.preventDefault(); // prevent form submission
                        // Set barcode to input field
                        barcodeInput.value = barcode;
                        // Reset
                        barcode = '';
                    }
                    return;
                }

                // Only consider numbers and letters for barcode
                if ((e.key.length === 1)) {
                    barcode += e.key;
                }

                // Reset barcode if idle too long
                clearTimeout(typingTimer);
                typingTimer = setTimeout(() => barcode = '', 500);
            });

            // OPTIONAL: focus hidden input always to capture scan
            barcodeInput.focus();
        });
    </script>
@endpush
