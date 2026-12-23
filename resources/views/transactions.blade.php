@extends('layouts.app')
@section('content')
    @php
        $cfg = session('glow_settings', [
            'clinic_name' => 'SKINCARE GLOW',
            'clinic_sub' => 'Klinik Kecantikan & Skincare POS',
            'phone' => '0812-3456-7890',
            'address' => 'Jl. Majapahit No. 605, Semarang',
            'footer' => 'Terima kasih sudah glowing bareng Skincare Glow.',
        ]);
    @endphp

    <style>
        .head-row { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px; }
        .omzet-card {
            background:linear-gradient(135deg,#3b2228 0%,#26161a 100%);
            color:#f8efe9; border-radius:16px; padding:16px 22px; min-width:230px;
            border:1px solid rgba(207,165,123,.35);
            box-shadow:0 10px 24px rgba(38,22,26,0.18);
        }
        .card { background:#fffdfb; border:1px solid var(--line); border-radius:16px; padding:18px; }
        .filter-wrap { display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin-bottom:14px; }
        .filter-row { display:flex; flex-wrap:wrap; gap:10px; flex:1; min-width:260px; }
        .filter-row input, .filter-row select {
            padding:9px 12px; border:1px solid var(--line); border-radius:10px;
            font-size:13px; background:#fffdfb; color:var(--ink);
        }
        table { width:100%; border-collapse:collapse; font-size:13px; }
        th, td { padding:12px 10px; border-top:1px solid var(--line); text-align:left; }
        th { border-top:none; color:var(--muted); font-size:11px; letter-spacing:.4px; }
        .link-btn { color:var(--accent-dark); font-weight:700; text-decoration:none; }
        .link-btn:hover { text-decoration:underline; }
        .cashier-badge {
            display:inline-block; background:var(--accent-soft); color:var(--accent-dark);
            border:1px solid var(--line); padding:2px 9px; border-radius:999px;
            font-size:11.5px; font-weight:700;
        }
        .reset-btn {
            padding:9px 14px; border-radius:10px; border:1px solid var(--line);
            background:#fffdfb; color:var(--accent-dark); font-weight:700; cursor:pointer;
        }
        .reset-btn:hover { background:var(--accent-soft); }
        .receipt-modal {
            position:fixed; inset:0; background:rgba(38,22,26,0.58);
            backdrop-filter:blur(3px); display:grid; place-items:center; z-index:60; padding:16px;
        }
        .receipt-card {
            width:340px; max-width:100%; background:#fffdfb; color:#2a1d1f;
            border:1px solid #e6d8d2; border-radius:20px; overflow:hidden;
            box-shadow:0 18px 42px rgba(38,22,26,0.32);
            font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace;
        }
        .rc-top-wave { height:7px; background:linear-gradient(90deg,#cfa57b,#5c2d35,#e5c6a8,#3b2228); }
        .rc-header { text-align:center; padding:16px 18px 10px; }
        .rc-logo {
            width:46px; height:46px; object-fit:contain; background:#f7f2ee;
            border:1px solid #e6d8d2; border-radius:14px; padding:5px; margin-bottom:7px;
        }
        .rc-title { font-family:system-ui,-apple-system,sans-serif; font-weight:800; font-size:15px; letter-spacing:1.3px; color:#5c2d35; }
        .rc-sub { font-family:system-ui,-apple-system,sans-serif; font-size:11px; color:#786568; margin-top:2px; }
        .rc-meta { font-size:10px; color:#8e797d; margin-top:5px; line-height:1.4; }
        .rc-dash { border-top:1.5px dashed #dfd0c8; margin:0 16px; }
        .rc-info, .rc-totals { padding:10px 18px; font-size:11.5px; display:grid; gap:5px; }
        .rc-info > div, .rc-totals > div { display:flex; justify-content:space-between; align-items:center; gap:8px; }
        .rc-info span:first-child, .rc-totals span:first-child { color:#786568; }
        .rc-pill {
            background:#f7f2ee; color:#5c2d35; border:1px solid #e6d8d2;
            padding:1px 8px; border-radius:999px; font-weight:700; font-size:10.5px;
        }
        .rc-items { padding:10px 18px; display:grid; gap:9px; }
        .rc-item-row { display:flex; justify-content:space-between; align-items:flex-start; gap:10px; font-size:11.5px; font-weight:700; }
        .rc-item-name { font-family:system-ui,-apple-system,sans-serif; line-height:1.35; }
        .rc-item-price { white-space:nowrap; flex-shrink:0; }
        .rc-item-sub { font-size:10px; color:#786568; margin-top:2px; line-height:1.35; }
        .rc-grand {
            font-family:system-ui,-apple-system,sans-serif; font-size:13.5px; font-weight:800;
            color:#3b2228; padding:6px 0; border-top:1px solid #e6d8d2; border-bottom:1px solid #e6d8d2;
        }
        .rc-footer { padding:12px 18px 14px; text-align:center; font-size:10.5px; color:#786568; }
        .rc-sparkle { font-size:10px; letter-spacing:1.8px; color:#a45a63; font-weight:700; margin-bottom:5px; }
        .rc-footer p { margin:0 0 10px; line-height:1.45; font-family:system-ui,-apple-system,sans-serif; }
        .rc-barcode {
            height:24px; margin:0 auto; width:82%; border-radius:4px;
            background:repeating-linear-gradient(90deg,#2a1d1f 0 2px,transparent 2px 4px,#5c2d35 4px 5px,transparent 5px 8px,#2a1d1f 8px 11px,transparent 11px 13px);
            opacity:.76;
        }
        .rc-actions { display:flex; gap:8px; padding:0 16px 16px; }
        .rc-btn-print { flex:1; padding:9px; border:none; border-radius:10px; background:#3b2228; color:#f8efe9; font-weight:700; cursor:pointer; }
        .rc-btn-print:hover { background:#5c2d35; }
        .rc-btn-close { padding:9px 12px; border:1px solid #e6d8d2; border-radius:10px; text-decoration:none; color:#2a1d1f; background:#fffdfb; font-weight:600; }
        @media print {
            body * { visibility:hidden; }
            .receipt-card, .receipt-card * { visibility:visible; }
            .receipt-card { position:fixed; left:0; top:0; width:80mm; border:none; border-radius:0; box-shadow:none; }
            .rc-actions { display:none !important; }
        }
    </style>

    <div class="head-row">
        <div>
            <h1 style="margin:0; font-size:24px;">Riwayat Transaksi</h1>
            <div style="color:var(--muted); font-size:13px;">Daftar seluruh transaksi penjualan produk &amp; layanan beserta cetak ulang struk.</div>
        </div>
        <div class="omzet-card">
            <div style="font-size:11px; color:#e5c6a8;">Total Omzet (Sesuai Filter)</div>
            <div style="font-size:24px; font-weight:800;">Rp {{ number_format($totalOmzet,0,',','.') }}</div>
            <div style="font-size:12px; color:#efe3dc;">{{ count($transactions) }} transaksi tercatat</div>
        </div>
    </div>

    @if(session('ok'))
        <div style="background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;padding:12px 16px;border-radius:12px;margin-bottom:14px;font-weight:600;">
            {{ session('ok') }}
        </div>
    @endif

    <div class="card">
        <div class="filter-wrap">
            <form method="GET" action="{{ route('transactions.index') }}" class="filter-row">
                <input name="q" value="{{ $q }}" placeholder="Cari invoice / Pelanggan / Kasir..." style="flex:1; min-width:220px;">
                <select name="method" onchange="this.form.submit()">
                    @foreach(['Semua Metode','QRIS','Tunai','Transfer','Kartu'] as $m)
                        <option value="{{ $m }}" @selected($method === $m)>{{ $m }}</option>
                    @endforeach
                </select>
                <button style="padding:9px 14px;border-radius:10px;border:none;background:#3b2228;color:#f8efe9;font-weight:700;cursor:pointer;">Filter</button>
            </form>

            <form method="POST" action="{{ route('transactions.reset') }}" style="margin:0;">
                @csrf
                <button type="submit" class="reset-btn">Reset Riwayat</button>
            </form>
        </div>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>NO. INVOICE</th>
                        <th>TANGGAL</th>
                        <th>PELANGGAN</th>
                        <th>KASIR</th>
                        <th>ITEM</th>
                        <th>METODE</th>
                        <th>TOTAL</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $t)
                        <tr>
                            <td><strong>{{ $t['inv'] }}</strong></td>
                            <td>{{ $t['date'] ?? ('2026-12-22 ' . $t['time']) }}</td>
                            <td>{{ $t['customer'] }}</td>
                            <td><span class="cashier-badge">{{ $t['cashier'] ?? 'Selga' }}</span></td>
                            <td>{{ count($t['items']) }} baris item</td>
                            <td>{{ $t['method'] }}</td>
                            <td><strong>Rp {{ number_format($t['total'],0,',','.') }}</strong></td>
                            <td><a class="link-btn" href="{{ route('transactions.index', ['q'=>$q,'method'=>$method,'print'=>$t['inv']]) }}">Lihat Struk</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" style="text-align:center;color:var(--muted);">Tidak ada transaksi sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($receipt)
        <div class="receipt-modal" onclick="if(event.target===this)location.href='{{ route('transactions.index') }}'">
            <div class="receipt-card">
                <div class="rc-top-wave"></div>

                <div class="rc-header">
                    <img src="{{ asset('images/logo-gs.png') }}" alt="GlowStock" class="rc-logo">
                    <div class="rc-title">{{ $cfg['clinic_name'] }}</div>
                    <div class="rc-sub">{{ $cfg['clinic_sub'] }}</div>
                    <div class="rc-meta">{{ $cfg['address'] }} • WA {{ $cfg['phone'] }}</div>
                </div>

                <div class="rc-dash"></div>

                <div class="rc-info">
                    <div><span>No. Inv</span><strong>{{ $receipt['inv'] }}</strong></div>
                    <div><span>Waktu</span><span>{{ $receipt['date'] ?? ('2026-12-22 ' . ($receipt['time'] ?? '')) }}</span></div>
                    <div><span>Pelanggan</span><span>{{ $receipt['customer'] }}</span></div>
                    <div><span>Kasir</span><span class="rc-pill">{{ $receipt['cashier'] ?? session('active_cashier', 'Selga') }}</span></div>
                    <div><span>Metode</span><span>{{ $receipt['method'] }}</span></div>
                </div>

                <div class="rc-dash"></div>

                <div class="rc-items">
                    @foreach($receipt['items'] as $i)
                        <div>
                            <div class="rc-item-row">
                                <span class="rc-item-name">{{ $i['name'] }}</span>
                                <span class="rc-item-price">Rp {{ number_format($i['price']*$i['qty'],0,',','.') }}</span>
                            </div>
                            <div class="rc-item-sub">
                                {{ $i['qty'] }} x Rp {{ number_format($i['price'],0,',','.') }}
                                @if(!empty($i['batch_info']))
                                    • {{ $i['batch_info'] }}
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="rc-dash"></div>

                <div class="rc-totals">
                    @if(!empty($receipt['discount']))
                        <div><span>Diskon</span><span>-Rp {{ number_format($receipt['discount'],0,',','.') }}</span></div>
                    @endif
                    <div class="rc-grand"><span>TOTAL</span><span>Rp {{ number_format($receipt['total'],0,',','.') }}</span></div>
                    @if(($receipt['method'] ?? '') === 'Tunai')
                        <div><span>Tunai</span><span>Rp {{ number_format($receipt['paid'],0,',','.') }}</span></div>
                        <div><span>Kembalian</span><span>Rp {{ number_format($receipt['change'],0,',','.') }}</span></div>
                    @endif
                </div>

                <div class="rc-dash"></div>

                <div class="rc-footer">
                    <div class="rc-sparkle">✦ &nbsp; GLOW NOTE &nbsp; ✦</div>
                    <p>{{ $cfg['footer'] }}</p>
                    <div class="rc-barcode" aria-hidden="true"></div>
                </div>

                <div class="rc-actions">
                    <button type="button" onclick="window.print()" class="rc-btn-print">Print 80mm</button>
                    <a href="{{ route('transactions.index') }}" class="rc-btn-close">Tutup</a>
                </div>
            </div>
        </div>
    @endif
@endsection