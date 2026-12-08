@php
    if (session()->hasOldInput('key_ingredients')) {
        $ingredientsValue = old('key_ingredients', '');
    } else {
        $ingredientsValue = implode("\n", $product->key_ingredients ?? []);
    }

    if (session()->hasOldInput('benefits')) {
        $benefitsValue = old('benefits', '');
    } else {
        $benefitsValue = implode("\n", $product->benefits ?? []);
    }
@endphp

<div class="col-lg-12 m-auto mt-2">
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">Product details</h3>
        </div>
        <div class="block-content block-content-full">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label" for="origin">Made in / Origin <span class="text-danger">*</span></label>
                    <input class="form-control" id="origin" name="origin" type="text"
                        value="{{ old('origin', $product->origin ?? '') }}" maxlength="255" placeholder="e.g. USA" required>
                    @error('origin')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label" for="weight">Weight <span class="text-danger">*</span></label>
                    <input class="form-control" id="weight" name="weight" type="text"
                        value="{{ old('weight', $product->weight ?? '') }}" maxlength="255"
                        placeholder="e.g. 30ml" required>
                    @error('weight')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label" for="skin_type">Skin type <span class="text-danger">*</span></label>
                        <select name="skin_type" id="skin_type" class="form-select" required>
                            <option value="">Select Skin Type</option>
                            <option value="all_skin" {{ old('skin_type', $product->skin_type ?? '') == 'all_skin' ? 'selected' : '' }}>All Skin</option>
                            <option value="anti_aging" {{ old('skin_type', $product->skin_type ?? '') == 'anti_aging' ? 'selected' : '' }}>Anti Aging</option>
                            <option value="acne_care" {{ old('skin_type', $product->skin_type ?? '') == 'acne_care' ? 'selected' : '' }}>Acne care</option>
                            <option value="oily_skin" {{ old('skin_type', $product->skin_type ?? '') == 'oily_skin' ? 'selected' : '' }}>Oily Skin</option>
                            <option value="dry_skin" {{ old('skin_type', $product->skin_type ?? '') == 'dry_skin' ? 'selected' : '' }}>Dry Skin</option>
                            <option value="melasma" {{ old('skin_type', $product->skin_type ?? '') == 'melasma' ? 'selected' : '' }}>Melasma</option>
                            <option value="spot" {{ old('skin_type', $product->skin_type ?? '') == 'spot' ? 'selected' : '' }}> Spot </option>
                        </select>
                    @error('skin_type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label" for="origin_beauty">Origin Beauty</label>
                        <select name="origin_beauty" id="origin_beauty" class="form-select">
                            <option value="">Select Origin</option>
                            <option value="k-beauty" {{ old('origin_beauty', $product->origin_beauty ?? '') == 'k-beauty' ? 'selected' : '' }}>K-Beauty</option>
                            <option value="j-beauty" {{ old('origin_beauty', $product->origin_beauty ?? '') == 'j-beauty' ? 'selected' : '' }}>J-Beauty</option>
                        </select>
                    @error('origin_beauty')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="key_ingredients">Key ingredients</label>
                    <textarea class="form-control" id="key_ingredients" name="key_ingredients" rows="5"
                        placeholder="Add one ingredient per line">{{ $ingredientsValue }}</textarea>
                    <small class="form-text text-muted">Each line will be saved as a separate JSON item.</small>
                    @error('key_ingredients')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="benefits">Benefits</label>
                    <textarea class="form-control" id="benefits" name="benefits" rows="5"
                        placeholder="Add one benefit per line">{{ $benefitsValue }}</textarea>
                    <small class="form-text text-muted">Each line will be saved as a separate JSON item.</small>
                    @error('benefits')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="faq">FAQs</label>
                    <textarea class="form-control" id="faq" name="faq" rows="7"
                        placeholder="Q: Can I use this product every day?&#10;A: Yes, use as directed.&#10;&#10;Q: Is it suitable for sensitive skin?&#10;A: Patch testing is recommended.">{{ old('faq', $product->faq ?? '') }}</textarea>
                    <small class="form-text text-muted">Write each question with <code>Q:</code> and each answer with
                        <code>A:</code>. Put each on its own line and leave a blank line between FAQ pairs.</small>
                    @error('faq')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="how_to_use">How to use</label>
                    <textarea class="form-control" id="how_to_use" name="how_to_use" rows="7"
                        placeholder="Add directions for use">{{ old('how_to_use', $product->how_to_use ?? '') }}</textarea>
                    @error('how_to_use')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</div>
