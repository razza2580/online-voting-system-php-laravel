<?php

namespace App\Filament\Resources\Elections\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

use App\Models\Faculty;
use App\Models\Course;
use App\Models\Semester;

class ElectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3) // This creates a 2-column grid for the main layout
                    ->schema([
                        // Left Column: Election Details Section
                        Section::make('Election Details')
                            ->description('Basic information about the election.')
                            ->schema([
                                Grid::make(2) // This creates a 2-column grid inside the section
                                    ->schema([
                                        TextInput::make('title')
                                            ->required()
                                            ->maxLength(255)
                                            ->autofocus(), // Added max length
                                        TextInput::make('position')
                                            ->maxLength(255), // Added max length
                                        Textarea::make('description')
                                            ->columnSpanFull() // This field spans both columns *within its section*
                                            ->autosize()
                                            ->required()
                                            ->columnSpan(2),
                                        DateTimePicker::make('start_time')
                                            ->required()
                                            ->seconds(false) // If you don't need seconds input
                                            ->after('')
                                            ->displayFormat('M d, Y h:i A'), // Standard display format
                                        DateTimePicker::make('end_time')
                                            ->required()
                                            ->seconds(false)
                                            ->after('start_time')
                                            ->displayFormat('M d, Y h:i A'),
                                    ])
                            ])
                            ->columnSpan(2), // This section takes 1 column in the parent grid


                        Section::make('Eligibility Permissions')
                            ->description('Define which faculties, courses, and semesters are eligible to vote.')
                            ->schema([
                                Select::make('faculties') // Use the relationship name 'faculties'
                                    ->relationship('faculties', 'name') // Filament handles belongsToMany automatically
                                    ->multiple()
                                    ->label('Eligible Faculties')
                                    ->placeholder('Select eligible faculties')
                                    ->searchable()
                                    ->options(Faculty::all()->pluck('name', 'id'))
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(fn(Set $set) => $set('courses', null)),

                                Select::make('courses') // Use the relationship name 'courses'
                                    ->relationship('courses', 'name', function (\Illuminate\Database\Eloquent\Builder $query, Get $get) {
                                        $selectedFacultyIds = $get('faculties'); // Get selected faculty IDs from the 'faculties' field
                            
                                        if (empty($selectedFacultyIds)) {
                                            return $query->whereRaw('1 = 0'); // Return an empty query if no faculties selected
                                        }

                                        // Filter courses based on selected faculty IDs
                                        return $query->whereIn('faculty_id', $selectedFacultyIds);
                                    })
                                    ->options(function (Get $get) {
                                        // Get selected faculty IDs from the 'faculties' field
                                        $selectedFacultyIds = $get('faculties');

                                        // Filter courses based on selected faculty IDs
                                        return Course::whereIn('faculty_id', $selectedFacultyIds)->pluck('name', 'id');
                                    })
                                    ->multiple()
                                    ->label('Eligible Courses')
                                    ->hidden(function (Get $get) {
                                        // Hide if no faculties are selected
                                        return empty($get('faculties'));
                                    })
                                    ->live() // Make this field reactive to changes in faculties
                                    ->placeholder('Select eligible courses')
                                    ->searchable()
                                    ->required(),

                                Select::make('semesters') // Use the relationship name 'semesters'
                                    ->relationship('semesters', 'name') // Filament handles belongsToMany automatically
                                    ->multiple()
                                    ->label('Eligible Semesters')
                                    ->options(Semester::all()->pluck('name', 'id'))
                                    ->placeholder('Select eligible semesters')
                                    ->searchable()
                                    ->required(),
                            ])
                            ->columnSpan(1),

                    ])->columnSpanFull(),
            ]);
    }
}
