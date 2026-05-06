<?php

namespace App\Filament\Resources\VoterLists;

use App\Filament\Resources\VoterLists\Pages\CreateVoterList;
use App\Filament\Resources\VoterLists\Pages\EditVoterList;
use App\Filament\Resources\VoterLists\Pages\ListVoterLists;
use App\Filament\Resources\VoterLists\Schemas\VoterListForm;
use App\Filament\Resources\VoterLists\Tables\VoterListsTable;
use App\Models\VoterList;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VoterListResource extends Resource
{
    protected static ?string $model = VoterList::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocumentList;

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return VoterListForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VoterListsTable::configure($table);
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
            'index' => ListVoterLists::route('/'),
            'create' => CreateVoterList::route('/create'),
            'edit' => EditVoterList::route('/{record}/edit'),
        ];
    }
}
