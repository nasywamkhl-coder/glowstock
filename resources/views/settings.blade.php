@extends('layouts.app')

@section('content')
    <h2 style="margin:0 0 4px;">Pengaturan Klinik</h2>
    <div style="color:var(--muted);font-size:13px;margin-bottom:20px;">Profil klinik, aturan kasir, metode bayar, dan batas FEFO</div>

    @if(session('ok'))
        <div style="background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;padding:12px 16px;border-radius:12px;margin-bottom:16px;font-weight:600;">
            {{ session('ok') }}
        </div>
    @endif

    <form action="{{ route('settings.save') }}" method="POST" style="background:#fffdfb;border:1px solid var(--line);border-radius:16px;padding:22px;max-width:720px;display:grid;gap:14px;">
        @csrf
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
                <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;">Nama Klinik</label>
                <input name="clinic_name" value="{{ old('clinic_name', $settings['clinic_name']) }}" required style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;background:#fffdfb;color:var(--ink);">
            </div>
            <div>
                <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;">No. WA / Telepon</label>
                <input name="phone" value="{{ old('phone', $settings['phone']) }}" required style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;background:#fffdfb;color:var(--ink);">
            </div>
        </div>
        <div>
            <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;">Tagline</label>
            <input name="clinic_sub" value="{{ old('clinic_sub', $settings['clinic_sub']) }}" required style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;background:#fffdfb;color:var(--ink);">
        </div>
        <div>
            <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;">Alamat Klinik</label>
            <input name="address" value="{{ old('address', $settings['address']) }}" required style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;background:#fffdfb;color:var(--ink);">
        </div>
        <div>
            <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;">Footer Struk</label>
            <input name="footer" value="{{ old('footer', $settings['footer']) }}" required style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;background:#fffdfb;color:var(--ink);">
        </div>
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
            <div>
                <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;">Pajak (%)</label>
                <input type="number" name="tax_pct" value="{{ old('tax_pct', $settings['tax_pct']) }}" required style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;background:#fffdfb;color:var(--ink);">
            </div>
            <div>
                <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;">Max Diskon</label>
                <input type="number" name="max_discount" value="{{ old('max_discount', $settings['max_discount']) }}" required style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;background:#fffdfb;color:var(--ink);">
            </div>
            <div>
                <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;">Warning (hari)</label>
                <input type="number" name="warn_days" value="{{ old('warn_days', $settings['warn_days']) }}" required style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;background:#fffdfb;color:var(--ink);">
            </div>
            <div>
                <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;">Kritis (hari)</label>
                <input type="number" name="crit_days" value="{{ old('crit_days', $settings['crit_days']) }}" required style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;background:#fffdfb;color:var(--ink);">
            </div>
        </div>
        <div>
            <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;">Metode Pembayaran Aktif</label>
            <div style="display:flex;gap:14px;flex-wrap:wrap;font-size:13px;">
                @foreach(['QRIS', 'Tunai', 'Transfer'] as $m)
                    <label style="display:flex;align-items:center;gap:6px;font-weight:600;">
                        <input type="checkbox" name="methods[]" value="{{ $m }}" {{ in_array($m, $settings['methods'] ?? [], true) ? 'checked' : '' }}>
                        {{ $m }}
                    </label>
                @endforeach
            </div>
        </div>
        <label style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:600;">
            <input type="checkbox" name="block_expired" value="1" {{ !empty($settings['block_expired']) ? 'checked' : '' }}>
            Blokir otomatis jual batch expired di POS
        </label>
        <button type="submit" style="padding:11px 18px;border:none;border-radius:12px;background:#3b2228;color:#f8efe9;font-weight:700;cursor:pointer;width:fit-content;">Simpan Pengaturan</button>
    </form>

    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:14px;max-width:720px;">
        <form action="{{ route('products.reset') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" style="padding:10px 16px;border:1px solid var(--line);border-radius:12px;background:#fffdfb;color:var(--ink);font-weight:700;cursor:pointer;">Reset Data Demo Stok &amp; Keranjang</button>
        </form>
        <form action="{{ route('transactions.reset') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" style="padding:10px 16px;border:1px solid var(--line);border-radius:12px;background:#fffdfb;color:var(--ink);font-weight:700;cursor:pointer;">Reset Riwayat Transaksi</button>
        </form>
    </div>
@endsection