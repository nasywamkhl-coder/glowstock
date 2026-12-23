@extends('layouts.app')

@section('content')
<style>
    .mv-head { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; margin-bottom:18px; }
    .mv-title { margin:0; font-size:24px; font-weight:800; color:var(--ink); }
    .mv-sub { margin:4px 0 0; font-size:13px; color:var(--muted); }
    .mv-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; margin-bottom:18px; }
    .mv-card { background:var(--surface); border:1px solid var(--line); border-radius:14px; padding:14px 16px; }
    .mv-label { font-size:12px; color:var(--muted); font-weight:600; }
    .mv-val { margin-top:6px; font-size:22px; font-weight:800; color:var(--ink); }
    .mv-panel { background:var(--surface); border:1px solid var(--line); border-radius:16px; padding:16px; }
    .mv-toolbar { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:14px; }
    .mv-input, .mv-select { padding:9px 12px; border-radius:10px; border:1px solid var(--line); background:#fff; font-size:13px; color:var(--ink); }
    .mv-input { flex:1; min-width:210px; }
    .mv-table-wrap { overflow-x:auto; }
    table.mv-table { width:100%; border-collapse:collapse; font-size:13px; }
    .mv-table th, .mv-table td { padding:11px 12px; border-bottom:1px solid var(--line); text-align:left; white-space:nowrap; }
    .mv-table th { font-size:11px; text-transform:uppercase; letter-spacing:0.5px; color:var(--muted); background:var(--accent-soft); }
    .mv-pill { display:inline-block; padding:3px 9px; border-radius:999px; font-size:11px; font-weight:700; }
    .mv-in { background:#dcfce7; color:#166534; }
    .mv-out { background:#fee2e2; color:#991b1b; }
    @media (max-width:820px) { .mv-stats { grid-template-columns:1fr; } }
</style>

@php
    $movements = [
        ['date'=>'2026-12-20 09:15','sku'=>'SK-001','name'=>'Facial Wash Gentle 100ml','batch'=>'FW-2508','type'=>'Masuk','qty'=>'+25 pcs','note'=>'Restok supplier'],
        ['date'=>'2026-12-21 14:30','sku'=>'SK-004','name'=>'Sunscreen SPF50+ PA++++','batch'=>'SS-2601','type'=>'Keluar','qty'=>'-6 pcs','note'=>'Penjualan kasir (Selga)'],
        ['date'=>'2026-12-22 11:05','sku'=>'SK-003','name'=>'Centella Soothing Toner','batch'=>'CT-2602','type'=>'Keluar','qty'=>'-9 pcs','note'=>'Penjualan kasir (Awa)'],
        ['date'=>'2026-12-23 08:40','sku'=>'SK-005','name'=>'Ceramide Barrier Cream 50ml','batch'=>'BC-2603','type'=>'Masuk','qty'=>'+12 pcs','note'=>'Batch baru FEFO'],
    ];
@endphp

<div class="mv-head">
    <div>
        <h1 class="mv-title">Laporan Keluar Masuk Barang</h1>
        <p class="mv-sub">Rekap mutasi stok masuk (restok) dan keluar (transaksi/penjualan) per batch.</p>
    </div>
</div>

<div class="mv-stats">
    <div class="mv-card"><div class="mv-label">Total Stok Masuk</div><div class="mv-val">37 pcs</div></div>
    <div class="mv-card"><div class="mv-label">Total Stok Keluar</div><div class="mv-val">15 pcs</div></div>
    <div class="mv-card"><div class="mv-label">Total Log Mutasi</div><div class="mv-val">4 data</div></div>
</div>

<div class="mv-panel">
    <div class="mv-toolbar">
        <input type="text" id="mvSearch" class="mv-input" placeholder="Cari SKU, nama produk, batch, atau catatan..." oninput="filterMovements()">
        <select id="mvType" class="mv-select" onchange="filterMovements()">
            <option value="">Semua Jenis</option>
            <option value="Masuk">Masuk</option>
            <option value="Keluar">Keluar</option>
        </select>
    </div>
    <div class="mv-table-wrap">
        <table class="mv-table" id="mvTable">
            <thead>
                <tr><th>Tanggal</th><th>SKU</th><th>Produk</th><th>Batch</th><th>Jenis</th><th>Jumlah</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
                @foreach($movements as $row)
                    <tr data-type="{{ $row['type'] }}">
                        <td>{{ $row['date'] }}</td>
                        <td><strong>{{ $row['sku'] }}</strong></td>
                        <td>{{ $row['name'] }}</td>
                        <td>{{ $row['batch'] }}</td>
                        <td><span class="mv-pill {{ $row['type'] === 'Masuk' ? 'mv-in' : 'mv-out' }}">{{ $row['type'] }}</span></td>
                        <td><strong>{{ $row['qty'] }}</strong></td>
                        <td>{{ $row['note'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
function filterMovements() {
    const q = (document.getElementById('mvSearch').value || '').toLowerCase();
    const type = document.getElementById('mvType').value;
    document.querySelectorAll('#mvTable tbody tr').forEach(tr => {
        const textMatch = tr.textContent.toLowerCase().includes(q);
        const typeMatch = !type || tr.dataset.type === type;
        tr.style.display = (textMatch && typeMatch) ? '' : 'none';
    });
}
</script>
@endsection