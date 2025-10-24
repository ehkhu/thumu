<?php

namespace App\Filament\Resources\People\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PersonInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('age')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('registration_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('father_name')
                    ->placeholder('-'),
                TextEntry::make('village_id')
                    ->numeric(),
                TextEntry::make('ethnic_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('religion_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('education_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('position_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('previous_occupation')
                    ->placeholder('-'),
                TextEntry::make('height_feet')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('height_inches')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('tawai_number')
                    ->placeholder('-'),
                TextEntry::make('birthmark')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
