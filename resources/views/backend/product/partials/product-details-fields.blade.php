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
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="origin">Made in / Origin</label>
                    <input class="form-control" id="origin" name="origin" type="text"
                        value="{{ old('origin', $product->origin ?? '') }}" maxlength="255">
                    @error('origin')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="weight">Weight</label>
                    <input class="form-control" id="weight" name="weight" type="text"
                        value="{{ old('weight', $product->weight ?? '') }}" maxlength="255"
                        placeholder="e.g. 30ml">
                    @error('weight')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="skin_type">Skin type</label>
                    <input class="form-control" id="skin_type" name="skin_type" type="text"
                        value="{{ old('skin_type', $product->skin_type ?? '') }}" maxlength="255"
                        placeholder="e.g. Oily skin, Combination skin">
                    @error('skin_type')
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
