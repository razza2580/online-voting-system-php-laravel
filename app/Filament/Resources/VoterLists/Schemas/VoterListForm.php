<?php

namespace App\Filament\Resources\VoterLists\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

use App\Models\Faculty;
use App\Models\Course;
use App\Models\Semester;

class VoterListForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->schema([
                        Section::make('Personal Information')
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->live(true)
                                    ->afterStateUpdated(function (Set $set, Get $get, ?string $state) {
                                        $firstNamePart = '';
                                        if ($state) { // Check if name is set
                                            $firstNamePart = strtolower(explode(' ', $state)[0]);
                                        }

                                        $studentIdPart = $get('student_id'); // Get student_id, could be null
                            
                                        // Build the email parts conditionally
                                        $emailPrefix = '';
                                        if ($firstNamePart && $studentIdPart) {
                                            $emailPrefix = $firstNamePart . '.' . $studentIdPart;
                                        } elseif ($firstNamePart) {
                                            $emailPrefix = $firstNamePart; // Only name part if student_id is missing
                                        } elseif ($studentIdPart) {
                                            $emailPrefix = $studentIdPart; // Only student_id part if name is missing
                                        }

                                        if ($emailPrefix) {
                                            $set('email', $emailPrefix . '@ncit.edu.np');
                                        } else {
                                            $set('email', '');
                                        }
                                    }),

                                TextInput::make('student_id')
                                    ->integer()
                                    ->length(6)
                                    ->required()
                                    ->live(true)
                                    ->afterStateUpdated(function (Set $set, Get $get, ?string $state) {
                                        $studentIdPart = '';
                                        if ($state) { // Check if student_id is set
                                            $studentIdPart = $state;
                                        }

                                        $firstNamePart = '';
                                        $name = $get('name');
                                        if ($name) { // Check if name is set
                                            $firstNamePart = strtolower(explode(' ', $name)[0]);
                                        }

                                        $emailPrefix = '';
                                        if ($firstNamePart && $studentIdPart) {
                                            $emailPrefix = $firstNamePart . '.' . $studentIdPart;
                                        } elseif ($firstNamePart) {
                                            $emailPrefix = $firstNamePart; // Only name part if student_id is missing
                                        } elseif ($studentIdPart) {
                                            $emailPrefix = $studentIdPart; // Only student_id part if name is missing
                                        }

                                        if ($emailPrefix) {
                                            $set('email', $emailPrefix . '@ncit.edu.np');
                                        } else {
                                            // If neither name nor student_id is set, set to an empty string
                                            $set('email', '');
                                        }
                                    }),
                                TextInput::make('email')
                                    ->email()
                                    ->endsWith('@ncit.edu.np')
                                    ->required()
                                    ->live(),
                            ])->columnSpan(2),
                        Section::make('Academic Information')
                            ->schema([
                                Select::make('faculty_id') // Correct: Use the foreign key column name
                                    ->label('Faculty') // User-friendly label
                                    ->relationship('faculty', 'name') // Define the relationship for options
                                    ->placeholder('Select a Faculty')
                                    ->searchable()
                                    ->preload() // Preload options for better performance on initial load
                                    ->required()
                                    ->live() // Make this field reactive to trigger updates on other fields
                                    // Reset course and semester when faculty changes
                                    ->afterStateUpdated(function (Set $set) {
                                        $set('course_id', null);
                                        $set('semester_id', null);
                                    }),

                                Select::make('course_id') // Correct: Use the foreign key column name
                                    ->label('Course') // User-friendly label
                                    ->relationship('course', 'name', function (\Illuminate\Database\Eloquent\Builder $query, Get $get) {
                                        $selectedFacultyId = $get('faculty_id'); // Get the selected faculty_id
                            
                                        // Filter courses based on the selected faculty
                                        // If no faculty is selected, return an empty query to prevent showing all courses
                                        if (empty($selectedFacultyId)) {
                                            return $query->whereRaw('1 = 0'); // Ensures no options are loaded
                                        }

                                        return $query->where('faculty_id', $selectedFacultyId);
                                    })
                                    ->placeholder('Select a Course')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live() // Make this field reactive to trigger updates on semester
                                    // Hide if no faculty is selected
                                    ->hidden(fn(Get $get) => empty($get('faculty_id')))
                                    // Reset semester when course changes
                                    ->afterStateUpdated(fn(Set $set) => $set('semester_id', null)),

                                Select::make('semester_id') // Correct: Use the foreign key column name
                                    ->label('Semester') // User-friendly label
                                    ->relationship('semester', 'name') // Define the relationship for options
                                    ->placeholder('Select a Semester')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    // Hide if no course is selected
                                    ->hidden(fn(Get $get) => empty($get('course_id'))),
                                // Removed ->multiple() assuming a user belongs to one semester as per migrations
                            ]),
                    ])->columnSpan(2),
            ]);
    }
}
