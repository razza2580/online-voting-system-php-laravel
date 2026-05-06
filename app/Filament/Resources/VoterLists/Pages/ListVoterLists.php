<?php

namespace App\Filament\Resources\VoterLists\Pages;

use App\Filament\Resources\VoterLists\VoterListResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVoterLists extends ListRecords
{
    protected static string $resource = VoterListResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
