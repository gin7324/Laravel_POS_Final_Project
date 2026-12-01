<div class="form-grid">
    <label class="span-two">Product name<input name="name" value="{{ old('name', $product->name) }}" maxlength="100" required placeholder="e.g. Studio headphones"></label>
    <label>Unit price<input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" max="99999999.99" step="0.01" required placeholder="0.00"></label>
    <label>Stock quantity<input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0" required placeholder="0"></label>
    <label class="span-two">Product image <span class="field-hint">JPEG, PNG, GIF, SVG or WebP · up to 5 MB</span><input type="file" name="image" accept="image/*">@if($product->image)<img class="upload-preview" src="{{ Storage::url($product->image) }}" alt="Current product image">@endif</label>
</div>
<div class="form-actions"><a class="button secondary" href="{{ route('products.index') }}">Cancel</a><button type="submit" class="button primary">{{ $button }} <span>→</span></button></div>
