@extends('layouts.app')
@section('content')
    <style>
        .pos-grid { display:grid; grid-template-columns:1.45fr 1fr; gap:16px; align-items:start; }
        .card { background:#fff; border:1px solid #d9e7e4; border-radius:16px; padding:18px; }
        .toolbar { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:14px; }
        .toolbar input { flex:1; min-width:220px; padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px; }
        .tab-btn { padding:8px 12px; border-radius:10px; border:1px solid #cbd5e1; background:#fff; color:#0f766e; font-weight:700; cursor:pointer; }
        .tab-btn.active { background:#0f766e; color:#fff; border-color:#0f766e; }
        .cat-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
        .item-card { border:1px solid #e2e8f0; border-radius:14px; padding:12px; display:flex; flex-direction:column; justify-content:space-between; gap:10px; }
        .badge { display:inline-block; font-size:10px; font-weight:800; padding:2px 7px; border-radius:6px; background:#ecfdf5; color:#0f766e; }
        .badge-srv { background:#e0f2fe; color:#075985; }
        .add-btn { width:34px; height:34px; border-radius:10px; border:none; background:#0f766e; color:#fff; font-size:18px; font-weight:800; cursor:pointer; }
        .pay-grid { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:10px; }
        .pay-opt { border:1px solid #cbd5e1; border-radius:10px; padding:9px; text-align:center; font-size:13px; font-weight:700; cursor:pointer; background:#fff; }
        .pay-opt.active { border-color:#0f766e; background:#ecfdf5; color:#0f766e; }
        .summary-line { display:flex; justify-content:space-between; font-size:13px; margin:6px 0; }
        .total-line { display:flex; justify-content:space-between; font-size:18px; font-weight:800; color:#0f766e; border-top:1px solid #e2e8f0; padding-top:10px; margin:10px 0 12px; }
        .submit-btn { width:100%; padding:12px; border:none; border-radius:12px; background:#0f766e; color:#fff; font-weight:800; cursor:pointer; }
        .submit-btn:disabled { background:#94a3b8; cursor:not-allowed; }
        @media (max-width:960px) { .pos-grid, .cat-grid { grid-template-columns:1fr; } }
    </style>

    <div class="pos-grid">
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:12px;">
                <div>
                    <h1 style="margin:0; font-size:22px;">Katalog Kasir (Auto FEFO)</h1>
                    <div style="font-size:12px; color:#64748b;">Produk otomatis mengambil batch dengan tanggal kadaluwarsa terdekat yang masih aktif.</div>
                </div>
            </div>

            <div class="toolbar">
                <input id="posSearch" placeholder="Cari produk skincare atau layanan treatment..." oninput="filterPos()">
                <button type="button" class="tab-btn active" data-type="all" onclick="setPosType(this)">Semua</button>
                <button type="button" class="tab-btn" data-type="skincare" onclick="setPosType(this)">Skincare</button>
                <button type="button" class="tab-btn" data-type="layanan" onclick="setPosType(this)">Layanan</button>
            </div>

            <div class="cat-grid" id="posGrid">
                @foreach($batches as $b)
                    <div class="item-card pos-item" data-type="skincare" data-search="{{ strtolower($b['product'] . ' ' . $b['batch'] . ' ' . $b['sku']) }}">
                        <div>
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span class="badge">SKINCARE</span>
                                <span style="font-size:12px; color:#64748b;">Stok: {{ $b['qty'] }}</span>
                            </div>
                            <div style="font-weight:800; margin-top:6px;">{{ $b['product'] }}</div>
                            <div style="font-size:11px; color:#0f766e; margin-top:2px;">Auto FEFO: {{ $b['batch'] }} (Exp {{ \Carbon\Carbon::parse($b['exp'])->format('d M Y') }})</div>
                        </div>
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <strong>Rp {{ number_format($b['price'],0,',','.') }}</strong>
                            <form action="{{ route('pos.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="key" value="batch-{{ $b['id'] }}">
                                <input type="hidden" name="name" value="{{ $b['product'] }} ({{ $b['batch'] }})">
                                <input type="hidden" name="price" value="{{ $b['price'] }}">
                                <button class="add-btn">+</button>
                            </form>
                        </div>
                    </div>
                @endforeach

                @foreach($treatments as $t)
                    <div class="item-card pos-item" data-type="layanan" data-search="{{ strtolower($t['name'] . ' ' . $t['sku']) }}">
                        <div>
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span class="badge badge-srv">LAYANAN</span>
                                <span style="font-size:12px; color:#64748b;">{{ $t['duration'] ?? '60 mnt' }}</span>
                            </div>
                            <div style="font-weight:800; margin-top:6px;">{{ $t['name'] }}</div>
                            <div style="font-size:11px; color:#64748b; margin-top:2px;">Treatment klinik kecantikan</div>
                        </div>
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <strong>Rp {{ number_format($t['price'],0,',','.') }}</strong>
                            <form action="{{ route('pos.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="key" value="srv-{{ $t['sku'] }}">
                                <input type="hidden" name="name" value="{{ $t['name'] }}">
                                <input type="hidden" name="price" value="{{ $t['price'] }}">
                                <button class="add-btn">+</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <h2 style="margin:0; font-size:18px;">Keranjang Transaksi</h2>
                <form action="{{ route('pos.clear') }}" method="POST">@csrf<button style="background:none;border:none;color:#dc2626;font-weight:700;cursor:pointer;">Kosongkan</button></form>
            </div>

            <form action="{{ route('pos.checkout') }}" method="POST" id="checkoutForm">
                @csrf
                <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:4px;">Nama Pelanggan</label>
                <input name="customer" value="Rina Amelia" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:10px;margin-bottom:12px;">

                <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px;">Metode Pembayaran</label>
                <input type="hidden" name="method" id="methodVal" value="QRIS">
                <div class="pay-grid">
                    @foreach(['QRIS','Tunai','Transfer','Kartu'] as $m)
                        <button type="button" class="pay-opt {{ $m === 'QRIS' ? 'active' : '' }}" onclick="pickMethod(this,'{{ $m }}')">{{ $m }}</button>
                    @endforeach
                </div>

                @php $subtotal = 0; @endphp
                @forelse($cart as $item)
                    @php $sub = $item['price'] * $item['qty']; $subtotal += $sub; @endphp
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;padding:8px 0;border-bottom:1px solid #f1f5f9;font-size:13px;">
                        <div style="flex:1;"><strong>{{ $item['name'] }}</strong></div>
                        <button type="submit" form="qty-minus-{{ md5($item['key']) }}" style="width:24px;height:24px;border-radius:6px;border:1px solid #cbd5e1;background:#fff;cursor:pointer;">-</button>
                        <span>x{{ $item['qty'] }}</span>
                        <button type="submit" form="qty-plus-{{ md5($item['key']) }}" style="width:24px;height:24px;border-radius:6px;border:1px solid #cbd5e1;background:#fff;cursor:pointer;">+</button>
                        <strong>Rp {{ number_format($sub,0,',','.') }}</strong>
                    </div>
                @empty
                    <div style="text-align:center;color:#94a3b8;padding:24px 8px;font-size:13px;">Keranjang masih kosong.<br>Pilih produk atau layanan di sebelah kiri.</div>
                @endforelse

                <div class="summary-line" style="margin-top:12px;"><span>Subtotal</span><span>Rp {{ number_format($subtotal,0,',','.') }}</span></div>
                <div class="summary-line" style="align-items:center;">
                    <span>Diskon (Rp)</span>
                    <input id="discountInput" name="discount" type="number" min="0" value="0" oninput="recalcPos()" style="width:120px;padding:6px 8px;border:1px solid #cbd5e1;border-radius:8px;text-align:right;">
                </div>
                <div id="cashBox" style="display:none;margin-top:8px;">
                    <div class="summary-line" style="align-items:center;">
                        <span>Uang Tunai</span>
                        <input id="paidInput" name="paid" type="number" min="0" value="{{ $subtotal }}" oninput="recalcPos()" style="width:120px;padding:6px 8px;border:1px solid #cbd5e1;border-radius:8px;text-align:right;">
                    </div>
                    <div class="summary-line" style="color:#0f766e;font-weight:700;"><span>Kembalian</span><span id="changeText">Rp 0</span></div>
                </div>

                <div class="total-line"><span>Total Bayar</span><span id="totalText">Rp 0</span></div>
                <button type="submit" class="submit-btn" @if(empty($cart)) disabled @endif>Proses &amp; Cetak Struk</button>
            </form>

            @foreach($cart as $item)
                <form id="qty-minus-{{ md5($item['key']) }}" action="{{ route('pos.qty') }}" method="POST">@csrf<input type="hidden" name="key" value="{{ $item['key'] }}"><input type="hidden" name="delta" value="-1"></form>
                <form id="qty-plus-{{ md5($item['key']) }}" action="{{ route('pos.qty') }}" method="POST">@csrf<input type="hidden" name="key" value="{{ $item['key'] }}"><input type="hidden" name="delta" value="1"></form>
            @endforeach
        </div>
    </div>

    <script>
        const SUBTOTAL = {{ $subtotal }};
        let activeType = 'all';

        function setPosType(btn) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeType = btn.dataset.type;
            filterPos();
        }
        function filterPos() {
            const q = document.getElementById('posSearch').value.toLowerCase().trim();
            document.querySelectorAll('.pos-item').forEach(el => {
                const okType = activeType === 'all' || el.dataset.type === activeType;
                const okQ = !q || el.dataset.search.includes(q);
                el.style.display = (okType && okQ) ? 'flex' : 'none';
            });
        }
        function pickMethod(btn, method) {
            document.querySelectorAll('.pay-opt').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('methodVal').value = method;
            document.getElementById('cashBox').style.display = method === 'Tunai' ? 'block' : 'none';
            recalcPos();
        }
        function recalcPos() {
            const disc = Math.max(0, Number(document.getElementById('discountInput').value || 0));
            const total = Math.max(0, SUBTOTAL - disc);
            const paid = Number(document.getElementById('paidInput').value || 0);
            document.getElementById('totalText').textContent = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('changeText').textContent = 'Rp ' + Math.max(0, paid - total).toLocaleString('id-ID');
        }
        recalcPos();
    </script>
@endsection