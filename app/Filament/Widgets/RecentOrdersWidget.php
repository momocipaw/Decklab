<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentOrdersWidget extends BaseWidget
{
    protected int|string|array $columnSpan = 'full';

    public function getHeading(): string
    {
        return 'Recent Orders';
    }

    public static function getSort(): int
    {
        return 2;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('viewAll')
                ->label('View All →')
                ->url(OrderResource::getUrl('index'))
                ->color('gray')
                ->outlined(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('order_number')
                    ->label('Order ID')
                    ->weight('bold')
                    ->copyable(),

                TextColumn::make('customer_name')
                    ->label('Nama Customer'),

                TextColumn::make('total')
                    ->label('Total Harga')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->weight('semibold'),

                TextColumn::make('payment_status')
                    ->label('Status Payment')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'failed' => 'danger',
                        'refunded' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'paid' => 'Paid',
                        'pending' => 'Pending',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                        default => ucfirst($state),
                    }),
            ])
            ->searchable(false)
            ->paginated(false)
            ->recordUrl(null);
    }
}
