<x-filament-panels::page>
<style>
    /* ─── Purchase Report Styles ─── */
    .pr-wrapper { display:flex; flex-direction:column; gap:1.5rem; }

    /* Filter Card */
    .pr-filter {
        background:#fff; border-radius:1rem; border:1px solid #f1f5f9;
        padding:1.5rem 2rem;
    }
    .pr-filter-header {
        display:flex; align-items:center; justify-content:space-between;
        margin-bottom:1rem; flex-wrap:wrap; gap:.75rem;
    }
    .pr-filter-title {
        display:flex; align-items:center; gap:.5rem;
        font-size:.7rem; font-weight:700; letter-spacing:.12em;
        text-transform:uppercase; color:#94a3b8;
    }
    .pr-filter-title svg { width:.875rem; height:.875rem; }
    .pr-presets { display:flex; gap:.375rem; flex-wrap:wrap; }
    .pr-preset-btn {
        padding:.35rem .875rem; border-radius:2rem; font-size:.7rem; font-weight:600;
        border:1px solid #e2e8f0; background:#f8fafc; color:#64748b;
        cursor:pointer; transition:all .2s ease;
    }
    .pr-preset-btn:hover { background:#e2e8f0; color:#1e293b; }
    .pr-filter-row {
        display:flex; align-items:flex-end; gap:1rem; flex-wrap:wrap;
    }
    .pr-input-group { display:flex; flex-direction:column; gap:.25rem; flex:1; min-width:180px; }
    .pr-input-label { font-size:.7rem; font-weight:600; color:#64748b; text-transform:uppercase; letter-spacing:.08em; }
    .pr-input {
        padding:.5rem .875rem; border-radius:.5rem; border:1px solid #e2e8f0;
        font-size:.85rem; color:#0f172a; background:#fff; transition:border-color .2s;
    }
    .pr-input:focus { outline:none; border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.1); }
    .pr-filter-btn {
        padding:.5rem 1.5rem; border-radius:.5rem; border:none;
        background:#1e293b; color:#fff; font-size:.8rem; font-weight:600;
        cursor:pointer; transition:all .2s; white-space:nowrap;
    }
    .pr-filter-btn:hover { background:#334155; transform:translateY(-1px); }

    /* Stats Cards */
    .pr-stats { display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; }
    @media (max-width:1024px) { .pr-stats { grid-template-columns:repeat(2,1fr); } }
    @media (max-width:640px) { .pr-stats { grid-template-columns:1fr; } }
    .pr-stat {
        background:#fff; border-radius:1rem; border:1px solid #f1f5f9;
        padding:1.25rem 1.5rem; position:relative; overflow:hidden;
        transition:transform .2s, box-shadow .2s;
    }
    .pr-stat:hover { transform:translateY(-2px); box-shadow:0 4px 20px rgba(0,0,0,.05); }
    .pr-stat-icon {
        width:2.5rem; height:2.5rem; border-radius:.625rem;
        display:flex; align-items:center; justify-content:center;
        margin-bottom:.75rem;
    }
    .pr-stat-icon svg { width:1.25rem; height:1.25rem; }
    .pr-stat-label { font-size:.7rem; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:.08em; }
    .pr-stat-value { font-size:1.5rem; font-weight:800; color:#0f172a; margin-top:.15rem; letter-spacing:-.02em; }
    .pr-stat-sub { font-size:.75rem; color:#94a3b8; margin-top:.2rem; }
    .pr-stat::after {
        content:''; position:absolute; top:0; right:0; width:5rem; height:5rem;
        border-radius:50%; opacity:.06; transform:translate(1.5rem,-1.5rem);
    }
    .pr-stat.green .pr-stat-icon { background:#ecfdf5; color:#10b981; }
    .pr-stat.green::after { background:#10b981; }
    .pr-stat.blue .pr-stat-icon { background:#eff6ff; color:#3b82f6; }
    .pr-stat.blue::after { background:#3b82f6; }
    .pr-stat.amber .pr-stat-icon { background:#fffbeb; color:#f59e0b; }
    .pr-stat.amber::after { background:#f59e0b; }
    .pr-stat.red .pr-stat-icon { background:#fef2f2; color:#ef4444; }
    .pr-stat.red::after { background:#ef4444; }

    /* Table Card */
    .pr-table-card {
        background:#fff; border-radius:1rem; border:1px solid #f1f5f9;
        overflow:hidden;
    }
    .pr-table-header {
        padding:1.25rem 2rem;
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:.75rem;
    }
    .pr-export-btn {
        display:inline-flex; align-items:center; gap:.375rem;
        padding:.5rem 1.25rem; border-radius:.5rem;
        background:#10b981; color:#fff; font-size:.75rem; font-weight:600;
        border:none; cursor:pointer; transition:all .2s;
    }
    .pr-export-btn:hover { background:#059669; transform:translateY(-1px); }
    .pr-export-btn svg { width:1rem; height:1rem; }

    .pr-table { width:100%; border-collapse:collapse; }
    .pr-table thead { background:#f8fafc; }
    .pr-table th {
        padding:.75rem 1rem; text-align:left;
        font-size:.65rem; font-weight:700; letter-spacing:.1em;
        text-transform:uppercase; color:#64748b;
        border-bottom:1px solid #f1f5f9;
    }
    .pr-table td {
        padding:.75rem 1rem; font-size:.825rem; color:#334155;
        border-bottom:1px solid #f8fafc;
    }
    .pr-table tbody tr { transition:background .15s; }
    .pr-table tbody tr:hover { background:#f8fafc; }
    .pr-table .fw { font-weight:700; color:#0f172a; }
    .pr-table .mono { font-family:ui-monospace,monospace; font-size:.8rem; }

    /* Badges */
    .pr-badge {
        display:inline-flex; align-items:center; padding:.2rem .65rem;
        border-radius:2rem; font-size:.65rem; font-weight:600; border:1px solid;
        white-space:nowrap;
    }
    .pr-badge-ok   { background:#f0fdf4; color:#16a34a; border-color:#bbf7d0; }
    .pr-badge-warn { background:#fffbeb; color:#d97706; border-color:#fde68a; }
    .pr-badge-err  { background:#fef2f2; color:#dc2626; border-color:#fecaca; }
    .pr-badge-gray { background:#f8fafc; color:#64748b; border-color:#e2e8f0; }

    /* Empty State */
    .pr-empty {
        text-align:center; padding:3rem 1rem; color:#94a3b8;
    }
    .pr-empty svg { width:3rem; height:3rem; margin:0 auto .75rem; opacity:.5; }
    .pr-empty p { font-size:.875rem; }

    /* Dark mode overrides */
    .dark .pr-filter, .dark .pr-stat, .dark .pr-table-card {
        background:#1e293b; border-color:#334155;
    }
    .dark .pr-input { background:#0f172a; border-color:#334155; color:#e2e8f0; }
    .dark .pr-stat-value { color:#f1f5f9; }
    .dark .pr-table thead { background:#0f172a; }
    .dark .pr-table th { color:#94a3b8; border-color:#334155; }
    .dark .pr-table td { color:#cbd5e1; border-color:#1e293b; }
    .dark .pr-table tbody tr:hover { background:#0f172a; }
    .dark .pr-table .fw { color:#f1f5f9; }
    .dark .pr-preset-btn { background:#0f172a; border-color:#334155; color:#94a3b8; }
    .dark .pr-preset-btn:hover { background:#334155; color:#f1f5f9; }
    .dark .pr-stat-label, .dark .pr-stat-sub, .dark .pr-filter-title { color:#64748b; }
</style>

@php
    $stats = $this->stats;
    $purchases = $this->purchases;
@endphp

<div class="pr-wrapper">

    {{-- ① DATE FILTER --}}
    <div class="pr-filter">
        <div class="pr-filter-header">
            <div class="pr-filter-title">
                <x-heroicon-o-funnel class="w-4 h-4" />
                Filter Periode
            </div>
            <div class="pr-presets">
                <button wire:click="presetToday" class="pr-preset-btn" type="button">Hari Ini</button>
                <button wire:click="presetWeek" class="pr-preset-btn" type="button">Minggu Ini</button>
                <button wire:click="presetMonth" class="pr-preset-btn" type="button">Bulan Ini</button>
                <button wire:click="presetYear" class="pr-preset-btn" type="button">Tahun Ini</button>
            </div>
        </div>
        <div class="pr-filter-row">
            <div class="pr-input-group">
                <label class="pr-input-label">Tanggal Mulai</label>
                <input type="date" wire:model.live="start_date" class="pr-input" />
            </div>
            <div class="pr-input-group">
                <label class="pr-input-label">Tanggal Selesai</label>
                <input type="date" wire:model.live="end_date" class="pr-input" />
            </div>
            <button wire:click="applyFilter" class="pr-filter-btn" type="button">
                <span wire:loading.remove wire:target="applyFilter">Terapkan Filter</span>
                <span wire:loading wire:target="applyFilter">Memuat...</span>
            </button>
        </div>
    </div>

    {{-- ② SUMMARY STATS --}}
    <div class="pr-stats">
        {{-- Total Pengeluaran Pembelian --}}
        <div class="pr-stat green">
            <div class="pr-stat-icon">
                <x-heroicon-o-banknotes class="w-5 h-5" />
            </div>
            <p class="pr-stat-label">Total Pembelian</p>
            <p class="pr-stat-value">Rp {{ number_format($stats['totalSpent'], 0, ',', '.') }}</p>
            <p class="pr-stat-sub">Dari pembelian status diterima</p>
        </div>

        {{-- Jumlah Pembelian --}}
        <div class="pr-stat blue">
            <div class="pr-stat-icon">
                <x-heroicon-o-shopping-bag class="w-5 h-5" />
            </div>
            <p class="pr-stat-label">Jumlah Pembelian</p>
            <p class="pr-stat-value">{{ number_format($stats['totalTransactions']) }}</p>
            <p class="pr-stat-sub">
                {{ $stats['receivedCount'] }} diterima · {{ $stats['pendingCount'] }} menunggu
            </p>
        </div>

        {{-- Rata-rata Pembelian --}}
        <div class="pr-stat amber">
            <div class="pr-stat-icon">
                <x-heroicon-o-calculator class="w-5 h-5" />
            </div>
            <p class="pr-stat-label">Rata-rata Pembelian</p>
            <p class="pr-stat-value">Rp {{ number_format($stats['avgPurchaseValue'], 0, ',', '.') }}</p>
            <p class="pr-stat-sub">Per transaksi diterima</p>
        </div>

        {{-- Dibatalkan --}}
        <div class="pr-stat red">
            <div class="pr-stat-icon">
                <x-heroicon-o-x-circle class="w-5 h-5" />
            </div>
            <p class="pr-stat-label">Pembelian Dibatalkan</p>
            <p class="pr-stat-value">{{ $stats['cancelledCount'] }}</p>
            <p class="pr-stat-sub">Dalam periode ini</p>
        </div>
    </div>

    {{-- ③ DETAIL TABLE --}}
    <div class="pr-table-card">
        <div class="pr-table-header">
            <div class="pr-section-title">
                <x-heroicon-o-table-cells class="w-4 h-4" />
                Detail Pembelian
                <span style="font-weight:400; text-transform:none; letter-spacing:0; font-size:.8rem; color:#64748b;">
                    ({{ $purchases->count() }} transaksi)
                </span>
            </div>
            <button wire:click="exportExcel" class="pr-export-btn" type="button">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span wire:loading.remove wire:target="exportExcel">Ekspor Excel</span>
                <span wire:loading wire:target="exportExcel">Mengunduh...</span>
            </button>
        </div>

        @if($purchases->count() > 0)
            <div style="overflow-x:auto;">
                <table class="pr-table">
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
                                <td>{{ $purchase->items->sum('quantity') }} items</td>
                                <td class="fw">Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $statusBadge = match($purchase->status) {
                                            'received' => 'pr-badge-ok',
                                            'pending' => 'pr-badge-warn',
                                            'cancelled' => 'pr-badge-err',
                                            default => 'pr-badge-gray',
                                        };
                                        $statusLabel = match($purchase->status) {
                                            'pending' => 'Menunggu',
                                            'received' => 'Diterima',
                                            'cancelled' => 'Dibatalkan',
                                            default => ucfirst($purchase->status),
                                        };
                                    @endphp
                                    <span class="pr-badge {{ $statusBadge }}">{{ $statusLabel }}</span>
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
                    <p style="font-size:1.1rem; font-weight:800; color:#10b981;">Rp {{ number_format($purchases->sum('total_cost'), 0, ',', '.') }}</p>
                </div>
            </div>
        @else
            <div class="pr-empty">
                <x-heroicon-o-document-magnifying-glass class="w-12 h-12" />
                <p style="font-weight:600; margin-bottom:.25rem;">Tidak ada data pembelian</p>
                <p>Tidak ditemukan transaksi pembelian dalam periode yang dipilih.</p>
            </div>
        @endif
    </div>

</div>
</x-filament-panels::page>
