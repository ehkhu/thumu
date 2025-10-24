<?php

namespace App\Filament\Resources\Ethnics\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EthnicForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
            ]);
    }
}
