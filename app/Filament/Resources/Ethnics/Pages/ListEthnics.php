<?php

namespace App\Filament\Resources\Ethnics\Pages;

use App\Filament\Resources\Ethnics\EthnicResource;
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
