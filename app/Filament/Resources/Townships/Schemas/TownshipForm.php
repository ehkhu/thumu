<?php

namespace App\Filament\Resources\Townships\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TownshipForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('district_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
