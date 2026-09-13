<?php

namespace App\Filament\Resources\Griptapes;

use App\Filament\Resources\Griptapes\Pages\CreateGriptape;
use App\Filament\Resources\Griptapes\Pages\EditGriptape;
use App\Filament\Resources\Griptapes\Pages\ListGriptapes;
use App\Filament\Resources\Griptapes\Schemas\GriptapeForm;
use App\Filament\Resources\Griptapes\Tables\GriptapesTable;
use App\Models\Griptape;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GriptapeResource extends Resource
{
    protected static ?string $model = Griptape::class;

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static ?string $navigationLabel = 'Griptapes';

    protected static ?int $navigationSort = 4;

    public static function getNavigationGroup(): ?string
    {
        return 'Produk';
    }

    public static function form(Schema $schema): Schema
    {
        return GriptapeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GriptapesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListGriptapes::route('/'),
            'create' => CreateGriptape::route('/create'),
            'edit'   => EditGriptape::route('/{record}/edit'),
        ];
    }
}
