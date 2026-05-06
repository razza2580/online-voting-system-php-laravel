<?php

namespace App\Filament\Resources\VoterLists\Pages;

use App\Filament\Resources\VoterLists\VoterListResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVoterList extends CreateRecord
{
    protected static string $resource = VoterListResource::class;
}
