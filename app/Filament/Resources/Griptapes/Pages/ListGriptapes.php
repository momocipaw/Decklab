<?php

namespace App\Filament\Resources\Griptapes\Pages;

use App\Filament\Resources\Griptapes\GriptapeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGriptapes extends ListRecords
{
    protected static string $resource = GriptapeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Griptape'),
        ];
    }
}
