<?php

namespace App\Filament\Resources\Griptapes\Pages;

use App\Filament\Resources\Griptapes\GriptapeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGriptape extends EditRecord
{
    protected static string $resource = GriptapeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
