<?php

namespace App\Filament\Resources\People\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PeopleTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('age')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('registration_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('father_name')
                    ->searchable(),
                TextColumn::make('village_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('ethnic_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('religion_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('education_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('position_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('previous_occupation')
                    ->searchable(),
                TextColumn::make('height_feet')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('height_inches')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('tawai_number')
                    ->searchable(),
                TextColumn::make('birthmark')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
