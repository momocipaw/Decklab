<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.url')) {
            \Illuminate\Support\Facades\URL::forceRootUrl(config('app.url'));
        }

        // Register Livewire components & resolver for Filament widgets
        if (class_exists(\Livewire\Mechanisms\ComponentRegistry::class)) {
            app(\Livewire\Mechanisms\ComponentRegistry::class)->resolveMissingComponent(function ($name) {
                $class = collect(explode('.', $name))
                    ->map(fn ($segment) => \Illuminate\Support\Str::studly($segment))
                    ->join('\\');

                if (class_exists($class)) {
                    return $class;
                }

                return null;
            });
        }

        if (class_exists(\Livewire\Livewire::class)) {
            \Livewire\Livewire::component('app.filament.widgets.recent-orders-widget', \App\Filament\Widgets\RecentOrdersWidget::class);
            \Livewire\Livewire::component('app.filament.widgets.stats-overview-widget', \App\Filament\Widgets\StatsOverviewWidget::class);
            \Livewire\Livewire::component('app.filament.widgets.revenue-chart-widget', \App\Filament\Widgets\RevenueChartWidget::class);
        }
    }
}
