<?php

namespace App\Filament\Resources\Townships\Pages;

use App\Filament\Resources\Townships\TownshipResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTownship extends ViewRecord
{
    protected static string $resource = TownshipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
