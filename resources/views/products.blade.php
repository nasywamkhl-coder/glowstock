@extends('layouts.app')
@section('content')
    <style>
        .top-row { display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px; margin-bottom:16px; }
        .btn { padding:9px 14px; border-radius:10px; border:1px solid #cbd5e1; background:#fff; color:#0f766e; font-weight:700; font-size:13px; cursor:pointer; text-decoration:none; }
        .btn-teal { background:#0f766e; color:#fff; border-color:#0f766e; }
        .btn-red { background:#dc2626; color:#fff; border-color:#dc2626; }
        .card { background:#fff; border:1px solid #d9e7e4; border-radius:16px; padding:18px; margin-bottom:16px; }
        .alert-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(250px,1fr)); gap:10px; }
        .alert-box { border:1px solid #e2e8f0; border-radius:12px; padding:12px; background:#f8fafc; }
        .pill { display:inline-block; font-size:11px; font-weight:800; padding:2px 8px; border-radius:6px; }
        .p-expired { background:#fee2e2; color:#991b1b; }
        .p-kritis { background:#ffedd5; color:#9a3412; }
        .p-warning { background:#fef3c7; color:#92400e; }
        .p-aman { background:#dcfce7; color:#166534; }
        .p-layanan { background:#e0f2fe; color:#075985; }
        .filters { display:flex; flex-wrap:wrap; gap:8px; align-items:center; margin-bottom:14px; }
        .filters input, .filters select { padding:9px 12px; border:1px solid #cbd5e1; border-radius:10px; font-size:13px; }
        table { width:100%; border-collapse:collapse; font-size:13px; }
        th, td { padding:12px 10px; border-top:1px solid #e2e8f0; text-align:left; vertical-align:top; }
        th { border-top:none; color:#52706b; font-size:11px; letter-spacing:0.5px; }
        .batch-chip { display:inline-block; background:#f1f5f9; border:1px solid #e2e8f0; border-radius:8px; padding:3px 7px; font-size:11px; margin:2px 2px 0 0; }
        .modal-bg { position:fixed; inset:0; background:rgba(15,23,42,0.45); display:none; place-items:center; z-index:50; }
        .modal-bg.show { display:grid; }
        .modal-box { background:#fff; border-radius:16px; padding:22px; width:min(420px,92vw); }
        .modal-box input, .modal-box select { width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:10px; margin-bottom:10px; }
    </style>

    <div class="top-row">
        <div>
            <h1 style="margin:0; font-size:24px;">Stok Produk &amp; Peringatan Kadaluwarsa</h1>
            <div style="color:#52706b; font-size:13px;">Kelola batch skincare dengan urutan FEFO (First Expired, First Out) dan daftar layanan klinik.</div>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <form action="{{ route('products.reset') }}" method="POST">@csrf<button class="btn">Reset Data Demo</button></form>
            <button type="button" class="btn btn-teal" onclick="openBatchModal()">+ Tambah Batch Stok</button>
        </div>
    </div>

    @if(session('ok'))
        <div style="background:#ecfdf5;color:#0f766e;padding:10px 14px;border-radius:12px;margin-bottom:14px;font-weight:700;">{{ session('ok') }}</div>
    @endif

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
            <div>
                <strong>Peringatan Kadaluwarsa Skincare (FEFO Alert)</strong>
                <div style="font-size:12px; color:#64748b;">Ditemukan {{ count($alerts) }} batch yang perlu perhatian segera.</div>
            </div>
            <form action="{{ route('products.pullExpired') }}" method="POST">@csrf<button class="btn btn-red">Tarik Semua Expired</button></form>
        </div>
        <div class="alert-grid">
            @foreach($alerts as $a)
                <div class="alert-box">
                    <span class="pill p-{{ $a['key'] }}">{{ $a['status'] }}</span>
                    <div style="font-weight:700; margin-top:6px;">{{ $a['product'] }}</div>
                    <div style="font-size:12px; color:#475569;">Batch {{ $a['batch'] }} • Exp {{ $a['exp'] }} ({{ $a['days_label'] }}) • Sisa {{ $a['qty'] }} pcs</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('products.index') }}" class="filters">
            <input name="q" value="{{ $q }}" placeholder="Cari SKU, nama produk, batch, atau layanan..." style="min-width:260px;">
            <select name="type" onchange="this.form.submit()">
                <option value="all" @selected($type === 'all')>Semua</option>
                <option value="skincare" @selected($type === 'skincare')>Skincare</option>
                <option value="layanan" @selected($type === 'layanan')>Layanan</option>
            </select>
            <select name="status" onchange="this.form.submit()">
                <option value="all" @selected($statusFilter === 'all')>Semua Status</option>
                <option value="expired" @selected($statusFilter === 'expired')>Expired</option>
                <option value="kritis" @selected($statusFilter === 'kritis')>Kritis</option>
                <option value="warning" @selected($statusFilter === 'warning')>Warning</option>
                <option value="aman" @selected($statusFilter === 'aman')>Aman</option>
            </select>
            <button class="btn">Filter</button>
        </form>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>SKU / KODE</th>
                        <th>PRODUK / LAYANAN</th>
                        <th>DETAIL BATCH &amp; KADALUWARSA</th>
                        <th>STOK AKTIF</th>
                        <th>HARGA</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $r)
                        <tr>
                            <td><strong>{{ $r['sku'] }}</strong></td>
                            <td>
                                <strong>{{ $r['name'] }}</strong>
                                <div style="font-size:12px; color:#64748b;">{{ $r['meta'] }}</div>
                            </td>
                            <td>
                                @if($r['type'] === 'skincare')
                                    @foreach($r['batch_items'] as $b)
                                        <span class="batch-chip">{{ $b['code'] }} • {{ $b['qty'] }} pcs • Exp {{ \Carbon\Carbon::parse($b['exp'])->format('d M Y') }}</span>
                                    @endforeach
                                @else
                                    <span style="color:#94a3b8; font-size:12px;">Tidak memerlukan stok batch</span>
                                @endif
                            </td>
                            <td><strong>{{ $r['type'] === 'skincare' ? $r['total_qty'] . ' pcs' : '—' }}</strong></td>
                            <td><strong>Rp {{ number_format($r['price'],0,',','.') }}</strong></td>
                            <td><span class="pill p-{{ $r['worst_key'] }}">{{ $r['worst_label'] }}</span></td>
                            <td style="white-space:nowrap;">
                                @if($r['type'] === 'skincare')
                                    <button type="button" class="btn" onclick="openBatchModal('{{ $r['sku'] }}')">+ Batch</button>
                                    @if(!$r['pulled'] && $r['worst_key'] === 'expired')
                                        <form action="{{ route('products.pull', $r['sku']) }}" method="POST" style="display:inline;">@csrf<button class="btn btn-red">Tarik Stok</button></form>
                                    @endif
                                @else
                                    <form action="{{ route('pos.add') }}" method="POST" style="display:inline;">
                                        @csrf
                                        <input type="hidden" name="key" value="srv-{{ $r['sku'] }}">
                                        <input type="hidden" name="name" value="{{ $r['name'] }}">
                                        <input type="hidden" name="price" value="{{ $r['price'] }}">
                                        <input type="hidden" name="go_pos" value="1">
                                        <button class="btn btn-teal">Ke Kasir</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div id="batchModal" class="modal-bg" onclick="if(event.target===this)closeBatchModal()">
        <div class="modal-box">
            <h3 style="margin:0 0 12px;">Tambah Batch Stok</h3>
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <select id="modalSku" name="sku">
                    @foreach($allSkincare as $s)
                        <option value="{{ $s['sku'] }}">{{ $s['sku'] }} — {{ $s['name'] }}</option>
                    @endforeach
                </select>
                <input name="code" placeholder="Kode Batch (mis. SK-2607)" required>
                <input type="date" name="exp" required>
                <input type="number" name="qty" min="1" value="10" required>
                <div style="display:flex; gap:8px; justify-content:flex-end;">
                    <button type="button" class="btn" onclick="closeBatchModal()">Batal</button>
                    <button class="btn btn-teal">Simpan Batch</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openBatchModal(sku = null) {
            if (sku) document.getElementById('modalSku').value = sku;
            document.getElementById('batchModal').classList.add('show');
        }
        function closeBatchModal() {
            document.getElementById('batchModal').classList.remove('show');
        }
    </script>
@endsection