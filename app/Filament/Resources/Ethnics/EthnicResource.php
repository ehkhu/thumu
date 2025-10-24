<?php

namespace App\Filament\Resources\Ethnics;

use App\Filament\Resources\Ethnics\Pages\CreateEthnic;
use App\Filament\Resources\Ethnics\Pages\EditEthnic;
use App\Filament\Resources\Ethnics\Pages\ListEthnics;
use App\Filament\Resources\Ethnics\Pages\ViewEthnic;
use App\Filament\Resources\Ethnics\Schemas\EthnicForm;
use App\Filament\Resources\Ethnics\Schemas\EthnicInfolist;
use App\Filament\Resources\Ethnics\Tables\EthnicsTable;
use App\Models\Ethnic;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EthnicResource extends Resource
{
    protected static ?string $model = Ethnic::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return EthnicForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EthnicInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EthnicsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEthnics::route('/'),
            'create' => CreateEthnic::route('/create'),
            'view' => ViewEthnic::route('/{record}'),
            'edit' => EditEthnic::route('/{record}/edit'),
        ];
    }
}
