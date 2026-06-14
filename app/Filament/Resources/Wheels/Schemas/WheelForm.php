<?php

namespace App\Filament\Resources\Wheels\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class WheelForm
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
                            ->placeholder('WH-001'),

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

                Section::make('Spesifikasi Wheel')
                    ->columns(2)
                    ->schema([
                        Select::make('hardness_type')
                            ->label('Tipe Kekerasan')
                            ->options([
                                'soft'   => 'Soft',
                                'medium' => 'Medium',
                                'hard'   => 'Hard',
                            ]),

                        TextInput::make('durometer')
                            ->label('Durometer')
                            ->placeholder('52a'),

                        TextInput::make('grip_level')
                            ->label('Grip Level')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10),

                        TextInput::make('speed_level')
                            ->label('Speed Level')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10),

                        TextInput::make('best_for')
                            ->label('Best For'),

                        TextInput::make('feel')
                            ->label('Feel'),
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
