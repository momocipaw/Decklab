<?php

namespace App\Filament\Resources\Showcases\Pages;

use App\Filament\Resources\Showcases\ShowcaseResource;
use Filament\Resources\Pages\CreateRecord;

class CreateShowcase extends CreateRecord
{
    protected static string $resource = ShowcaseResource::class;

    /**
     * Auto-set user_id (admin) and mark as approved + team.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        $data['is_approved'] = true;

        return $data;
    }
}
