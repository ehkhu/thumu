<?php

namespace App\Filament\Resources\EthnicResource\Pages;

use App\Filament\Resources\EthnicResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEthnic extends EditRecord
{
    protected static string $resource = EthnicResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
