@extends('layouts.app')
@section('title','Add Product')
@section('content')
<div style="max-width:700px">
    <a href="{{ route('products.index') }}" style="color:var(--text2);text-decoration:none;font-size:.9rem">← Back</a>
    <h1 style="font-size:1.6rem;font-weight:800;margin:.6rem 0 .3rem">Add Product</h1>
    <p style="color:var(--text2);font-size:.9rem;margin-bottom:1.5rem">Saved to MySQL → auto-indexed in <strong style="color:var(--accent2)">Elasticsearch</strong> via Observer</p>
    <div class="card">
        <form method="POST" action="{{ route('products.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Sony WH-1000XM5">
                @error('name')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select name="category" class="form-control" required>
                        <option value="">Select...</option>
                        @foreach(['Electronics','Laptops','Smartphones','Home','Books','Sports','Clothing','Cameras','Gaming','Office'] as $c)
                            <option value="{{ $c }}" {{ old('category')===$c?'selected':'' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Brand</label>
                    <input type="text" name="brand" class="form-control" value="{{ old('brand') }}" placeholder="e.g. Sony">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Description *</label>
                <textarea name="description" class="form-control" rows="3" required>{{ old('description') }}</textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">Price (₹) *</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price') }}" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Stock *</label>
                    <input type="number" name="stock" class="form-control" value="{{ old('stock',0) }}" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Rating (0–5)</label>
                    <input type="number" name="rating" class="form-control" value="{{ old('rating','4.5') }}" step="0.1" min="0" max="5">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" class="form-control" value="{{ old('sku') }}" placeholder="e.g. SNY-001">
                </div>
                <div class="form-group">
                    <label class="form-label">Image URL</label>
                    <input type="url" name="image_url" class="form-control" value="{{ old('image_url') }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Tags (comma separated)</label>
                <input type="text" id="tagRaw" class="form-control" placeholder="wireless, noise-canceling, bluetooth">
                <div id="tagHidden"></div>
                <div style="color:var(--text3);font-size:.78rem;margin-top:.3rem">Press comma to separate tags</div>
            </div>
            <div style="display:flex;gap:.75rem;margin-top:.5rem">
                <button type="submit" class="btn btn-primary btn-lg">⚡ Create & Index</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline btn-lg">Cancel</a>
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