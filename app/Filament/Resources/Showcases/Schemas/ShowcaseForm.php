<?php

namespace App\Filament\Resources\Showcases\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ShowcaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Info Submission')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Desain')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('submitted_by')
                            ->label('Nama Pengirim')
                            ->disabled()
                            ->placeholder('—'),

                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ]),

                Section::make('Gambar')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Gambar Desain')
                            ->image()
                            ->disk('public')
                            ->directory('showcases')
                            ->columnSpanFull(),
                    ]),

                Section::make('Status')
                    ->columns(2)
                    ->schema([
                        Toggle::make('is_approved')
                            ->label('Approved')
                            ->helperText('Centang untuk menampilkan di galeri publik'),

                        Toggle::make('is_featured')
                            ->label('Featured')
                            ->helperText('Tampilkan sebagai desain unggulan'),
                    ]),
            ]);
    }
}
