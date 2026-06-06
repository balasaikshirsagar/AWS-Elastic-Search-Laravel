@extends('layouts.app')
@section('title', $keyword ? "Search: $keyword" : 'Products')

@push('head')
<style>
.hero{background:linear-gradient(160deg,#0d0d1a,#121228);border:1px solid var(--border);border-radius:16px;padding:3rem 2rem 20rem;margin-bottom:2rem;position:relative;overflow:hidden}
.hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 60% 50% at 50% -20%,rgba(108,99,255,.25),transparent);pointer-events:none}
.hero h1{font-size:clamp(1.5rem,4vw,2rem);font-weight:800;letter-spacing:-.03em;margin-bottom:.4rem;background:linear-gradient(135deg,#e8e8f0,var(--accent2));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.hero p{color:var(--text2);font-size:.95rem;margin-bottom:1.5rem}
.search-wrap{position:relative;max-width:600px}
.search-input{width:100%;background:rgba(255,255,255,.05);border:1.5px solid var(--border);border-radius:12px;color:var(--text);padding:.9rem 1rem .9rem 3rem;font-size:1rem;font-family:inherit;outline:none;transition:all .2s}
.search-input:focus{border-color:var(--accent);background:rgba(108,99,255,.06)}
.search-icon{position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:var(--text3);font-size:1.1rem;pointer-events:none}
.search-btn{position:absolute;right:.5rem;top:50%;transform:translateY(-50%);background:var(--accent);color:#fff;border:none;padding:.5rem 1.1rem;border-radius:8px;font-weight:600;font-size:.875rem;cursor:pointer;font-family:inherit}
.search-btn:hover{background:#5850d8}
.ac-list{position:absolute;top:calc(100% + 6px);left:0;right:0;z-index:200;background:var(--bg3);border:1px solid var(--border);border-radius:var(--r);overflow:hidden;box-shadow:0 8px 40px rgba(0,0,0,.6);display:none}
.ac-list.show{display:block}
.ac-item{display:flex;align-items:center;gap:.75rem;padding:.75rem 1rem;cursor:pointer;transition:background .1s;text-decoration:none;color:var(--text)}
.ac-item:hover{background:var(--bg2)}
.ac-icon{width:36px;height:36px;background:var(--bg);border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
.ac-name{font-weight:500;font-size:.9rem}
.ac-meta{color:var(--text2);font-size:.78rem}
.ac-price{margin-left:auto;color:var(--accent2);font-weight:700;font-size:.9rem}
.layout{display:grid;grid-template-columns:240px 1fr;gap:1.5rem;align-items:start}
@media(max-width:900px){.layout{grid-template-columns:1fr}}
.sidebar-title{font-size:.75rem;font-weight:700;color:var(--text3);letter-spacing:.08em;text-transform:uppercase;margin-bottom:.6rem}
.sidebar-section{margin-bottom:1.5rem}
.f-link{display:flex;align-items:center;justify-content:space-between;padding:.38rem .7rem;border-radius:var(--rs);color:var(--text2);font-size:.875rem;text-decoration:none;transition:all .15s}
.f-link:hover{background:var(--bg3);color:var(--text)}
.f-link.active{background:rgba(108,99,255,.15);color:var(--accent2);font-weight:600}
.f-count{background:var(--bg3);color:var(--text3);font-size:.72rem;padding:.1rem .45rem;border-radius:999px}
.price-row{display:grid;grid-template-columns:1fr 1fr;gap:.5rem}
.p-input{background:var(--bg3);border:1px solid var(--border);border-radius:var(--rs);color:var(--text);padding:.5rem .7rem;font-size:.85rem;font-family:inherit;outline:none;width:100%}
.p-input:focus{border-color:var(--accent)}
.clear-btn{display:block;width:100%;text-align:center;background:transparent;border:1px dashed var(--border);color:var(--text3);border-radius:var(--rs);padding:.45rem;font-size:.8rem;cursor:pointer;font-family:inherit;transition:all .15s;margin-top:.5rem;text-decoration:none}
.clear-btn:hover{border-color:var(--danger);color:var(--danger)}
.results-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;flex-wrap:wrap;gap:.75rem}
.results-count{font-size:.9rem;color:var(--text2)}
.results-count strong{color:var(--text)}
.sort-select{background:var(--bg3);border:1px solid var(--border);color:var(--text);padding:.4rem .75rem;border-radius:var(--rs);font-size:.85rem;font-family:inherit;outline:none;cursor:pointer}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:1rem}
.product-card{background:var(--card);border:1px solid var(--border);border-radius:var(--r);overflow:hidden;transition:all .2s;text-decoration:none;color:inherit;display:flex;flex-direction:column}
.product-card:hover{border-color:var(--accent);transform:translateY(-3px);box-shadow:0 8px 32px rgba(108,99,255,.2)}
.product-img{aspect-ratio:1.2;background:var(--bg3);display:flex;align-items:center;justify-content:center;font-size:2.8rem;position:relative}
.product-badge{position:absolute;top:.5rem;right:.5rem}
.product-body{padding:.9rem;flex:1;display:flex;flex-direction:column}
.product-cat{font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--accent2);margin-bottom:.3rem}
.product-name{font-size:.875rem;font-weight:600;line-height:1.4;color:var(--text);margin-bottom:.5rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.product-meta{display:flex;align-items:center;gap:.4rem;margin-top:auto}
.product-price{font-size:1rem;font-weight:800;color:var(--accent2)}
.product-rating{font-size:.78rem;color:var(--warn);margin-left:auto}
.empty{text-align:center;padding:4rem 2rem;color:var(--text2)}
.empty-icon{font-size:4rem;margin-bottom:1rem;opacity:.4}
.pagination{display:flex;align-items:center;justify-content:center;gap:.35rem;margin-top:2rem}
.page-btn{width:36px;height:36px;display:flex;align-items:center;justify-content:center;border-radius:var(--rs);font-size:.85rem;font-weight:600;text-decoration:none;color:var(--text2);border:1px solid var(--border);transition:all .15s}
.page-btn:hover{border-color:var(--accent2);color:var(--accent2)}
.page-btn.active{background:var(--accent);border-color:var(--accent);color:#fff}
.page-btn.disabled{opacity:.3;pointer-events:none}
</style>
@endpush

@section('content')

{{-- HERO SEARCH --}}
<div class="hero">
    <h1>⚡ AWS OpenSearch Powered Search</h1>
    <p>Full-text search with fuzzy matching, real-time autocomplete, filters and facets</p>
    <form method="GET" action="{{ route('products.index') }}" id="searchForm">
        @foreach($filters as $k => $v)
            @if($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
        @endforeach
        <input type="hidden" name="sort" value="{{ $sort }}">
        <div class="search-wrap">
            <span class="search-icon">🔍</span>
            <input
                type="text"
                name="q"
                id="searchInput"
                class="search-input"
                value="{{ $keyword }}"
                placeholder="Search products, brands, categories..."
                autocomplete="off"
            >
            <button type="submit" class="search-btn">Search</button>
            <div class="ac-list" id="acList"></div>
        </div>
    </form>
</div>

{{-- MAIN LAYOUT --}}
<div class="layout">

    {{-- SIDEBAR --}}
    <aside>
        <div class="card">

            @if(!empty($facets['categories']))
            <div class="sidebar-section">
                <div class="sidebar-title">Category</div>
                @foreach($facets['categories'] as $cat)
                    <a href="{{ request()->fullUrlWithQuery(['category' => $cat['key'], 'page' => 1]) }}"
                       class="f-link {{ ($filters['category'] ?? '') === $cat['key'] ? 'active' : '' }}">
                        {{ $cat['key'] }}
                        <span class="f-count">{{ $cat['doc_count'] }}</span>
                    </a>
                @endforeach
            </div>
            @endif

            @if(!empty($facets['brands']))
            <div class="sidebar-section">
                <div class="sidebar-title">Brand</div>
                @foreach(array_slice($facets['brands'], 0, 8) as $brand)
                    <a href="{{ request()->fullUrlWithQuery(['brand' => $brand['key'], 'page' => 1]) }}"
                       class="f-link {{ ($filters['brand'] ?? '') === $brand['key'] ? 'active' : '' }}">
                        {{ $brand['key'] }}
                        <span class="f-count">{{ $brand['doc_count'] }}</span>
                    </a>
                @endforeach
            </div>
            @endif

            <div class="sidebar-section">
                <div class="sidebar-title">Price (₹)</div>
                <form method="GET" action="{{ route('products.index') }}">
                    <input type="hidden" name="q" value="{{ $keyword }}">
                    <input type="hidden" name="sort" value="{{ $sort }}">
                    @if(!empty($filters['category']))<input type="hidden" name="category" value="{{ $filters['category'] }}">@endif
                    @if(!empty($filters['brand']))<input type="hidden" name="brand" value="{{ $filters['brand'] }}">@endif
                    @if(!empty($filters['in_stock']))<input type="hidden" name="in_stock" value="1">@endif
                    <div class="price-row">
                        <input type="number" name="min_price" class="p-input" placeholder="Min" value="{{ $filters['min_price'] ?? '' }}">
                        <input type="number" name="max_price" class="p-input" placeholder="Max" value="{{ $filters['max_price'] ?? '' }}">
                    </div>
                    <button type="submit" class="btn btn-outline" style="width:100%;justify-content:center;margin-top:.5rem;font-size:.8rem">Apply</button>
                </form>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Availability</div>
                <a href="{{ request()->fullUrlWithQuery(['in_stock' => empty($filters['in_stock']) ? 1 : null, 'page' => 1]) }}"
                   style="display:flex;align-items:center;gap:.6rem;padding:.38rem .7rem;border-radius:var(--rs);color:var(--text2);font-size:.875rem;text-decoration:none;transition:all .15s">
                    <span style="width:32px;height:18px;background:{{ !empty($filters['in_stock']) ? 'var(--accent)' : 'var(--border)' }};border-radius:999px;position:relative;flex-shrink:0;transition:background .2s;display:inline-block">
                        <span style="position:absolute;top:2px;{{ !empty($filters['in_stock']) ? 'left:14px' : 'left:2px' }};width:14px;height:14px;background:#fff;border-radius:50%;transition:left .2s;display:block"></span>
                    </span>
                    In Stock Only
                    @if(!empty($facets['in_stock']))
                        <span class="f-count">{{ $facets['in_stock'] }}</span>
                    @endif
                </a>
            </div>

            @if(!empty($filters) || $keyword)
                <a href="{{ route('products.index') }}" class="clear-btn">✕ Clear filters</a>
            @endif

        </div>
    </aside>

    {{-- RESULTS --}}
    <div>
        <div class="results-header">
            <div class="results-count">
                @if($keyword)
                    <strong>{{ number_format($total) }}</strong> results for "<strong>{{ e($keyword) }}</strong>"
                @else
                    <strong>{{ number_format($total) }}</strong> products
                @endif
            </div>
            <form method="GET" action="{{ route('products.index') }}">
                <input type="hidden" name="q" value="{{ $keyword }}">
                @foreach($filters as $k => $v)
                    @if($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                @endforeach
                <select name="sort" class="sort-select" onchange="this.form.submit()">
                    <option value="relevance"  {{ $sort==='relevance'  ? 'selected' : '' }}>Most Relevant</option>
                    <option value="newest"     {{ $sort==='newest'     ? 'selected' : '' }}>Newest First</option>
                    <option value="price_asc"  {{ $sort==='price_asc'  ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_desc" {{ $sort==='price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="name"       {{ $sort==='name'       ? 'selected' : '' }}>Name A-Z</option>
                    <option value="rating"     {{ $sort==='rating'     ? 'selected' : '' }}>Top Rated</option>
                </select>
            </form>
        </div>

        @if(count($products) > 0)
            <div class="grid">
                @foreach($products as $p)
                    @php
                        $name  = $p['_highlight']['name'][0] ?? e($p['name']);
                        $icons = ['Electronics'=>'💻','Laptops'=>'🖥️','Smartphones'=>'📱','Home'=>'🏠','Books'=>'📚','Sports'=>'🏃','Clothing'=>'👕','Cameras'=>'📷','Gaming'=>'🎮','Office'=>'🪑'];
                        $icon  = $icons[$p['category']] ?? '📦';
                    @endphp
                    <a href="{{ route('products.show', $p['id']) }}" class="product-card">
                        <div class="product-img">
                            {{ $icon }}
                            <div class="product-badge">
                                @if(!$p['in_stock'])
                                    <span class="badge badge-red">Out of Stock</span>
                                @elseif($p['stock'] <= 5)
                                    <span class="badge badge-red">Only {{ $p['stock'] }} left</span>
                                @endif
                            </div>
                        </div>
                        <div class="product-body">
                            <div class="product-cat">{{ $p['category'] }}</div>
                            <div class="product-name">{!! $name !!}</div>
                            <div class="product-meta">
                                <span class="product-price">₹{{ number_format($p['price']) }}</span>
                                @if(!empty($p['rating']))
                                    <span class="product-rating">★ {{ number_format($p['rating'], 1) }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            @if($total_pages > 1)
                <div class="pagination">
                    <a href="{{ request()->fullUrlWithQuery(['page' => max(1, $page - 1)]) }}"
                       class="page-btn {{ $page <= 1 ? 'disabled' : '' }}">←</a>
                    @for($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++)
                        <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}"
                           class="page-btn {{ $i === $page ? 'active' : '' }}">{{ $i }}</a>
                    @endfor
                    <a href="{{ request()->fullUrlWithQuery(['page' => min($total_pages, $page + 1)]) }}"
                       class="page-btn {{ $page >= $total_pages ? 'disabled' : '' }}">→</a>
                </div>
            @endif

        @else
            <div class="empty">
                <div class="empty-icon">🔍</div>
                <h3>No results found</h3>
                <p style="margin-top:.5rem">Try a different keyword or remove some filters.</p>
                @if($keyword || !empty($filters))
                    <a href="{{ route('products.index') }}" class="btn btn-outline" style="margin-top:1.5rem">Clear search</a>
                @endif
            </div>
        @endif
    </div>

</div>

@endsection

@push('scripts')
<script>
const input = document.getElementById('searchInput');
const list  = document.getElementById('acList');
let timer;

input.addEventListener('input', function() {
    clearTimeout(timer);
    const q = this.value.trim();
    if (q.length < 2) {
        list.classList.remove('show');
        return;
    }
    timer = setTimeout(async () => {
        try {
            const r = await fetch('/api/autocomplete?q=' + encodeURIComponent(q));
            const d = await r.json();
            if (!d.suggestions || !d.suggestions.length) {
                list.classList.remove('show');
                return;
            }
            const icons = {
                Electronics:'💻', Laptops:'🖥️', Smartphones:'📱',
                Home:'🏠', Books:'📚', Sports:'🏃', Clothing:'👕',
                Cameras:'📷', Gaming:'🎮', Office:'🪑'
            };
            list.innerHTML = d.suggestions.map(s => `
                <a class="ac-item" href="/products/${s.id}">
                    <div class="ac-icon">${icons[s.category] || '📦'}</div>
                    <div>
                        <div class="ac-name">${s.highlighted_name}</div>
                        <div class="ac-meta">${s.category}${s.brand ? ' · ' + s.brand : ''}</div>
                    </div>
                    <div class="ac-price">₹${Number(s.price).toLocaleString('en-IN')}</div>
                </a>
            `).join('');
            list.classList.add('show');
        } catch(e) {
            list.classList.remove('show');
        }
    }, 220);
});

document.addEventListener('click', function(e) {
    if (!e.target.closest('.search-wrap')) {
        list.classList.remove('show');
    }
});
</script>
@endpush