<?php

namespace App\Filament\Pages;

use App\Exports\PurchaseReportExport;
use App\Models\Purchase;
use BackedEnum;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Maatwebsite\Excel\Facades\Excel;

class PurchaseReport extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentChartBar;

    protected static ?string $navigationLabel = 'Laporan Pembelian';

    protected static ?string $title = 'Laporan Pembelian';

    protected static ?int $navigationSort = 3;

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.pages.purchase-report';

    // Filter properties
    public ?string $start_date = null;
    public ?string $end_date = null;

    public static function getNavigationGroup(): ?string
    {
        return 'Purchasing';
    }

    public function mount(): void
    {
        // Default to current month
        $this->start_date = now()->startOfMonth()->format('Y-m-d');
        $this->end_date = now()->format('Y-m-d');
    }

    /**
     * Apply filter from the form.
     */
    public function applyFilter(): void
    {
        // Livewire will automatically bind the properties
    }

    /**
     * Preset: Today
     */
    public function presetToday(): void
    {
        $this->start_date = now()->format('Y-m-d');
        $this->end_date = now()->format('Y-m-d');
    }

    /**
     * Preset: This Week
     */
    public function presetWeek(): void
    {
        $this->start_date = now()->startOfWeek()->format('Y-m-d');
        $this->end_date = now()->format('Y-m-d');
    }

    /**
     * Preset: This Month
     */
    public function presetMonth(): void
    {
        $this->start_date = now()->startOfMonth()->format('Y-m-d');
        $this->end_date = now()->format('Y-m-d');
    }

    /**
     * Preset: This Year
     */
    public function presetYear(): void
    {
        $this->start_date = now()->startOfYear()->format('Y-m-d');
        $this->end_date = now()->format('Y-m-d');
    }

    /**
     * Export to Excel.
     */
    public function exportExcel()
    {
        $start = Carbon::parse($this->start_date)->startOfDay();
        $end = Carbon::parse($this->end_date)->endOfDay();
        $filename = 'laporan-pembelian-' . $this->start_date . '-to-' . $this->end_date . '.xlsx';

        return Excel::download(new PurchaseReportExport($start, $end), $filename);
    }

    /**
     * Computed: Summary stats for the view.
     */
    public function getStatsProperty(): array
    {
        $start = Carbon::parse($this->start_date)->startOfDay();
        $end = Carbon::parse($this->end_date)->endOfDay();

        $receivedPurchases = Purchase::where('status', 'received')
            ->whereBetween('purchase_date', [$start, $end]);

        $allPurchases = Purchase::whereBetween('purchase_date', [$start, $end]);

        $totalSpent = (clone $receivedPurchases)->sum('total_cost');
        $totalTransactions = (clone $allPurchases)->count();
        $avgPurchaseValue = $receivedPurchases->count() > 0 ? $totalSpent / $receivedPurchases->count() : 0;
        
        $pendingCount = Purchase::where('status', 'pending')
            ->whereBetween('purchase_date', [$start, $end])
            ->count();
        $receivedCount = (clone $receivedPurchases)->count();
        $cancelledCount = Purchase::where('status', 'cancelled')
            ->whereBetween('purchase_date', [$start, $end])
            ->count();

        return [
            'totalSpent' => $totalSpent,
            'totalTransactions' => $totalTransactions,
            'avgPurchaseValue' => $avgPurchaseValue,
            'pendingCount' => $pendingCount,
            'receivedCount' => $receivedCount,
            'cancelledCount' => $cancelledCount,
        ];
    }

    /**
     * Computed: Purchases for the detail table.
     */
    public function getPurchasesProperty()
    {
        $start = Carbon::parse($this->start_date)->startOfDay();
        $end = Carbon::parse($this->end_date)->endOfDay();

        return Purchase::with(['supplier', 'items'])
            ->whereBetween('purchase_date', [$start, $end])
            ->orderBy('purchase_date', 'desc')
            ->get();
    }
}
