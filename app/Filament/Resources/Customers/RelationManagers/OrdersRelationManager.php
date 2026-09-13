<?php

namespace App\Filament\Resources\Customers\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersRelationManager extends RelationManager
{
    protected static string $relationship = 'orders';

    protected static ?string $title = 'Riwayat Pesanan';

    protected static ?string $label = 'Pesanan';

    protected static ?string $pluralLabel = 'Riwayat Pesanan';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('order_number')
            ->columns([
                TextColumn::make('order_number')
                    ->label('No. Pesanan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->fontFamily('mono')
                    ->copyable()
                    ->copyMessage('Nomor pesanan disalin!'),

                TextColumn::make('status')
                    ->label('Status Pesanan')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'pending'       => 'Menunggu Pembayaran',
                        'confirmed'     => 'Dikonfirmasi',
                        'in_production' => 'Dalam Produksi',
                        'quality_check' => 'Quality Check',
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
                    ->label('Status Bayar')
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
                    ->label('Total')
                    ->money('IDR')
                    ->sortable()
                    ->weight('semibold'),

                TextColumn::make('payment_method')
                    ->label('Metode Bayar')
                    ->formatStateUsing(fn (?string $state) => match ($state) {
                        'bank_transfer' => 'Transfer Bank',
                        'cod'           => 'COD',
                        default         => $state ?? '—',
                    })
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('bank_destination')
                    ->label('Bank Tujuan')
                    ->formatStateUsing(fn (?string $state) => match ($state) {
                        'mandiri' => 'Bank Mandiri',
                        'bca'     => 'Bank BCA',
                        'bri'     => 'Bank BRI',
                        default   => '—',
                    })
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('courier')
                    ->label('Kurir')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Tanggal Pesan')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Pesanan')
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
                    ->label('Status Bayar')
                    ->options([
                        'unpaid'   => 'Belum Bayar',
                        'paid'     => 'Lunas',
                        'failed'   => 'Gagal',
                        'refunded' => 'Refund',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([5, 10, 25]);
    }
}
