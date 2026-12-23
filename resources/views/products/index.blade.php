<style>
  .gs-quick-nav {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 14px;
  }
  .gs-quick-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 12px;
    border-radius: 10px;
    background: #2f1d24;
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
  }
  .gs-quick-link.active {
    background: #7c2d4a;
  }
  .gs-quick-link svg {
    width: 15px;
    height: 15px;
    flex: 0 0 15px;
  }
  .gs-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 16px;
  }
  .gs-stat-card {
    background: #fff;
    border: 1px solid #eadfe3;
    border-radius: 12px;
    padding: 12px 14px;
    display: flex;
    flex-direction: column;
    gap: 4px;
  }
  .gs-stat-card.warn {
    border-color: #f59e0b;
    background: #fffbeb;
  }
  .gs-stat-label { font-size: 12px; color: #6b5b63; }
  .gs-stat-value { font-size: 19px; color: #24171d; }
  @media (max-width: 768px) {
    .gs-stats { grid-template-columns: repeat(2, 1fr); }
  }
</style>

<div class="gs-quick-nav">
  <a href="/dashboard" class="gs-quick-link">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
    <span>Dashboard</span>
  </a>
  <a href="/products" class="gs-quick-link active">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
    <span>Stok &amp; Kadaluwarsa</span>
  </a>
  <a href="/pos" class="gs-quick-link">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 10h20"/></svg>
    <span>Kasir (POS)</span>
  </a>
  <a href="/transactions" class="gs-quick-link">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16l4-2 4 2 4-2 4 2V8z"/></svg>
    <span>Riwayat Transaksi</span>
  </a>
</div>

<div class="gs-stats">
  <div class="gs-stat-card">
    <span class="gs-stat-label">Total SKU / Layanan</span>
    <strong class="gs-stat-value">{{ $totalSku ?? 6 }}</strong>
  </div>
  <div class="gs-stat-card">
    <span class="gs-stat-label">Total Stok Batch</span>
    <strong class="gs-stat-value">{{ $totalStock ?? 0 }} pcs</strong>
  </div>
  <div class="gs-stat-card warn">
    <span class="gs-stat-label">Batch Kritis / Warning</span>
    <strong class="gs-stat-value">{{ $alertCount ?? 3 }} batch</strong>
  </div>
  <div class="gs-stat-card">
    <span class="gs-stat-label">Layanan Klinik</span>
    <strong class="gs-stat-value">{{ $serviceCount ?? 1 }}</strong>
  </div>
</div>