<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Skincare Glow</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-gs.png') }}">
    <style>
        :root {
            --bg-main: #f7f2ee;
            --accent: #5c2d35;
            --accent-dark: #3b2228;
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
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            background: var(--bg-main);
            color: var(--ink);
        }
        .left {
            background: linear-gradient(145deg, #3b2228 0%, #26161a 100%);
            color: #f8efe9;
            padding: 56px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 36px;
        }
        .brand-logo {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            object-fit: contain;
            background: #fffdfb;
            padding: 4px;
            flex-shrink: 0;
            border: 1px solid rgba(207, 165, 123, 0.45);
        }
        .left h1 {
            font-size: 40px;
            line-height: 1.15;
            margin: 0 0 18px;
            letter-spacing: -0.5px;
        }
        .left p {
            font-size: 15px;
            line-height: 1.6;
            color: #e5c6a8;
            max-width: 460px;
            margin: 0 0 32px;
        }
        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }
        .feat {
            background: rgba(255, 253, 251, 0.08);
            border: 1px solid rgba(207, 165, 123, 0.28);
            border-radius: 14px;
            padding: 14px;
            font-size: 12px;
            line-height: 1.4;
        }
        .feat strong { display: block; font-size: 13px; margin-bottom: 4px; color: #fffdfb; }
        .right {
            background: #fffdfb;
            padding: 56px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .form-box { max-width: 380px; width: 100%; margin: 0 auto; }
        .tag {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            color: var(--accent);
            background: var(--accent-soft);
            border: 1px solid var(--line);
            padding: 6px 12px;
            border-radius: 999px;
            margin-bottom: 14px;
        }
        .right h2 { font-size: 28px; margin: 0 0 8px; }
        .sub { color: var(--muted); font-size: 14px; margin: 0 0 28px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #3d2a2e; }
        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--line);
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 16px;
            background: #fffdfb;
            color: var(--ink);
        }
        input:focus {
            outline: none;
            border-color: var(--accent);
        }
        .btn {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 12px;
            background: var(--accent);
            color: #f8efe9;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
        }
        .btn:hover { background: var(--accent-dark); }
        .divider {
            text-align: center;
            font-size: 11px;
            color: #9e8a8f;
            letter-spacing: 0.8px;
            margin: 26px 0 14px;
        }
        .demo-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .demo {
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 10px 12px;
            background: #fffdfb;
            text-align: left;
            color: var(--ink);
            font-size: 12px;
            cursor: pointer;
            font-family: inherit;
        }
        .demo:hover {
            border-color: var(--accent);
            background: var(--accent-soft);
        }
        .demo strong { display: block; font-size: 13px; margin-bottom: 2px; }
        @media (max-width: 900px) {
            body { grid-template-columns: 1fr; }
            .features { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <section class="left">
        <div class="brand">
            <img src="{{ asset('images/logo-gs.png') }}" alt="GlowStock" class="brand-logo">
            <div>
                <div style="font-weight:700; font-size:15px;">SKINCARE GLOW</div>
                <div style="font-size:12px; color:#e5c6a8;">Inventory &amp; Service POS</div>
            </div>
        </div>
        <h1>Kelola Stok Skincare &amp; Layanan Klinik Tanpa Takut Kadaluwarsa.</h1>
        <p>Dilengkapi sistem otomatis FEFO (First Expired, First Out) untuk peringatan batch kritis, kasir terpadu produk &amp; treatment, serta cetak struk thermal 80mm.</p>
        <div class="features">
            <div class="feat"><strong>Metode Stok</strong>Auto FEFO</div>
            <div class="feat"><strong>Alert Batch</strong>&le; 90 Hari</div>
            <div class="feat"><strong>Struk Kasir</strong>Thermal 80mm</div>
        </div>
    </section>

    <section class="right">
        <div class="form-box">
            <span class="tag">&bull; Akses Sistem Klinik</span>
            <h2>Selamat Datang Kembali</h2>
            <p class="sub">Masuk ke akun Anda untuk mengelola stok dan transaksi.</p>

            <form id="loginForm" action="{{ route('login.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="role" id="roleInput" value="admin">

                <label for="email">Email Klinik</label>
                <input id="email" name="email" type="email" value="admin@skincareglow.id" required>

                <label for="password">Kata Sandi</label>
                <input id="password" name="password" type="password" value="password123" required>

                <button type="submit" class="btn">Masuk &rarr;</button>
            </form>

            <div class="divider">QUICK DEMO LOGIN</div>
            <div class="demo-grid">
                <button type="button" class="demo" onclick="demoLogin('admin', 'admin@skincareglow.id')">
                    <strong>Admin Klinik</strong>
                    Akses penuh &amp; tarik stok
                </button>
                <button type="button" class="demo" onclick="demoLogin('kasir', 'kasir@skincareglow.id')">
                    <strong>Kasir / FO</strong>
                    Fokus POS &amp; riwayat
                </button>
            </div>
        </div>
    </section>

    <script>
        function demoLogin(role, email) {
            document.getElementById('roleInput').value = role;
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password123';
            document.getElementById('loginForm').submit();
        }
    </script>
</body>
</html>