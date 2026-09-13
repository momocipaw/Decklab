<?php

namespace App\Filament\Resources\Griptapes\Pages;

use App\Filament\Resources\Griptapes\GriptapeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGriptape extends CreateRecord
{
    protected static string $resource = GriptapeResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
