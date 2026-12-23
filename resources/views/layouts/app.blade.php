<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowStock — Inventory &amp; Service POS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-gs.png') }}">
    <style>
        :root {
            --bg-main: #f7f2ee;
            --surface: #fffdfb;
            --accent: #a45a63;
            --accent-dark: #5c2d35;
            --accent-gold: #cfa57b;
            --accent-soft: #f5ebe6;
            --ink: #2a1d1f;
            --muted: #786568;
            --line: #e6d8d2;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: system-ui, -apple-system, sans-serif;
            background: var(--bg-main);
            color: var(--ink);
            display: flex;
        }
        aside {
            width: 256px;
            flex-shrink: 0;
            background: linear-gradient(180deg, #3b2228 0%, #26161a 100%);
            color: #f8efe9;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            border-right: 1px solid rgba(207, 165, 123, 0.22);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 8px 18px;
            border-bottom: 1px solid rgba(248, 239, 233, 0.14);
            margin-bottom: 8px;
        }
        .brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            object-fit: contain;
            background: #fffdfb;
            padding: 4px;
            flex-shrink: 0;
            border: 1px solid rgba(207, 165, 123, 0.45);
        }
        aside a {
            color: #efe3dc;
            text-decoration: none;
            padding: 11px 14px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: background .15s ease, color .15s ease;
        }
        aside a svg { width: 18px; height: 18px; flex-shrink: 0; }
        aside a:hover { background: rgba(207, 165, 123, 0.14); }
        aside a.active {
            background: #fffdfb;
            color: var(--accent-dark);
            font-weight: 700;
            box-shadow: 0 6px 16px rgba(0,0,0,0.16);
        }
        .nav-badge {
            margin-left: auto;
            background: #d9485f;
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 999px;
            line-height: 1.2;
        }
        aside a.active .nav-badge { background: var(--accent-dark); color: #fffdfb; }
        .cashier-box {
            margin-top: 10px;
            padding: 12px;
            border-radius: 14px;
            background: rgba(255, 253, 251, 0.06);
            border: 1px solid rgba(207, 165, 123, 0.25);
        }
        .cashier-title {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: #e5c6a8;
            margin-bottom: 8px;
            font-weight: 700;
        }
        .cashier-pills { display: flex; gap: 6px; }
        .cashier-pill {
            flex: 1;
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            padding: 7px 8px;
            border-radius: 999px;
            background: transparent;
            color: #f8efe9;
            border: 1px solid rgba(248, 239, 233, 0.28);
            cursor: pointer;
            font-family: inherit;
        }
        .cashier-pill.active {
            background: #cfa57b;
            color: #26161a;
            border-color: #cfa57b;
        }
        .side-footer {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid rgba(248, 239, 233, 0.14);
            font-size: 12px;
            color: #dfd0c8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .side-meta { line-height: 1.45; min-width: 0; }
        .logout-btn {
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid rgba(207, 165, 123, 0.35);
            background: rgba(255, 253, 251, 0.08);
            color: #fffdfb;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            flex-shrink: 0;
        }
        main { flex: 1; padding: 28px 32px; min-width: 0; }
        @media (max-width: 900px) {
            body { flex-direction: column; }
            aside { width: 100%; }
            main { padding: 20px; }
        }
    </style>
</head>
<body>
    @php $activeCashier = session('active_cashier', 'Selga'); @endphp
    <aside>
        <div class="brand">
            <img src="{{ asset('images/logo-gs.png') }}" alt="GlowStock" class="brand-logo">
            <div>
                <div style="font-weight:800; font-size:15px;">GlowStock</div>
                <div style="font-size:11px; color:#e5c6a8;">Inventory &amp; Service POS</div>
            </div>
        </div>

        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            <span>Stok &amp; Kadaluwarsa</span>
            @if(!empty($criticalCount ?? 0))
                <span class="nav-badge">{{ $criticalCount }}</span>
            @endif
        </a>
        <a href="{{ route('pos.index') }}" class="{{ request()->routeIs('pos.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 10h20"/></svg>
            <span>Kasir (POS)</span>
        </a>
        <a href="{{ route('transactions.index') }}" class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16l4-2 4 2 4-2 4 2V8z"/></svg>
            <span>Riwayat Transaksi</span>
        </a>
        <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06-.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            <span>Pengaturan</span>
        </a>

        <div class="cashier-box">
            <div class="cashier-title">Tim Kasir Aktif</div>
            <div class="cashier-pills">
                <button type="button" class="cashier-pill {{ $activeCashier === 'Selga' ? 'active' : '' }}" onclick="setCashier('Selga')">Selga</button>
                <button type="button" class="cashier-pill {{ $activeCashier === 'Awa' ? 'active' : '' }}" onclick="setCashier('Awa')">Awa</button>
            </div>
        </div>

        <div class="side-footer">
            <div class="side-meta">
                <div>Role: <strong>{{ strtoupper(session('demo_role', 'admin')) }}</strong></div>
                <div>Kasir: <strong id="sidebarCashierLabel">{{ $activeCashier }}</strong></div>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </aside>

    <main>
        @yield('content')
    </main>

    <script>
        function setCashier(name) {
            fetch("{{ route('pos.cashier') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ cashier: name })
            }).then(() => {
                document.querySelectorAll('.cashier-pill').forEach(el => {
                    el.classList.toggle('active', el.textContent.trim() === name);
                });
                const sideLbl = document.getElementById('sidebarCashierLabel');
                if (sideLbl) sideLbl.textContent = name;
            });
        }
    </script>
</body>
</html>