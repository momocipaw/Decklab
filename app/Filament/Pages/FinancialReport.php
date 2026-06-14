<?php

namespace App\Filament\Pages;

use App\Exports\FinancialReportExport;
use App\Filament\Widgets\RevenueChartWidget;
use App\Models\Order;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Maatwebsite\Excel\Facades\Excel;

class FinancialReport extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBarSquare;

    protected static ?string $navigationLabel = 'Laporan Keuangan';

    protected static ?string $title = 'Laporan Keuangan';

    protected static ?int $navigationSort = 5;

    protected string $view = 'filament.pages.financial-report';

    // Filter properties
    public ?string $start_date = null;
    public ?string $end_date = null;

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
        // Livewire will automatically bind the properties;
        // just reset the cached data so widgets re-render.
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
        $filename = 'laporan-keuangan-' . $this->start_date . '-to-' . $this->end_date . '.xlsx';

        return Excel::download(new FinancialReportExport($start, $end), $filename);
    }

    /**
     * Computed: Summary stats for the view.
     */
    public function getStatsProperty(): array
    {
        $start = Carbon::parse($this->start_date)->startOfDay();
        $end = Carbon::parse($this->end_date)->endOfDay();

        $paidOrders = Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [$start, $end]);

        $allOrders = Order::whereBetween('created_at', [$start, $end]);

        $totalRevenue = (clone $paidOrders)->sum('total');
        $totalTransactions = (clone $allOrders)->count();
        $avgOrderValue = $totalTransactions > 0 ? $totalRevenue / max((clone $paidOrders)->count(), 1) : 0;
        $cancelledOrders = Order::where('status', 'cancelled')
            ->whereBetween('created_at', [$start, $end])
            ->count();
        $paidCount = (clone $paidOrders)->count();
        $unpaidCount = Order::where('payment_status', 'unpaid')
            ->whereBetween('created_at', [$start, $end])
            ->count();

        return [
            'totalRevenue' => $totalRevenue,
            'totalTransactions' => $totalTransactions,
            'avgOrderValue' => $avgOrderValue,
            'cancelledOrders' => $cancelledOrders,
            'paidCount' => $paidCount,
            'unpaidCount' => $unpaidCount,
        ];
    }

    /**
     * Computed: Orders for the detail table.
     */
    public function getOrdersProperty()
    {
        $start = Carbon::parse($this->start_date)->startOfDay();
        $end = Carbon::parse($this->end_date)->endOfDay();

        return Order::whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Pass filters to widgets (RevenueChartWidget).
     */
    protected function getHeaderWidgets(): array
    {
        return [
            RevenueChartWidget::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 1;
    }

    /**
     * Data passed to header widgets via pageFilters.
     */
    public function getWidgetData(): array
    {
        return [
            'pageFilters' => [
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
            ],
        ];
    }
}
