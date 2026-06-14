<?php

namespace App\Filament\Widgets;

use App\Models\Deck;
use App\Models\Griptape;
use App\Models\Order;
use App\Models\Truck;
use App\Models\Wheel;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Today's orders
        $todayOrders = Order::whereDate('created_at', today())->count();

        // Weekly trend for today's orders (last 7 days)
        $dailyOrders = collect(range(6, 0))->map(fn($i) =>
            Order::whereDate('created_at', now()->subDays($i))->count()
        )->toArray();

        // This month's revenue (paid orders)
        $monthRevenue = Order::where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');

        // Pending orders
        $pendingOrders = Order::where('status', 'pending')->count();

        // Low stock count (stock <= 5 across all component types)
        $lowStockCount = Deck::where('stock', '<=', 5)->count()
            + Truck::where('stock', '<=', 5)->count()
            + Wheel::where('stock', '<=', 5)->count()
            + Griptape::where('stock', '<=', 5)->count();

        return [
            Stat::make('Pesanan Hari Ini', $todayOrders)
                ->description('Total pesanan masuk hari ini')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->chart($dailyOrders)
                ->color('primary'),

            Stat::make('Pendapatan Bulan Ini', 'Rp ' . number_format($monthRevenue, 0, ',', '.'))
                ->description('Dari pesanan yang sudah dibayar')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),

            Stat::make('Menunggu Konfirmasi', $pendingOrders)
                ->description('Pesanan belum dikonfirmasi')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingOrders > 0 ? 'warning' : 'gray'),

            Stat::make('Low Stock Alert', $lowStockCount)
                ->description('Komponen dengan stok ≤ 5')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($lowStockCount > 0 ? 'danger' : 'success'),
        ];
    }
}
