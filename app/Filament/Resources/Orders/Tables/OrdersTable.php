<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->withCount('items'))
            ->columns([
                TextColumn::make('order_number')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable(),

                TextColumn::make('customer_name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('customer_email')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('customer_phone')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('items_count')
                    ->label('Total Item')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn ($state) => $state . ' item' . ($state != 1 ? 's' : ''))
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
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
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'pending'       => 'warning',
                        'confirmed'     => 'info',
                        'in_production' => 'primary',
                        'quality_check' => 'info',
                        'packing'       => 'info',
                        'shipped'       => 'success',
                        'delivered'     => 'success',
                        'cancelled'     => 'danger',
                        default         => 'gray',
                    }),

                TextColumn::make('payment_status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'unpaid'   => 'Belum Bayar',
                        'paid'     => 'Lunas',
                        'failed'   => 'Gagal',
                        'refunded' => 'Refund',
                        default    => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'unpaid'   => 'warning',
                        'paid'     => 'success',
                        'failed'   => 'danger',
                        'refunded' => 'gray',
                        default    => 'gray',
                    }),

                TextColumn::make('total')
                    ->numeric()
                    ->sortable()
                    ->money('IDR'),

                TextColumn::make('bank_destination')
                    ->formatStateUsing(fn (?string $state) => match ($state) {
                        'mandiri' => 'Mandiri',
                        'bca'     => 'BCA',
                        'bri'     => 'BRI',
                        default   => '-',
                    })
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('shipping_zone')
                    ->label('Zona Kirim')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending'       => 'Menunggu Pembayaran',
                        'confirmed'     => 'Dikonfirmasi',
                        'in_production' => 'Dalam Produksi',
                        'quality_check' => 'Quality Check',
                        'packing'       => 'Packing',
                        'shipped'       => 'Dikirim',
                        'delivered'     => 'Selesai',
                        'cancelled'     => 'Dibatalkan',
                    ]),
                SelectFilter::make('payment_status')
                    ->options([
                        'unpaid'   => 'Belum Bayar',
                        'paid'     => 'Lunas',
                        'failed'   => 'Gagal',
                        'refunded' => 'Refund',
                    ]),
                SelectFilter::make('bank_destination')
                    ->options([
                        'mandiri' => 'Bank Mandiri',
                        'bca'     => 'Bank BCA',
                        'bri'     => 'Bank BRI',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
