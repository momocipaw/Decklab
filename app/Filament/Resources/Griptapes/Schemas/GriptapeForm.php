<?php

namespace App\Filament\Resources\Griptapes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GriptapeForm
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
                            ->placeholder('GP-001'),

                        Toggle::make('is_active')
                            ->label('Aktif (Tampilkan di Storefront)')
                            ->helperText('Nonaktifkan jika stok habis atau produk dihentikan')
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

                Section::make('Deskripsi & Gambar')
                    ->schema([
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->label('Foto Produk')
                            ->image()
                            ->imageEditor()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
