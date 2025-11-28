<?php

namespace App\Filament\Resources\EthnicResource\Pages;

use App\Filament\Resources\EthnicResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEthnics extends ListRecords
{
    protected static string $resource = EthnicResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
