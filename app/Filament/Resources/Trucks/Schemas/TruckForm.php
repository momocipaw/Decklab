<?php

namespace App\Filament\Resources\Trucks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TruckForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Identitas & Visibilitas')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Produk')
                            ->required(),

                        TextInput::make('sku')
                            ->label('SKU / Kode Item')
                            ->placeholder('TR-001')
                            ->helperText('Kode unik untuk pelacakan internal'),

                        Select::make('type')
                            ->label('Tipe Truck')
                            ->options([
                                'standard' => 'Standard',
                                'hollow'   => 'Hollow',
                                'forged'   => 'Forged',
                            ])
                            ->required(),

                        Toggle::make('is_active')
                            ->label('Aktif (Tampilkan di Storefront)')
                            ->default(true)
                            ->columnSpanFull(),
                    ]),

                Section::make('Harga & Stok')
                    ->columns(2)
                    ->schema([
                        TextInput::make('price')
                            ->label('Harga (Rp)')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0),

                        TextInput::make('stock')
                            ->label('Stok')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                    ]),

                Section::make('Detail & Gambar')
                    ->schema([
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),

                        FileUpload::make('image')
                            ->label('Foto Produk')
                            ->image()
                            ->imageEditor(),

                        FileUpload::make('brand_image')
                            ->label('Logo Brand')
                            ->image()
                            ->imageEditor(),
                    ]),
            ]);
    }
}
