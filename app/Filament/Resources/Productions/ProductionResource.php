<?php

namespace App\Filament\Resources\Productions;

use App\Filament\Resources\Productions\Pages\ListProductions;
use App\Filament\Resources\Productions\Pages\ViewBlueprint;
use App\Filament\Resources\Productions\Tables\ProductionsTable;
use App\Models\Order;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductionResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrench;

    protected static ?string $navigationLabel = 'Productions';

    protected static ?string $pluralModelLabel = 'Productions';

    protected static ?string $modelLabel = 'Production';

    protected static ?string $slug = 'productions';

    protected static ?int $navigationSort = 3;

    public static function table(Table $table): Table
    {
        return ProductionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProductions::route('/'),
            'blueprint' => ViewBlueprint::route('/{record}/blueprint'),
        ];
    }
}
