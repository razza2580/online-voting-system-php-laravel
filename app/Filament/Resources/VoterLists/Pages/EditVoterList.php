<?php

namespace App\Filament\Resources\VoterLists\Pages;

use App\Filament\Resources\VoterLists\VoterListResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVoterList extends EditRecord
{
    protected static string $resource = VoterListResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
