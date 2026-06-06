@extends('layouts.app')
@section('title','Edit: '.$product->name)
@section('content')
<div style="max-width:700px">
    <a href="{{ route('products.show',$product->id) }}" style="color:var(--text2);text-decoration:none;font-size:.9rem">← Back</a>
    <h1 style="font-size:1.6rem;font-weight:800;margin:.6rem 0 .3rem">Edit Product</h1>
    <p style="color:var(--text2);font-size:.9rem;margin-bottom:1.5rem">Saved to MySQL → auto <strong style="color:var(--accent2)">re-indexed in Elasticsearch</strong></p>
    <div class="card">
        <form method="POST" action="{{ route('products.update',$product->id) }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name',$product->name) }}" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select name="category" class="form-control" required>
                        @foreach(['Electronics','Laptops','Smartphones','Home','Books','Sports','Clothing','Cameras','Gaming','Office'] as $c)
                            <option value="{{ $c }}" {{ old('category',$product->category)===$c?'selected':'' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Brand</label>
                    <input type="text" name="brand" class="form-control" value="{{ old('brand',$product->brand) }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Description *</label>
                <textarea name="description" class="form-control" rows="3" required>{{ old('description',$product->description) }}</textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">Price (₹) *</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price',$product->price) }}" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Stock *</label>
                    <input type="number" name="stock" class="form-control" value="{{ old('stock',$product->stock) }}" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Rating</label>
                    <input type="number" name="rating" class="form-control" value="{{ old('rating',$product->rating) }}" step="0.1" min="0" max="5">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" class="form-control" value="{{ old('sku',$product->sku) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Image URL</label>
                    <input type="url" name="image_url" class="form-control" value="{{ old('image_url',$product->image_url) }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Tags (comma separated)</label>
                <input type="text" id="tagRaw" class="form-control" value="{{ implode(', ', $product->tags ?? []) }}">
                <div id="tagHidden"></div>
            </div>
            <div style="display:flex;gap:.75rem;margin-top:.5rem">
                <button type="submit" class="btn btn-primary btn-lg">💾 Save & Re-index</button>
                <a href="{{ route('products.show',$product->id) }}" class="btn btn-outline btn-lg">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
document.querySelector('form').addEventListener('submit', function() {
    const tags = document.getElementById('tagRaw').value.split(',').map(t => t.trim()).filter(Boolean);
    const div  = document.getElementById('tagHidden');
    div.innerHTML = '';
    tags.forEach(t => {
        const inp = document.createElement('input');
        inp.type = 'hidden'; inp.name = 'tags[]'; inp.value = t;
        div.appendChild(inp);
    });
});
</script>
@endpush