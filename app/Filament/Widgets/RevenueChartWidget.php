<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Filament\Widgets\ChartWidget;

class RevenueChartWidget extends ChartWidget
{
    protected ?string $heading = 'Tren Pendapatan';

    protected string $color = 'success';

    protected ?string $maxHeight = '280px';

    // Prevents this widget from appearing on the main dashboard
    protected static bool $isDiscovered = false;

    /**
     * Receive filter data from the parent page.
     *
     * @var array<string, mixed>|null
     */
    public ?array $pageFilters = null;

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $startDate = Carbon::parse($this->pageFilters['start_date'] ?? now()->startOfMonth());
        $endDate = Carbon::parse($this->pageFilters['end_date'] ?? now());
        $diffInDays = $startDate->diffInDays($endDate);

        if ($diffInDays <= 31) {
            return $this->getDailyData($startDate, $endDate);
        }

        return $this->getMonthlyData($startDate, $endDate);
    }

    protected function getDailyData(Carbon $start, Carbon $end): array
    {
        $period = CarbonPeriod::create($start, $end);
        $labels = [];
        $revenue = [];

        foreach ($period as $date) {
            $labels[] = $date->format('d M');
            $revenue[] = (float) Order::where('payment_status', 'paid')
                ->whereDate('created_at', $date)
                ->sum('total');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan Harian',
                    'data' => $revenue,
                    'fill' => 'start',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'borderColor' => 'rgb(16, 185, 129)',
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getMonthlyData(Carbon $start, Carbon $end): array
    {
        $labels = [];
        $revenue = [];

        $current = $start->copy()->startOfMonth();
        while ($current <= $end) {
            $labels[] = $current->format('M Y');
            $revenue[] = (float) Order::where('payment_status', 'paid')
                ->whereMonth('created_at', $current->month)
                ->whereYear('created_at', $current->year)
                ->when($current->isSameMonth($start), fn ($q) => $q->whereDate('created_at', '>=', $start))
                ->when($current->isSameMonth($end), fn ($q) => $q->whereDate('created_at', '<=', $end))
                ->sum('total');
            $current->addMonth();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan Bulanan',
                    'data' => $revenue,
                    'fill' => 'start',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'borderColor' => 'rgb(16, 185, 129)',
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'callback' => '(value) => "Rp " + value.toLocaleString("id-ID")',
                    ],
                ],
            ],
        ];
    }
}
