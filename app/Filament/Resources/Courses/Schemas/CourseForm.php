<?php

namespace App\Filament\Resources\Courses\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;

use App\Models\Faculty;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('faculty_id')
                    ->relationship('faculty', 'name')
                    ->required()
                    ->searchable()
                    ->placeholder('Select a faculty')
                    ->native(false)
                    ->label('Faculty')
                    ->options(Faculty::all()->pluck('name', 'id')),
            ]);
    }
}
