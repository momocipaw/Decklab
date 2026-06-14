<?php

namespace App\Filament\Resources\Decks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DeckForm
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
                            ->placeholder('DK-001')
                            ->helperText('Kode unik untuk pelacakan internal'),

                        Toggle::make('is_active')
                            ->label('Aktif (Tampilkan di Storefront)')
                            ->helperText('Nonaktifkan jika stok habis atau dihentikan')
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
                            ->minValue(0)
                            ->helperText('Peringatan otomatis jika ≤ 5'),
                    ]),

                Section::make('Spesifikasi Deck')
                    ->columns(3)
                    ->schema([
                        TextInput::make('size')
                            ->label('Ukuran (inch)')
                            ->numeric()
                            ->required(),
                        TextInput::make('length')
                            ->label('Panjang (mm)')
                            ->numeric(),
                        TextInput::make('width')
                            ->label('Lebar (mm)')
                            ->numeric(),
                        TextInput::make('wheelbase')
                            ->label('Wheelbase (mm)')
                            ->numeric(),
                        TextInput::make('nose')
                            ->label('Nose (mm)')
                            ->numeric(),
                        TextInput::make('tail')
                            ->label('Tail (mm)')
                            ->numeric(),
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
