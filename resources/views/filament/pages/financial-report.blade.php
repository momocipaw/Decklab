<x-filament-panels::page>
<style>
    /* ─── Financial Report Styles ─── */
    .fr-wrapper { display:flex; flex-direction:column; gap:1.5rem; }

    /* Filter Card */
    .fr-filter {
        background:#fff; border-radius:1rem; border:1px solid #f1f5f9;
        padding:1.5rem 2rem;
    }
    .fr-filter-header {
        display:flex; align-items:center; justify-content:space-between;
        margin-bottom:1rem; flex-wrap:wrap; gap:.75rem;
    }
    .fr-filter-title {
        display:flex; align-items:center; gap:.5rem;
        font-size:.7rem; font-weight:700; letter-spacing:.12em;
        text-transform:uppercase; color:#94a3b8;
    }
    .fr-filter-title svg { width:.875rem; height:.875rem; }
    .fr-presets { display:flex; gap:.375rem; flex-wrap:wrap; }
    .fr-preset-btn {
        padding:.35rem .875rem; border-radius:2rem; font-size:.7rem; font-weight:600;
        border:1px solid #e2e8f0; background:#f8fafc; color:#64748b;
        cursor:pointer; transition:all .2s ease;
    }
    .fr-preset-btn:hover { background:#e2e8f0; color:#1e293b; }
    .fr-filter-row {
        display:flex; align-items:flex-end; gap:1rem; flex-wrap:wrap;
    }
    .fr-input-group { display:flex; flex-direction:column; gap:.25rem; flex:1; min-width:180px; }
    .fr-input-label { font-size:.7rem; font-weight:600; color:#64748b; text-transform:uppercase; letter-spacing:.08em; }
    .fr-input {
        padding:.5rem .875rem; border-radius:.5rem; border:1px solid #e2e8f0;
        font-size:.85rem; color:#0f172a; background:#fff; transition:border-color .2s;
    }
    .fr-input:focus { outline:none; border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.1); }
    .fr-filter-btn {
        padding:.5rem 1.5rem; border-radius:.5rem; border:none;
        background:#1e293b; color:#fff; font-size:.8rem; font-weight:600;
        cursor:pointer; transition:all .2s; white-space:nowrap;
    }
    .fr-filter-btn:hover { background:#334155; transform:translateY(-1px); }

    /* Stats Cards */
    .fr-stats { display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; }
    @media (max-width:1024px) { .fr-stats { grid-template-columns:repeat(2,1fr); } }
    @media (max-width:640px) { .fr-stats { grid-template-columns:1fr; } }
    .fr-stat {
        background:#fff; border-radius:1rem; border:1px solid #f1f5f9;
        padding:1.25rem 1.5rem; position:relative; overflow:hidden;
        transition:transform .2s, box-shadow .2s;
    }
    .fr-stat:hover { transform:translateY(-2px); box-shadow:0 4px 20px rgba(0,0,0,.05); }
    .fr-stat-icon {
        width:2.5rem; height:2.5rem; border-radius:.625rem;
        display:flex; align-items:center; justify-content:center;
        margin-bottom:.75rem;
    }
    .fr-stat-icon svg { width:1.25rem; height:1.25rem; }
    .fr-stat-label { font-size:.7rem; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:.08em; }
    .fr-stat-value { font-size:1.5rem; font-weight:800; color:#0f172a; margin-top:.15rem; letter-spacing:-.02em; }
    .fr-stat-sub { font-size:.75rem; color:#94a3b8; margin-top:.2rem; }
    .fr-stat::after {
        content:''; position:absolute; top:0; right:0; width:5rem; height:5rem;
        border-radius:50%; opacity:.06; transform:translate(1.5rem,-1.5rem);
    }
    .fr-stat.green .fr-stat-icon { background:#ecfdf5; color:#10b981; }
    .fr-stat.green::after { background:#10b981; }
    .fr-stat.blue .fr-stat-icon { background:#eff6ff; color:#3b82f6; }
    .fr-stat.blue::after { background:#3b82f6; }
    .fr-stat.amber .fr-stat-icon { background:#fffbeb; color:#f59e0b; }
    .fr-stat.amber::after { background:#f59e0b; }
    .fr-stat.red .fr-stat-icon { background:#fef2f2; color:#ef4444; }
    .fr-stat.red::after { background:#ef4444; }
    .fr-stat.purple .fr-stat-icon { background:#faf5ff; color:#8b5cf6; }
    .fr-stat.purple::after { background:#8b5cf6; }
    .fr-stat.indigo .fr-stat-icon { background:#eef2ff; color:#6366f1; }
    .fr-stat.indigo::after { background:#6366f1; }

    /* Chart Section */
    .fr-chart-card {
        background:#fff; border-radius:1rem; border:1px solid #f1f5f9;
        padding:1.5rem 2rem;
    }
    .fr-chart-header {
        display:flex; align-items:center; justify-content:space-between;
        margin-bottom:1rem;
    }
    .fr-section-title {
        font-size:.7rem; font-weight:700; letter-spacing:.12em;
        text-transform:uppercase; color:#94a3b8;
        display:flex; align-items:center; gap:.5rem;
    }
    .fr-section-title svg { width:.875rem; height:.875rem; }

    /* Table Card */
    .fr-table-card {
        background:#fff; border-radius:1rem; border:1px solid #f1f5f9;
        overflow:hidden;
    }
    .fr-table-header {
        padding:1.25rem 2rem;
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:.75rem;
    }
    .fr-export-btn {
        display:inline-flex; align-items:center; gap:.375rem;
        padding:.5rem 1.25rem; border-radius:.5rem;
        background:#10b981; color:#fff; font-size:.75rem; font-weight:600;
        border:none; cursor:pointer; transition:all .2s;
    }
    .fr-export-btn:hover { background:#059669; transform:translateY(-1px); }
    .fr-export-btn svg { width:1rem; height:1rem; }

    .fr-table { width:100%; border-collapse:collapse; }
    .fr-table thead { background:#f8fafc; }
    .fr-table th {
        padding:.75rem 1rem; text-align:left;
        font-size:.65rem; font-weight:700; letter-spacing:.1em;
        text-transform:uppercase; color:#64748b;
        border-bottom:1px solid #f1f5f9;
    }
    .fr-table td {
        padding:.75rem 1rem; font-size:.825rem; color:#334155;
        border-bottom:1px solid #f8fafc;
    }
    .fr-table tbody tr { transition:background .15s; }
    .fr-table tbody tr:hover { background:#f8fafc; }
    .fr-table .fw { font-weight:700; color:#0f172a; }
    .fr-table .mono { font-family:ui-monospace,monospace; font-size:.8rem; }

    /* Badges */
    .fr-badge {
        display:inline-flex; align-items:center; padding:.2rem .65rem;
        border-radius:2rem; font-size:.65rem; font-weight:600; border:1px solid;
        white-space:nowrap;
    }
    .fr-badge-ok   { background:#f0fdf4; color:#16a34a; border-color:#bbf7d0; }
    .fr-badge-warn { background:#fffbeb; color:#d97706; border-color:#fde68a; }
    .fr-badge-err  { background:#fef2f2; color:#dc2626; border-color:#fecaca; }
    .fr-badge-info { background:#eff6ff; color:#2563eb; border-color:#bfdbfe; }
    .fr-badge-gray { background:#f8fafc; color:#64748b; border-color:#e2e8f0; }

    /* Empty State */
    .fr-empty {
        text-align:center; padding:3rem 1rem; color:#94a3b8;
    }
    .fr-empty svg { width:3rem; height:3rem; margin:0 auto .75rem; opacity:.5; }
    .fr-empty p { font-size:.875rem; }

    /* Section Divider */
    .fr-divider {
        display:flex; align-items:center; gap:1rem;
        padding:.5rem 0;
    }
    .fr-divider-line {
        flex:1; height:1px; background:#e2e8f0;
    }
    .fr-divider-label {
        font-size:.8rem; font-weight:700; letter-spacing:.1em;
        text-transform:uppercase; color:#64748b;
        display:flex; align-items:center; gap:.5rem;
        white-space:nowrap;
    }
    .fr-divider-label svg { width:1rem; height:1rem; }

    /* Net Profit Banner */
    .fr-net-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius:1rem; padding:1.5rem 2rem;
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:1rem;
    }
    .fr-net-item { text-align:center; flex:1; min-width:140px; }
    .fr-net-label { font-size:.65rem; font-weight:600; text-transform:uppercase; letter-spacing:.1em; color:#64748b; }
    .fr-net-value { font-size:1.4rem; font-weight:800; color:#f1f5f9; margin-top:.2rem; }
    .fr-net-value.income { color:#34d399; }
    .fr-net-value.expense { color:#f87171; }
    .fr-net-value.profit { color:#60a5fa; }
    .fr-net-sep { width:1px; height:3rem; background:#334155; }

    /* Dark mode overrides */
    .dark .fr-filter, .dark .fr-stat, .dark .fr-chart-card, .dark .fr-table-card {
        background:#1e293b; border-color:#334155;
    }
    .dark .fr-input { background:#0f172a; border-color:#334155; color:#e2e8f0; }
    .dark .fr-stat-value { color:#f1f5f9; }
    .dark .fr-table thead { background:#0f172a; }
    .dark .fr-table th { color:#94a3b8; border-color:#334155; }
    .dark .fr-table td { color:#cbd5e1; border-color:#1e293b; }
    .dark .fr-table tbody tr:hover { background:#0f172a; }
    .dark .fr-table .fw { color:#f1f5f9; }
    .dark .fr-preset-btn { background:#0f172a; border-color:#334155; color:#94a3b8; }
    .dark .fr-preset-btn:hover { background:#334155; color:#f1f5f9; }
    .dark .fr-stat-label, .dark .fr-stat-sub, .dark .fr-section-title, .dark .fr-filter-title { color:#64748b; }
    .dark .fr-divider-line { background:#334155; }
    .dark .fr-divider-label { color:#94a3b8; }
    .dark .fr-net-banner { background:linear-gradient(135deg, #020617 0%, #0f172a 100%); }
</style>

@php
    $stats = $this->stats;
    $orders = $this->orders;
    $purchaseStats = $this->purchaseStats;
    $purchases = $this->purchases;
    $netProfit = $stats['totalRevenue'] - $purchaseStats['totalSpent'];
@endphp

<div class="fr-wrapper">

    {{-- ① DATE FILTER --}}
    <div class="fr-filter">
        <div class="fr-filter-header">
            <div class="fr-filter-title">
                <x-heroicon-o-funnel class="w-4 h-4" />
                Filter Periode
            </div>
            <div class="fr-presets">
                <button wire:click="presetToday" class="fr-preset-btn" type="button">Hari Ini</button>
                <button wire:click="presetWeek" class="fr-preset-btn" type="button">Minggu Ini</button>
                <button wire:click="presetMonth" class="fr-preset-btn" type="button">Bulan Ini</button>
                <button wire:click="presetYear" class="fr-preset-btn" type="button">Tahun Ini</button>
            </div>
        </div>
        <div class="fr-filter-row">
            <div class="fr-input-group">
                <label class="fr-input-label">Tanggal Mulai</label>
                <input type="date" wire:model.live="start_date" class="fr-input" />
            </div>
            <div class="fr-input-group">
                <label class="fr-input-label">Tanggal Selesai</label>
                <input type="date" wire:model.live="end_date" class="fr-input" />
            </div>
            <button wire:click="applyFilter" class="fr-filter-btn" type="button">
                <span wire:loading.remove wire:target="applyFilter">Terapkan Filter</span>
                <span wire:loading wire:target="applyFilter">Memuat...</span>
            </button>
        </div>
    </div>

    {{-- ★ NET PROFIT BANNER --}}
    <div class="fr-net-banner">
        <div class="fr-net-item">
            <p class="fr-net-label">Total Pendapatan</p>
            <p class="fr-net-value income">Rp {{ number_format($stats['totalRevenue'], 0, ',', '.') }}</p>
        </div>
        <div class="fr-net-sep"></div>
        <div class="fr-net-item">
            <p class="fr-net-label">Total Pembelian</p>
            <p class="fr-net-value expense">Rp {{ number_format($purchaseStats['totalSpent'], 0, ',', '.') }}</p>
        </div>
        <div class="fr-net-sep"></div>
        <div class="fr-net-item">
            <p class="fr-net-label">Laba Bersih</p>
            <p class="fr-net-value profit">Rp {{ number_format($netProfit, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- SECTION: PENJUALAN (SALES) --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div class="fr-divider">
        <div class="fr-divider-line"></div>
        <div class="fr-divider-label">
            <x-heroicon-o-arrow-trending-up class="w-4 h-4" />
            Laporan Penjualan
        </div>
        <div class="fr-divider-line"></div>
    </div>

    {{-- ② SALES SUMMARY STATS --}}
    <div class="fr-stats">
        {{-- Total Pendapatan --}}
        <div class="fr-stat green">
            <div class="fr-stat-icon">
                <x-heroicon-o-banknotes class="w-5 h-5" />
            </div>
            <p class="fr-stat-label">Total Pendapatan</p>
            <p class="fr-stat-value">Rp {{ number_format($stats['totalRevenue'], 0, ',', '.') }}</p>
            <p class="fr-stat-sub">Dari pesanan yang sudah lunas</p>
        </div>

        {{-- Jumlah Transaksi --}}
        <div class="fr-stat blue">
            <div class="fr-stat-icon">
                <x-heroicon-o-shopping-bag class="w-5 h-5" />
            </div>
            <p class="fr-stat-label">Jumlah Transaksi</p>
            <p class="fr-stat-value">{{ number_format($stats['totalTransactions']) }}</p>
            <p class="fr-stat-sub">
                {{ $stats['paidCount'] }} lunas · {{ $stats['unpaidCount'] }} belum bayar
            </p>
        </div>

        {{-- Rata-rata Order --}}
        <div class="fr-stat amber">
            <div class="fr-stat-icon">
                <x-heroicon-o-calculator class="w-5 h-5" />
            </div>
            <p class="fr-stat-label">Rata-rata Order</p>
            <p class="fr-stat-value">Rp {{ number_format($stats['avgOrderValue'], 0, ',', '.') }}</p>
            <p class="fr-stat-sub">Per transaksi lunas</p>
        </div>

        {{-- Dibatalkan --}}
        <div class="fr-stat red">
            <div class="fr-stat-icon">
                <x-heroicon-o-x-circle class="w-5 h-5" />
            </div>
            <p class="fr-stat-label">Pesanan Dibatalkan</p>
            <p class="fr-stat-value">{{ $stats['cancelledOrders'] }}</p>
            <p class="fr-stat-sub">Dalam periode ini</p>
        </div>
    </div>

    {{-- ③ REVENUE CHART --}}
    <div class="fr-chart-card">
        <div class="fr-chart-header">
            <div class="fr-section-title">
                <x-heroicon-o-chart-bar class="w-4 h-4" />
                Grafik Pendapatan
            </div>
            <div style="font-size:.75rem; color:#94a3b8;">
                {{ \Carbon\Carbon::parse($this->start_date)->format('d M Y') }} —
                {{ \Carbon\Carbon::parse($this->end_date)->format('d M Y') }}
            </div>
        </div>
        @livewire(\App\Filament\Widgets\RevenueChartWidget::class, [
            'pageFilters' => [
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
            ],
        ], key('revenue-chart-' . $this->start_date . '-' . $this->end_date))
    </div>

    {{-- ④ SALES TRANSACTION TABLE --}}
    <div class="fr-table-card">
        <div class="fr-table-header">
            <div class="fr-section-title">
                <x-heroicon-o-table-cells class="w-4 h-4" />
                Detail Transaksi Penjualan
                <span style="font-weight:400; text-transform:none; letter-spacing:0; font-size:.8rem; color:#64748b;">
                    ({{ $orders->count() }} pesanan)
                </span>
            </div>
            <button wire:click="exportExcel" class="fr-export-btn" type="button">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span wire:loading.remove wire:target="exportExcel">Ekspor Penjualan</span>
                <span wire:loading wire:target="exportExcel">Mengunduh...</span>
            </button>
        </div>

        @if($orders->count() > 0)
            <div style="overflow-x:auto;">
                <table class="fr-table">
                    <thead>
                        <tr>
                            <th>No. Order</th>
                            <th>Tanggal</th>
                            <th>Customer</th>
                            <th>Subtotal</th>
                            <th>Ongkir</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="fw mono">{{ $order->order_number }}</td>
                                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <div class="fw">{{ $order->customer_name }}</div>
                                    <div style="font-size:.7rem; color:#94a3b8;">{{ $order->customer_email }}</div>
                                </td>
                                <td>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                                <td class="fw">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $pBadge = match($order->payment_status) {
                                            'paid' => 'fr-badge-ok',
                                            'unpaid' => 'fr-badge-warn',
                                            'failed' => 'fr-badge-err',
                                            'refunded' => 'fr-badge-info',
                                            default => 'fr-badge-gray',
                                        };
                                        $pLabel = match($order->payment_status) {
                                            'paid' => 'Lunas',
                                            'unpaid' => 'Belum Bayar',
                                            'failed' => 'Gagal',
                                            'refunded' => 'Refund',
                                            default => ucfirst($order->payment_status),
                                        };
                                    @endphp
                                    <span class="fr-badge {{ $pBadge }}">{{ $pLabel }}</span>
                                </td>
                                <td>
                                    @php
                                        $sBadge = match($order->status) {
                                            'delivered' => 'fr-badge-ok',
                                            'shipped','in_production','confirmed','quality_check','packing' => 'fr-badge-info',
                                            'pending' => 'fr-badge-warn',
                                            'cancelled' => 'fr-badge-err',
                                            default => 'fr-badge-gray',
                                        };
                                        $sLabel = match($order->status) {
                                            'pending' => 'Menunggu',
                                            'confirmed' => 'Dikonfirmasi',
                                            'in_production' => 'Produksi',
                                            'quality_check' => 'QC',
                                            'packing' => 'Packing',
                                            'shipped' => 'Dikirim',
                                            'delivered' => 'Selesai',
                                            'cancelled' => 'Dibatalkan',
                                            default => ucfirst($order->status),
                                        };
                                    @endphp
                                    <span class="fr-badge {{ $sBadge }}">{{ $sLabel }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Table Footer Summary --}}
            <div style="padding:1rem 2rem; background:#f8fafc; border-top:1px solid #f1f5f9; display:flex; justify-content:flex-end; gap:2rem;">
                <div style="text-align:right;">
                    <span style="font-size:.65rem; font-weight:600; text-transform:uppercase; letter-spacing:.1em; color:#94a3b8;">Total Subtotal</span>
                    <p style="font-size:.95rem; font-weight:700; color:#0f172a;">Rp {{ number_format($orders->sum('subtotal'), 0, ',', '.') }}</p>
                </div>
                <div style="text-align:right;">
                    <span style="font-size:.65rem; font-weight:600; text-transform:uppercase; letter-spacing:.1em; color:#94a3b8;">Total Ongkir</span>
                    <p style="font-size:.95rem; font-weight:700; color:#0f172a;">Rp {{ number_format($orders->sum('shipping_cost'), 0, ',', '.') }}</p>
                </div>
                <div style="text-align:right;">
                    <span style="font-size:.65rem; font-weight:600; text-transform:uppercase; letter-spacing:.1em; color:#94a3b8;">Grand Total</span>
                    <p style="font-size:1.1rem; font-weight:800; color:#10b981;">Rp {{ number_format($orders->sum('total'), 0, ',', '.') }}</p>
                </div>
            </div>
        @else
            <div class="fr-empty">
                <x-heroicon-o-document-magnifying-glass class="w-12 h-12" />
                <p style="font-weight:600; margin-bottom:.25rem;">Tidak ada data transaksi</p>
                <p>Tidak ditemukan pesanan dalam periode yang dipilih.</p>
            </div>
        @endif
    </div>

    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- SECTION: PEMBELIAN (PURCHASES) --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div class="fr-divider">
        <div class="fr-divider-line"></div>
        <div class="fr-divider-label">
            <x-heroicon-o-arrow-trending-down class="w-4 h-4" />
            Laporan Pembelian
        </div>
        <div class="fr-divider-line"></div>
    </div>

    {{-- ⑤ PURCHASE SUMMARY STATS --}}
    <div class="fr-stats">
        {{-- Total Pembelian --}}
        <div class="fr-stat purple">
            <div class="fr-stat-icon">
                <x-heroicon-o-truck class="w-5 h-5" />
            </div>
            <p class="fr-stat-label">Total Pembelian</p>
            <p class="fr-stat-value">Rp {{ number_format($purchaseStats['totalSpent'], 0, ',', '.') }}</p>
            <p class="fr-stat-sub">Dari pembelian status diterima</p>
        </div>

        {{-- Jumlah Pembelian --}}
        <div class="fr-stat indigo">
            <div class="fr-stat-icon">
                <x-heroicon-o-clipboard-document-list class="w-5 h-5" />
            </div>
            <p class="fr-stat-label">Jumlah Pembelian</p>
            <p class="fr-stat-value">{{ number_format($purchaseStats['totalTransactions']) }}</p>
            <p class="fr-stat-sub">
                {{ $purchaseStats['receivedCount'] }} diterima · {{ $purchaseStats['pendingCount'] }} menunggu
            </p>
        </div>

        {{-- Rata-rata Pembelian --}}
        <div class="fr-stat amber">
            <div class="fr-stat-icon">
                <x-heroicon-o-receipt-percent class="w-5 h-5" />
            </div>
            <p class="fr-stat-label">Rata-rata Pembelian</p>
            <p class="fr-stat-value">Rp {{ number_format($purchaseStats['avgPurchaseValue'], 0, ',', '.') }}</p>
            <p class="fr-stat-sub">Per transaksi diterima</p>
        </div>

        {{-- Dibatalkan --}}
        <div class="fr-stat red">
            <div class="fr-stat-icon">
                <x-heroicon-o-x-circle class="w-5 h-5" />
            </div>
            <p class="fr-stat-label">Pembelian Dibatalkan</p>
            <p class="fr-stat-value">{{ $purchaseStats['cancelledCount'] }}</p>
            <p class="fr-stat-sub">Dalam periode ini</p>
        </div>
    </div>

    {{-- ⑥ PURCHASE DETAIL TABLE --}}
    <div class="fr-table-card">
        <div class="fr-table-header">
            <div class="fr-section-title">
                <x-heroicon-o-table-cells class="w-4 h-4" />
                Detail Transaksi Pembelian
                <span style="font-weight:400; text-transform:none; letter-spacing:0; font-size:.8rem; color:#64748b;">
                    ({{ $purchases->count() }} transaksi)
                </span>
            </div>
            <button wire:click="exportPurchaseExcel" class="fr-export-btn" type="button">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span wire:loading.remove wire:target="exportPurchaseExcel">Ekspor Pembelian</span>
                <span wire:loading wire:target="exportPurchaseExcel">Mengunduh...</span>
            </button>
        </div>

        @if($purchases->count() > 0)
            <div style="overflow-x:auto;">
                <table class="fr-table">
                    <thead>
                        <tr>
                            <th>No. Pembelian</th>
                            <th>Tanggal</th>
                            <th>Supplier</th>
                            <th>Jumlah Item</th>
                            <th>Total Biaya</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($purchases as $purchase)
                            <tr>
                                <td class="fw mono">{{ $purchase->purchase_number }}</td>
                                <td>{{ $purchase->purchase_date->format('d M Y') }}</td>
                                <td>
                                    <div class="fw">{{ $purchase->supplier->name ?? '-' }}</div>
                                </td>
                                <td>{{ $purchase->items->sum('quantity') }} item</td>
                                <td class="fw">Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $psBadge = match($purchase->status) {
                                            'received' => 'fr-badge-ok',
                                            'pending' => 'fr-badge-warn',
                                            'cancelled' => 'fr-badge-err',
                                            default => 'fr-badge-gray',
                                        };
                                        $psLabel = match($purchase->status) {
                                            'pending' => 'Menunggu',
                                            'received' => 'Diterima',
                                            'cancelled' => 'Dibatalkan',
                                            default => ucfirst($purchase->status),
                                        };
                                    @endphp
                                    <span class="fr-badge {{ $psBadge }}">{{ $psLabel }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Table Footer Summary --}}
            <div style="padding:1rem 2rem; background:#f8fafc; border-top:1px solid #f1f5f9; display:flex; justify-content:flex-end; gap:2rem;">
                <div style="text-align:right;">
                    <span style="font-size:.65rem; font-weight:600; text-transform:uppercase; letter-spacing:.1em; color:#94a3b8;">Total Biaya Pembelian</span>
                    <p style="font-size:1.1rem; font-weight:800; color:#f87171;">Rp {{ number_format($purchases->sum('total_cost'), 0, ',', '.') }}</p>
                </div>
            </div>
        @else
            <div class="fr-empty">
                <x-heroicon-o-document-magnifying-glass class="w-12 h-12" />
                <p style="font-weight:600; margin-bottom:.25rem;">Tidak ada data pembelian</p>
                <p>Tidak ditemukan transaksi pembelian dalam periode yang dipilih.</p>
            </div>
        @endif
    </div>

</div>
</x-filament-panels::page>
