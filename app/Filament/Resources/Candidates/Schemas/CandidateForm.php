<?php

namespace App\Filament\Resources\Candidates\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

use App\Models\User;
use App\Models\Election;

class CandidateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->avatar()
                    ->required()
                    ->label('Profile Picture')
                    ->columnSpanFull(),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->options(User::all()->pluck('name', 'id'))
                    ->searchable()
                    ->placeholder('Select a user')
                    ->native(false)
                    ->label('Candidate Name')
                    ->required(),
                Select::make('election_id')
                    ->relationship('election', 'title')
                    ->options(Election::all()->pluck('title', 'id'))
                    ->searchable()
                    ->placeholder('Select an election')
                    ->native(false)
                    ->label('Election')
                    ->required(),
                Textarea::make('manifesto')
                    ->columnSpanFull()
                    ->autosize(),
            ]);
    }
}
