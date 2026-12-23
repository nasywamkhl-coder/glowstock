@extends('layouts.app')

@section('content')
    <style>
        .dash-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }
        .dash-sub { color: #52706b; font-size: 13px; margin-top: 4px; }
        .dash-actions { display: flex; gap: 10px; }
        .btn-soft {
            padding: 9px 14px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #0f766e;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
        }
        .btn-solid {
            padding: 9px 14px;
            border-radius: 10px;
            background: #0f766e;
            color: #fff;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(180px, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }
        .kpi {
            background: #fff;
            border: 1px solid #d9e7e4;
            border-radius: 16px;
            padding: 18px;
        }
        .kpi-label { font-size: 12px; color: #52706b; font-weight: 600; }
        .kpi-num { font-size: 26px; font-weight: 800; margin-top: 6px; color: #132a27; }
        .kpi-note { font-size: 12px; color: #6b8580; margin-top: 4px; }
        .main-grid {
            display: grid;
            grid-template-columns: 1.35fr 1fr;
            gap: 18px;
            align-items: start;
        }
        .panel {
            background: #fff;
            border: 1px solid #d9e7e4;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 18px;
        }
        .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }
        .panel-title { font-size: 16px; font-weight: 700; margin: 0; }
        .alert-item {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
        }
        .badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            margin-right: 6px;
        }
        .b-expired { background: #fee2e2; color: #991b1b; }
        .b-kritis { background: #ffedd5; color: #9a3412; }
        .b-warning { background: #fef3c7; color: #92400e; }
        .bar-row { margin-bottom: 12px; }
        .bar-top { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 4px; }
        .bar-track { height: 8px; background: #e2e8f0; border-radius: 999px; overflow: hidden; }
        .bar-fill { height: 100%; border-radius: 999px; }
        .tx-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }
        .tx-row:last-child { border-bottom: none; }
        @media (max-width: 960px) {
            .kpi-grid { grid-template-columns: repeat(2, 1fr); }
            .main-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div class="dash-head">
        <div>
            <h1 style="margin:0; font-size:24px;">Ringkasan Klinik &amp; Stok</h1>
            <div class="dash-sub">Tanggal sistem: {{ now()->translatedFormat('l, d F Y') }} &bull; Monitoring FEFO real-time</div>
        </div>
        <div class="dash-actions">
            <a href="{{ route('products.index') }}" class="btn-soft">+ Stok Produk</a>
            <a href="{{ route('pos.index') }}" class="btn-solid">Buka Kasir POS</a>
        </div>
    </div>

    <div class="kpi-grid">
        <div class="kpi">
            <div class="kpi-label">Total Produk</div>
            <div class="kpi-num">{{ $totalProducts }}</div>
            <div class="kpi-note">SKU aktif terdata</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Stok Menipis</div>
            <div class="kpi-num" style="color:#b45309;">{{ $lowStockCount }}</div>
            <div class="kpi-note">Di bawah batas minimum</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Batch Expire / Kritis</div>
            <div class="kpi-num" style="color:#b91c1c;">{{ $expiringBatches }}</div>
            <div class="kpi-note">Prioritas FEFO &amp; tarik rak</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Omzet Hari Ini</div>
            <div class="kpi-num" style="color:#0f766e; font-size:22px;">Rp {{ number_format($todaySales, 0, ',', '.') }}</div>
            <div class="kpi-note">Akumulasi kasir hari ini</div>
        </div>
    </div>

    <div class="main-grid">
        <div class="panel">
            <div class="panel-head">
                <h2 class="panel-title">Peringatan Kadaluwarsa Skincare (FEFO Alert)</h2>
                <a href="{{ route('products.index') }}" class="btn-soft">Kelola Stok</a>
            </div>

            @forelse($expiringList->take(6) as $item)
                @php
                    $badgeClass = match($item->status) {
                        'EXPIRED' => 'b-expired',
                        'KRITIS' => 'b-kritis',
                        default => 'b-warning',
                    };
                @endphp
                <div class="alert-item">
                    <div>
                        <span class="badge {{ $badgeClass }}">{{ $item->status }}</span>
                        <strong>{{ $item->product_name }}</strong>
                        <div style="font-size:12px; color:#64748b; margin-top:3px;">
                            Batch: {{ $item->batch_code }} &bull; Exp: {{ $item->expired_label }} ({{ $item->days_label }}) &bull; Sisa: {{ $item->qty }} pcs
                        </div>
                    </div>
                    <a href="{{ route('products.index') }}" class="btn-soft">Detail</a>
                </div>
            @empty
                <div style="color:#64748b; font-size:14px; padding:12px 0;">
                    Belum ada batch expired atau kritis di tabel <code>batches</code>.
                </div>
            @endforelse
        </div>

        <div>
            <div class="panel">
                <div class="panel-head">
                    <h2 class="panel-title">Distribusi Status Batch Skincare</h2>
                    <a href="{{ route('products.index') }}" style="font-size:12px; color:#0f766e; text-decoration:none;">Lihat Semua &rarr;</a>
                </div>

                @php
                    $totalBatch = max(1, $batchStats['total']);
                    $rows = [
                        ['Aman (> 90 hari)', $batchStats['aman'], '#16a34a'],
                        ['Warning (31-90 hari)', $batchStats['warning'], '#eab308'],
                        ['Kritis (<= 30 hari)', $batchStats['kritis'], '#ea580c'],
                        ['Expired (Tarik Segera)', $batchStats['expired'], '#dc2626'],
                    ];
                @endphp

                @foreach($rows as [$label, $count, $color])
                    @php $pct = round(($count / $totalBatch) * 100); @endphp
                    <div class="bar-row">
                        <div class="bar-top">
                            <span>{{ $label }}</span>
                            <strong>{{ $count }} batch ({{ $pct }}%)</strong>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill" style="width:{{ $pct }}%; background:{{ $color }};"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h2 class="panel-title">Transaksi Terbaru</h2>
                    <a href="{{ route('transactions.index') }}" style="font-size:12px; color:#0f766e; text-decoration:none;">Riwayat &rarr;</a>
                </div>

                @forelse($recentTransactions as $trx)
                    @php $nominal = $trx->total ?? $trx->total_amount ?? 0; @endphp
                    <div class="tx-row">
                        <div>
                            <strong>{{ $trx->invoice_number ?? ('TRX-' . $trx->id) }}</strong>
                            <div style="font-size:12px; color:#64748b;">{{ $trx->payment_method ?? 'Kasir' }}</div>
                        </div>
                        <div style="font-weight:700; color:#0f766e;">
                            Rp {{ number_format($nominal, 0, ',', '.') }}
                        </div>
                    </div>
                @empty
                    <div style="color:#64748b; font-size:13px;">Belum ada transaksi tercatat.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection