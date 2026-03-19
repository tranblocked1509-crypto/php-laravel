<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Quan ly san pham')</title>
    <style>
        :root { --bg:#f6f7fb; --card:#fff; --text:#1f2937; --muted:#6b7280; --line:#e5e7eb; --primary:#2563eb; }
        * { box-sizing: border-box; }
        body { margin:0; font-family: Arial, Helvetica, sans-serif; background: var(--bg); color: var(--text); }
        a { color: var(--primary); text-decoration: none; }
        a:hover { text-decoration: underline; }
        .wrap { max-width: 980px; margin: 0 auto; padding: 18px; }
        .topbar { background: var(--card); border: 1px solid var(--line); border-radius: 10px; padding: 12px 14px; display:flex; align-items:center; justify-content:space-between; }
        .brand { font-weight: 700; color: var(--text); }
        .grid { margin-top: 14px; display:grid; grid-template-columns: 240px 1fr; gap: 14px; }
        @media (max-width: 760px) { .grid { grid-template-columns: 1fr; } }
        .card { background: var(--card); border: 1px solid var(--line); border-radius: 10px; }
        .card-hd { padding: 10px 12px; border-bottom: 1px solid var(--line); font-weight: 700; }
        .card-bd { padding: 12px; }
        .alert { padding: 10px 12px; border-radius: 10px; border: 1px solid var(--line); background: #fff; margin: 12px 0; }
        .alert-success { border-color: #bbf7d0; background: #f0fdf4; }
        .alert-error { border-color: #fecaca; background: #fff1f2; }
        .btn { display:inline-block; padding: 8px 12px; border-radius: 10px; border: 1px solid var(--line); background: #fff; color: var(--text); cursor:pointer; }
        .btn-primary { background: var(--primary); border-color: var(--primary); color: #fff; }
        .btn:hover { filter: brightness(0.98); text-decoration: none; }
        .field { margin: 10px 0; }
        label { display:block; font-size: 13px; color: var(--muted); margin-bottom: 6px; }
        input, select { width: 100%; padding: 9px 10px; border-radius: 10px; border: 1px solid var(--line); background: #fff; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 8px; border-bottom: 1px solid var(--line); text-align: left; vertical-align: top; }
        th { color: var(--muted); font-size: 13px; background: #fafafa; }
        .actions { display:flex; gap:8px; align-items:center; flex-wrap: wrap; }
        .muted { color: var(--muted); font-size: 13px; }
        .footer { margin-top: 14px; text-align: center; color: var(--muted); font-size: 12px; }
        hr { border:0; border-top:1px solid var(--line); margin: 12px 0; }
        ul { margin: 8px 0; padding-left: 18px; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="topbar">
            <a class="brand" href="{{ route('sanpham.index') }}">Shop</a>
            <div class="muted">Quan ly san pham</div>
        </div>

        @if (session('success'))
            <div class="alert alert-success"><strong>{{ session('success') }}</strong></div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Du lieu chua hop le:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid">
            <div>
                @yield('sidebar')
            </div>
            <div>
                @yield('content')
            </div>
        </div>

    </div>
</body>
</html>

