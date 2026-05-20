<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SMS') — {{ config('app.name', 'Stock Management') }}</title>
    <style>
        :root { --bg: #0f172a; --card: #1e293b; --text: #f1f5f9; --muted: #94a3b8; --accent: #38bdf8; --ok: #34d399; --danger: #f87171; --border: #334155; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; background: var(--bg); color: var(--text); line-height: 1.5; min-height: 100vh; display: flex; flex-direction: column; }
        a { color: var(--accent); text-decoration: none; }
        a:hover { text-decoration: underline; }
        header { background: var(--card); border-bottom: 1px solid var(--border); padding: 0.75rem 1.25rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; }
        header nav { display: flex; flex-wrap: wrap; gap: 0.75rem 1rem; align-items: center; }
        header nav a { font-weight: 600; color: var(--text); }
        header nav a:hover { color: var(--accent); text-decoration: none; }
        main { flex: 1; padding: 1.5rem; max-width: 1100px; margin: 0 auto; width: 100%; }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 10px; padding: 1.25rem 1.5rem; margin-bottom: 1rem; }
        h1 { font-size: 1.35rem; margin: 0 0 1rem; }
        label { display: block; font-size: 0.85rem; color: var(--muted); margin-bottom: 0.25rem; }
        input, select, textarea { width: 100%; max-width: 420px; padding: 0.5rem 0.65rem; border-radius: 6px; border: 1px solid var(--border); background: #0b1220; color: var(--text); margin-bottom: 0.85rem; }
        textarea { max-width: 100%; min-height: 80px; }
        button, .btn { display: inline-block; padding: 0.5rem 1rem; border-radius: 6px; border: none; background: var(--accent); color: #0f172a; font-weight: 700; cursor: pointer; text-decoration: none; }
        button.secondary, .btn.secondary { background: var(--border); color: var(--text); }
        button.danger { background: var(--danger); color: #0f172a; }
        .row { display: flex; flex-wrap: wrap; gap: 1rem; align-items: flex-end; }
        .field { flex: 1; min-width: 180px; }
        .status { background: rgba(52, 211, 153, 0.15); border: 1px solid var(--ok); color: var(--ok); padding: 0.65rem 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .error { color: var(--danger); font-size: 0.9rem; margin-top: -0.5rem; margin-bottom: 0.5rem; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th, td { text-align: left; padding: 0.5rem 0.6rem; border-bottom: 1px solid var(--border); }
        th { color: var(--muted); font-weight: 600; }
        .actions { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        footer.app-footer { margin-top: auto; padding: 1rem 1.25rem; font-size: 0.8rem; color: var(--muted); border-top: 1px solid var(--border); text-align: center; }
        .muted { color: var(--muted); font-size: 0.9rem; }
        .sig-line { border-bottom: 1px solid var(--text); min-width: 200px; display: inline-block; margin-top: 2rem; height: 1.25rem; }
    </style>
    @stack('styles')
</head>
<body>
@if(auth()->check())
    <header>
        <strong>SMS</strong>
        <nav>
            <a href="{{ route('product-in.create') }}">Product_In</a>
            <a href="{{ route('trainers.create') }}">Trainer</a>
            <a href="{{ route('stock-out.index') }}">Stock_Out</a>
            <a href="{{ route('reports.index') }}">Report</a>
            <span class="muted">|</span>
            <span class="muted">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="post" style="display:inline;margin:0;">
                @csrf
                <button type="submit" class="secondary" style="padding:0.35rem 0.75rem;font-size:0.85rem;">Log out</button>
            </form>
        </nav>
    </header>
@endif
<main>
    @if(session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif
    @yield('content')
</main>
<footer class="app-footer">
    Stock Management System (SMS) — session-secured storekeeper workspace
</footer>
@stack('scripts')
</body>
</html>
