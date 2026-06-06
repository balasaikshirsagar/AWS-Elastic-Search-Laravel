@extends('layouts.app')
@section('title', $product->name)
@section('content')
<a href="{{ route('products.index') }}" style="color:var(--text2);text-decoration:none;font-size:.9rem;display:inline-block;margin-bottom:1.5rem">← Back to search</a>

<div style="display:grid;grid-template-columns:1fr 1.5fr;gap:2rem">
    <div style="background:var(--bg3);border:1px solid var(--border);border-radius:16px;aspect-ratio:1;display:flex;align-items:center;justify-content:center;font-size:6rem">
        @php $icons=['Electronics'=>'💻','Laptops'=>'🖥️','Smartphones'=>'📱','Home'=>'🏠','Books'=>'📚','Sports'=>'🏃','Clothing'=>'👕','Cameras'=>'📷','Gaming'=>'🎮','Office'=>'🪑']; @endphp
        {{ $icons[$product->category] ?? '📦' }}
    </div>
    <div>
        <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--accent2);margin-bottom:.6rem">{{ $product->category }}</div>
        <h1 style="font-size:1.75rem;font-weight:800;letter-spacing:-.02em;margin-bottom:.5rem">{{ $product->name }}</h1>
        @if($product->brand)<div style="color:var(--text2);margin-bottom:.75rem">by <strong>{{ $product->brand }}</strong></div>@endif
        @if($product->rating > 0)
            <div style="margin-bottom:1rem;color:var(--warn)">
                @for($i=1;$i<=5;$i++){{ $i<=round($product->rating)?'★':'☆' }}@endfor
                <span style="color:var(--text2);font-size:.875rem"> {{ number_format($product->rating,1) }}/5</span>
            </div>
        @endif
        <div style="font-size:2rem;font-weight:800;color:var(--accent2);margin-bottom:1rem">₹{{ number_format($product->price, 2) }}</div>
        <div style="margin-bottom:1rem">
            @if($product->stock > 0)
                <span class="badge badge-green">✓ In Stock</span>
                <span style="color:var(--text2);font-size:.875rem;margin-left:.5rem">{{ $product->stock }} available</span>
            @else
                <span class="badge badge-red">Out of Stock</span>
            @endif
        </div>
        <p style="color:var(--text2);line-height:1.75;margin-bottom:1.25rem">{{ $product->description }}</p>
        @if(!empty($product->tags))
            <div style="display:flex;flex-wrap:wrap;gap:.4rem;margin-bottom:1.5rem">
                @foreach($product->tags as $tag)
                    <a href="{{ route('products.index',['tag'=>$tag]) }}" class="badge badge-accent">{{ $tag }}</a>
                @endforeach
            </div>
        @endif
        <div style="display:flex;gap:.75rem">
            <a href="{{ route('products.edit',$product->id) }}" class="btn btn-primary">✏️ Edit</a>
            <form method="POST" action="{{ route('products.destroy',$product->id) }}" onsubmit="return confirm('Delete this product?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">🗑 Delete</button>
            </form>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-top:1.5rem">
            @foreach(['SKU'=>$product->sku,'Added'=>$product->created_at->format('d M Y'),'Updated'=>$product->updated_at->format('d M Y'),'ID'=>'#'.$product->id] as $label=>$val)
            <div style="background:var(--bg3);border-radius:var(--rs);padding:.75rem">
                <div style="font-size:.7rem;color:var(--text3);font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem">{{ $label }}</div>
                <div style="font-size:.875rem;font-weight:500">{{ $val ?? '—' }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection