<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SearchHub')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{--bg:#0a0a0f;--bg2:#111118;--bg3:#1a1a24;--border:#2a2a3a;--accent:#6c63ff;--accent2:#a78bfa;--green:#34d399;--text:#e8e8f0;--text2:#9090a8;--text3:#5a5a72;--danger:#f87171;--warn:#fbbf24;--card:#13131e;--r:12px;--rs:8px}
        body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;line-height:1.6}
        nav{background:rgba(10,10,15,.9);backdrop-filter:blur(16px);border-bottom:1px solid var(--border);position:sticky;top:0;z-index:100;padding:0 2rem}
        .nav-inner{max-width:1400px;margin:0 auto;display:flex;align-items:center;height:64px;gap:2rem}
        .brand{font-size:1.2rem;font-weight:700;text-decoration:none;color:var(--text);display:flex;align-items:center;gap:.6rem}
        .brand-icon{width:32px;height:32px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:8px;display:grid;place-items:center;font-size:1rem}
        .nav-links{display:flex;gap:.25rem;margin-left:auto}
        .nav-link{padding:.5rem .9rem;color:var(--text2);font-size:.875rem;font-weight:500;text-decoration:none;border-radius:var(--rs);transition:all .15s}
        .nav-link:hover{background:var(--bg3);color:var(--text)}
        .nav-link.primary{background:var(--accent);color:#fff}
        .nav-link.primary:hover{background:#5850d8}
        main{max-width:1400px;margin:0 auto;padding:2rem}
        .alert{padding:.9rem 1.2rem;border-radius:var(--rs);margin-bottom:1.5rem;font-size:.9rem;font-weight:500}
        .alert-success{background:rgba(52,211,153,.1);border:1px solid rgba(52,211,153,.3);color:var(--green)}
        .alert-error{background:rgba(248,113,113,.1);border:1px solid rgba(248,113,113,.3);color:var(--danger)}
        .btn{display:inline-flex;align-items:center;gap:.5rem;padding:.6rem 1.2rem;border-radius:var(--rs);font-size:.875rem;font-weight:600;cursor:pointer;border:none;text-decoration:none;transition:all .15s;font-family:inherit}
        .btn-primary{background:var(--accent);color:#fff}.btn-primary:hover{background:#5850d8;transform:translateY(-1px)}
        .btn-outline{background:transparent;border:1px solid var(--border);color:var(--text2)}.btn-outline:hover{border-color:var(--accent);color:var(--accent)}
        .btn-danger{background:rgba(248,113,113,.15);color:var(--danger);border:1px solid rgba(248,113,113,.3)}.btn-danger:hover{background:rgba(248,113,113,.25)}
        .btn-lg{padding:.8rem 1.8rem;font-size:1rem}
        .card{background:var(--card);border:1px solid var(--border);border-radius:var(--r);padding:1.5rem}
        .badge{display:inline-flex;align-items:center;padding:.2rem .6rem;border-radius:999px;font-size:.75rem;font-weight:600}
        .badge-green{background:rgba(52,211,153,.15);color:var(--green)}
        .badge-red{background:rgba(248,113,113,.15);color:var(--danger)}
        .badge-accent{background:rgba(108,99,255,.2);color:var(--accent2)}
        .form-group{margin-bottom:1.25rem}
        .form-label{display:block;font-size:.85rem;font-weight:600;color:var(--text2);margin-bottom:.4rem}
        .form-control{width:100%;background:var(--bg3);border:1px solid var(--border);border-radius:var(--rs);color:var(--text);padding:.65rem 1rem;font-size:.9rem;font-family:inherit;transition:border-color .15s;outline:none}
        .form-control:focus{border-color:var(--accent)}
        .form-control::placeholder{color:var(--text3)}
        .form-error{color:var(--danger);font-size:.8rem;margin-top:.3rem}
        footer{border-top:1px solid var(--border);padding:2rem;text-align:center;color:var(--text3);font-size:.85rem;margin-top:4rem}
        mark{background:rgba(108,99,255,.25);color:var(--accent2);border-radius:3px;padding:0 2px}
        select.form-control{cursor:pointer}
    </style>
    @stack('head')
</head>
<body>
<nav>
    <div class="nav-inner">
        <a class="brand" href="{{ route('products.index') }}">
            <div class="brand-icon">⚡</div> SearchHub
        </a>
        <div class="nav-links">
            <a href="{{ route('products.index') }}" class="nav-link">Search</a>
            <a href="{{ route('products.create') }}" class="nav-link primary">+ Add Product</a>
        </div>
    </div>
</nav>
<main>
    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">✗ {{ session('error') }}</div>
    @endif
    @yield('content')
</main>
<footer>Laravel + AWS OpenSearch — Full-text search project</footer>
@stack('scripts')
</body>
</html>