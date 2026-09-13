<?php

namespace App\Filament\Resources\Purchases\Schemas;

use App\Models\Supplier;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class PurchaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pembelian')
                    ->columns(2)
                    ->schema([
                        Select::make('supplier_id')
                            ->label('Supplier')
                            ->options(Supplier::pluck('name', 'id'))
                            ->searchable()
                            ->required()
                            ->disabled(fn ($record) => $record && in_array($record->status, ['received', 'cancelled'])),

                        DatePicker::make('purchase_date')
                            ->label('Tanggal Pembelian')
                            ->required()
                            ->default(now())
                            ->disabled(fn ($record) => $record && in_array($record->status, ['received', 'cancelled'])),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending'   => 'Menunggu',
                                'received'  => 'Diterima (Update Stok)',
                                'cancelled' => 'Dibatalkan',
                            ])
                            ->required()
                            ->default('pending')
                            ->disabled(fn ($record) => $record && in_array($record->status, ['received', 'cancelled'])),

                        Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(3)
                            ->columnSpanFull()
                            ->disabled(fn ($record) => $record && in_array($record->status, ['received', 'cancelled'])),
                    ]),

                Section::make('Item Pembelian')
                    ->description(fn ($record) => $record && in_array($record->status, ['received', 'cancelled'])
                        ? 'Item tidak dapat diubah karena pembelian sudah ' . ($record->status === 'received' ? 'diterima.' : 'dibatalkan.')
                        : 'Tambahkan produk yang dibeli dari supplier.')
                    ->schema([
                        Repeater::make('items')
                            ->relationship('items')
                            ->label('')
                            ->addActionLabel('+ Tambah Item')
                            ->schema([
                                // Baris 1: Pilih produk
                                Grid::make(2)
                                    ->schema([
                                        Select::make('product_type')
                                            ->label('Tipe Produk')
                                            ->options([
                                                'App\Models\Deck'     => 'Deck',
                                                'App\Models\Wheel'    => 'Wheel',
                                                'App\Models\Truck'    => 'Truck',
                                                'App\Models\Griptape' => 'Griptape',
                                            ])
                                            ->required()
                                            ->live()
                                            ->afterStateUpdated(fn ($set) => $set('product_id', null)),

                                        Select::make('product_id')
                                            ->label('Nama Produk')
                                            ->options(function ($get) {
                                                $type = $get('product_type');
                                                if (!$type || !class_exists($type)) {
                                                    return [];
                                                }
                                                return $type::pluck('name', 'id')->toArray();
                                            })
                                            ->required()
                                            ->searchable()
                                            ->live()
                                            ->afterStateUpdated(function ($set, $get, $state) {
                                                $type = $get('product_type');
                                                if ($type && $state && class_exists($type)) {
                                                    $product = $type::find($state);
                                                    if ($product) {
                                                        $set('unit_cost', $product->price);
                                                        $qty = max(1, (int) $get('quantity'));
                                                        $set('subtotal', $qty * $product->price);
                                                    }
                                                }
                                            }),
                                    ]),

                                // Baris 2: Jumlah, harga, subtotal
                                Grid::make(3)
                                    ->schema([
                                        TextInput::make('quantity')
                                            ->label('Jumlah')
                                            ->numeric()
                                            ->required()
                                            ->default(1)
                                            ->minValue(1)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function ($set, $get) {
                                                $qty  = max(1, (int) $get('quantity'));
                                                $cost = (float) $get('unit_cost');
                                                $set('subtotal', $qty * $cost);
                                            }),

                                        TextInput::make('unit_cost')
                                            ->label('Harga Satuan')
                                            ->numeric()
                                            ->required()
                                            ->prefix('Rp')
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function ($set, $get) {
                                                $qty  = max(1, (int) $get('quantity'));
                                                $cost = (float) $get('unit_cost');
                                                $set('subtotal', $qty * $cost);
                                            }),

                                        TextInput::make('subtotal')
                                            ->label('Subtotal')
                                            ->numeric()
                                            ->disabled()
                                            ->dehydrated()
                                            ->prefix('Rp'),
                                    ]),
                            ])
                            ->itemLabel(function (array $state): ?string {
                                $type      = $state['product_type'] ?? null;
                                $productId = $state['product_id'] ?? null;
                                if ($type && $productId && class_exists($type)) {
                                    $product  = $type::find($productId);
                                    $qty      = $state['quantity'] ?? 0;
                                    $subtotal = $state['subtotal'] ?? 0;
                                    return ($product?->name ?? '—')
                                        . ' × ' . $qty
                                        . '  →  Rp ' . number_format((float) $subtotal, 0, ',', '.');
                                }
                                return null;
                            })
                            ->collapsible()
                            ->defaultItems(0)
                            ->reorderable(false)
                            ->columnSpanFull()
                            ->deletable(fn ($record) => !($record && in_array($record->status, ['received', 'cancelled'])))
                            ->addable(fn ($record) => !($record && in_array($record->status, ['received', 'cancelled'])))
                            ->disabled(fn ($record) => $record && in_array($record->status, ['received', 'cancelled'])),
                    ])
            ]);
    }
}
