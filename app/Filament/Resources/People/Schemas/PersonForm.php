<?php

namespace App\Filament\Resources\People\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PersonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('age')
                    ->numeric(),
                DatePicker::make('registration_date'),
                TextInput::make('father_name'),
                TextInput::make('village_id')
                    ->required()
                    ->numeric(),
                TextInput::make('ethnic_id')
                    ->numeric(),
                TextInput::make('religion_id')
                    ->numeric(),
                TextInput::make('education_id')
                    ->numeric(),
                TextInput::make('position_id')
                    ->numeric(),
                TextInput::make('previous_occupation'),
                TextInput::make('height_feet')
                    ->numeric(),
                TextInput::make('height_inches')
                    ->numeric(),
                TextInput::make('tawai_number'),
                TextInput::make('birthmark'),
            ]);
    }
}
