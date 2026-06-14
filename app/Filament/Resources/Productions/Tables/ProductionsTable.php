<?php

namespace App\Filament\Resources\Productions\Tables;

use App\Filament\Resources\Productions\ProductionResource;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->latest())
            ->columns([
                TextColumn::make('order_number')
                    ->label('ORDER ID')
                    ->weight('bold')
                    ->prefix('#')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('DATE')
                    ->dateTime('M d, Y')
                    ->sortable(),

                TextColumn::make('customer_name')
                    ->label('CUSTOMER')
                    ->description(fn ($record) => $record->customer_email)
                    ->searchable(),

                TextColumn::make('total')
                    ->label('TOTAL')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->weight('semibold'),

                TextColumn::make('payment_status')
                    ->label('PAYMENT')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'failed' => 'danger',
                        'refunded' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'paid' => 'Completed',
                        'pending' => 'Pending',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                        default => ucfirst($state),
                    }),

                TextColumn::make('status')
                    ->label('STATUS')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'pending'       => 'warning',
                        'confirmed'     => 'info',
                        'in_production' => 'primary',
                        'quality_check' => 'info',
                        'packing'       => 'info',
                        'shipped'       => 'success',
                        'delivered'     => 'success',
                        'cancelled'     => 'danger',
                        default         => 'gray',
                    })
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'pending'       => 'Menunggu',
                        'confirmed'     => 'Dikonfirmasi',
                        'in_production' => 'Produksi',
                        'quality_check' => 'QC',
                        'packing'       => 'Packing',
                        'shipped'       => 'Dikirim',
                        'delivered'     => 'Selesai',
                        'cancelled'     => 'Dibatalkan',
                        default         => ucfirst($state),
                    }),
            ])
            ->recordUrl(fn ($record) => ProductionResource::getUrl('blueprint', ['record' => $record]))
            ->recordActions([
                Action::make('viewBlueprint')
                    ->label('View Blueprint')
                    ->icon('heroicon-m-arrow-right')
                    ->iconPosition('after')
                    ->url(fn ($record) => ProductionResource::getUrl('blueprint', ['record' => $record]))
                    ->color('gray'),
            ])
            ->filters([])
            ->paginated([10, 25, 50]);
    }
}
