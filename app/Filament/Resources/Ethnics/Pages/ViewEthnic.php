<?php

namespace App\Filament\Resources\Ethnics\Pages;

use App\Filament\Resources\Ethnics\EthnicResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEthnic extends ViewRecord
{
    protected static string $resource = EthnicResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
