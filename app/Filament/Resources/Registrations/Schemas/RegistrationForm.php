<?php

namespace App\Filament\Resources\Registrations\Schemas;

use App\Models\District;
use App\Models\Education;
use App\Models\Ethnic;
use App\Models\Position;
use App\Models\Religion;
use App\Models\Township;
use App\Models\Village;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Schemas\Schema;

class RegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                
                TextInput::make('age')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(150),
                
                DatePicker::make('registration_date'),
                
                TextInput::make('father_name')
                    ->maxLength(255),
                
                // Cascading select fields for District → Township → Village
                Select::make('district_id')
                    ->label('District')
                    ->options(District::pluck('name', 'id'))
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(function (Set $set) {
                        $set('township_id', null);
                        $set('village_id', null);
                    })
                    ->afterStateHydrated(function (Set $set, Get $get, $state, $record) {
                        // When editing, populate district_id from the village relationship
                        if ($record && $record->village) {
                            $set('district_id', $record->village->township->district_id);
                        }
                    }),
                
                Select::make('township_id')
                    ->label('Township')
                    ->options(fn (Get $get) => 
                        $get('district_id') 
                            ? Township::where('district_id', $get('district_id'))->pluck('name', 'id')
                            : []
                    )
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('village_id', null))
                    ->disabled(fn (Get $get) => !$get('district_id'))
                    ->afterStateHydrated(function (Set $set, Get $get, $state, $record) {
                        // When editing, populate township_id from the village relationship
                        if ($record && $record->village) {
                            $set('township_id', $record->village->township_id);
                        }
                    }),
                
                Select::make('village_id')
                    ->label('Village')
                    ->relationship('village', 'name')
                    ->options(fn (Get $get) => 
                        $get('township_id')
                            ? Village::where('township_id', $get('township_id'))->pluck('name', 'id')
                            : []
                    )
                    ->searchable()
                    ->required()
                    ->disabled(fn (Get $get) => !$get('township_id')),
                
                // Searchable select fields for demographic attributes
                Select::make('ethnic_id')
                    ->label('Ethnic')
                    ->relationship('ethnic', 'name')
                    ->searchable()
                    ->preload(),
                
                Select::make('religion_id')
                    ->label('Religion')
                    ->relationship('religion', 'name')
                    ->searchable()
                    ->preload(),
                
                Select::make('education_id')
                    ->label('Education')
                    ->relationship('education', 'name')
                    ->searchable()
                    ->preload(),
                
                Select::make('position_id')
                    ->label('Position')
                    ->relationship('position', 'name')
                    ->searchable()
                    ->preload(),
                
                TextInput::make('previous_occupation')
                    ->maxLength(255),
                
                TextInput::make('height_feet')
                    ->numeric()
                    ->minValue(0),
                
                TextInput::make('height_inches')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(11),
                
                TextInput::make('tawai_number')
                    ->maxLength(255),
                
                Textarea::make('birthmark')
                    ->rows(3),
            ]);
    }
}
