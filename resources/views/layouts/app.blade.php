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
            gap: 8px;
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
            display: block;
            transition: background .15s ease;
        }
        aside a:hover {
            background: rgba(207, 165, 123, 0.14);
        }
        aside a.active {
            background: #fffdfb;
            color: var(--accent-dark);
            font-weight: 700;
            box-shadow: 0 6px 16px rgba(0,0,0,0.16);
        }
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
        .cashier-pills {
            display: flex;
            gap: 6px;
        }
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
        .side-meta {
            line-height: 1.45;
            min-width: 0;
        }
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
        .logout-btn:hover {
            background: rgba(207, 165, 123, 0.2);
        }
        main {
            flex: 1;
            padding: 28px 32px;
            min-width: 0;
        }
        .pos-decor-strip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            background: linear-gradient(120deg, #fffdfb 0%, #f6ece6 100%);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 12px 16px;
            margin-bottom: 18px;
        }
        .pos-decor-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .pos-face-badge {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: var(--accent-soft);
            border: 1px solid var(--line);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }
        .pos-staff-select {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .staff-btn {
            padding: 7px 12px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: #fffdfb;
            color: var(--ink);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }
        .staff-btn.active {
            background: var(--accent-dark);
            color: #fffdfb;
            border-color: var(--accent-dark);
        }
        @media (max-width: 900px) {
            body { flex-direction: column; }
            aside { width: 100%; }
            main { padding: 20px; }
            .pos-decor-strip { flex-direction: column; align-items: flex-start; }
        }
        @media print {
            aside, .pos-decor-strip { display: none !important; }
            main { padding: 0 !important; }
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

        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Stok &amp; Kadaluwarsa</a>
        <a href="{{ route('pos.index') }}" class="{{ request()->routeIs('pos.*') ? 'active' : '' }}">Kasir (POS)</a>
        <a href="{{ route('transactions.index') }}" class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}">Riwayat Transaksi</a>
        <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">Pengaturan</a>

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
        @if(request()->routeIs('pos.*'))
            <div class="pos-decor-strip">
                <div class="pos-decor-left">
                    <div class="pos-face-badge" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16 5C10.8 5 7.5 9.2 7.5 14.8C7.5 21.4 11.4 26.5 16 26.5C20.6 26.5 24.5 21.4 24.5 14.8C24.5 9.2 21.2 5 16 5Z" stroke="#5c2d35" stroke-width="1.8"/>
                            <path d="M11.5 14.5C12.3 13.7 13.4 13.7 14.2 14.5M17.8 14.5C18.6 13.7 19.7 13.7 20.5 14.5" stroke="#5c2d35" stroke-width="1.7" stroke-linecap="round"/>
                            <path d="M13.5 20.2C14.8 21.4 17.2 21.4 18.5 20.2" stroke="#a45a63" stroke-width="1.7" stroke-linecap="round"/>
                            <circle cx="10.8" cy="17.8" r="1.5" fill="#e6c3b8"/>
                            <circle cx="21.2" cy="17.8" r="1.5" fill="#e6c3b8"/>
                            <path d="M26.5 6.5L27.2 8.2L29 8.9L27.2 9.6L26.5 11.3L25.8 9.6L24 8.9L25.8 8.2L26.5 6.5Z" fill="#cfa57b"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-weight:800;font-size:14px;">Counter Kasir Skincare Glow</div>
                        <div style="font-size:12px;color:var(--muted);">Petugas bertugas: <strong id="posCashierLabel">{{ $activeCashier }}</strong></div>
                    </div>
                </div>
                <div class="pos-staff-select">
                    <button type="button" class="staff-btn {{ $activeCashier === 'Selga' ? 'active' : '' }}" onclick="setCashier('Selga')">Kasir: Selga</button>
                    <button type="button" class="staff-btn {{ $activeCashier === 'Awa' ? 'active' : '' }}" onclick="setCashier('Awa')">Kasir: Awa</button>
                </div>
            </div>
        @endif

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
                document.querySelectorAll('.staff-btn').forEach(el => {
                    el.classList.toggle('active', el.textContent.includes(name));
                });
                const sideLbl = document.getElementById('sidebarCashierLabel');
                const posLbl = document.getElementById('posCashierLabel');
                if (sideLbl) sideLbl.textContent = name;
                if (posLbl) posLbl.textContent = name;
                const cashierInput = document.getElementById('cashierInput');
                if (cashierInput) cashierInput.value = name;
            });
        }
    </script>
</body>
</html>