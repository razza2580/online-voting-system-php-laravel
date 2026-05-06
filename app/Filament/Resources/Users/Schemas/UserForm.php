<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;

use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

use Illuminate\Support\HtmlString;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3) // Outer grid for 2 main columns
                    ->schema([
                        Section::make('Personal Information')
                            ->columnSpan(1) // This section takes the first column
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->live(debounce: '500ms') // Corrected: Added debounce
                                    ->afterStateUpdated(function (Set $set, Get $get, ?string $state) {
                                        $firstNamePart = '';
                                        if ($state) {
                                            $firstNamePart = strtolower(explode(' ', $state)[0]);
                                        }

                                        $studentIdPart = $get('student_id');

                                        $emailPrefix = '';
                                        if ($firstNamePart && $studentIdPart) {
                                            $emailPrefix = $firstNamePart . '.' . $studentIdPart;
                                        } elseif ($firstNamePart) {
                                            $emailPrefix = $firstNamePart;
                                        } elseif ($studentIdPart) {
                                            $emailPrefix = $studentIdPart;
                                        }

                                        if ($emailPrefix) {
                                            $set('email', $emailPrefix . '@ncit.edu.np');
                                        } else {
                                            $set('email', '');
                                        }
                                    }),

                                TextInput::make('student_id')
                                    ->label('Student ID') // Added label for clarity
                                    ->integer()
                                    // Note: minValue(5) and maxValue(7) mean the numerical value is between 5 and 7.
                                    // If you intend for the student ID to be a string of 5-7 digits,
                                    // you should use ->string()->minLength(5)->maxLength(7) instead.
                                    ->length(6)
                                    ->required()
                                    ->live(debounce: '500ms') // Corrected: Added debounce
                                    ->afterStateUpdated(function (Set $set, Get $get, ?string $state) {
                                        $studentIdPart = '';
                                        if ($state) {
                                            $studentIdPart = $state;
                                        }

                                        $firstNamePart = '';
                                        $name = $get('name');
                                        if ($name) {
                                            $firstNamePart = strtolower(explode(' ', $name)[0]);
                                        }

                                        $emailPrefix = '';
                                        if ($firstNamePart && $studentIdPart) {
                                            $emailPrefix = $firstNamePart . '.' . $studentIdPart;
                                        } elseif ($firstNamePart) {
                                            $emailPrefix = $firstNamePart;
                                        } elseif ($studentIdPart) {
                                            $emailPrefix = $studentIdPart;
                                        }

                                        if ($emailPrefix) {
                                            $set('email', $emailPrefix . '@ncit.edu.np');
                                        } else {
                                            $set('email', '');
                                        }
                                    }),

                                TextInput::make('email')
                                    ->email()
                                    ->endsWith('@ncit.edu.np')
                                    ->required()
                                    ->live(), // No debounce here if it's primarily an output field

                                TextInput::make('password')
                                    ->password()
                                    ->required()
                                    ->revealable()
                                    ->live(), // Consider removing live if not needed for reactivity
                            ])->columnSpan(2),

                        // This Grid will occupy the second column of the outer Grid::make(2)
                        Grid::make(1) // Nested grid to stack User Role and Academic Information
                            ->columnSpan(1) // This inner grid takes the remaining column
                            ->schema([
                                Section::make('User Role')
                                    ->schema([
                                        Text::make(new HtmlString('<strong>Warning:</strong> Modifying these permissions may give users access to sensitive information.'))
                                            ->color('warning'),
                                        Select::make('role')
                                            ->label('Role')
                                            ->options([
                                                'student' => 'Student',
                                                'moderator' => 'Moderator',
                                                'admin' => 'Admin',
                                            ])
                                            ->required()
                                            ->default('student')
                                            ->searchable()
                                            ->preload()
                                            ->live(), // Keep live if other fields depend on it, otherwise remove
                                    ]),

                                Section::make('Academic Information')
                                    ->schema([
                                        Select::make('faculty_id')
                                            ->label('Faculty')
                                            ->relationship('faculty', 'name')
                                            ->placeholder('Select a Faculty')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->live()
                                            ->afterStateUpdated(function (Set $set) {
                                                $set('course_id', null);
                                                $set('semester_id', null);
                                            }),

                                        Select::make('course_id')
                                            ->label('Course')
                                            ->relationship('course', 'name', function (\Illuminate\Database\Eloquent\Builder $query, Get $get) {
                                                $selectedFacultyId = $get('faculty_id');
                                                if (empty($selectedFacultyId)) {
                                                    return $query->whereRaw('1 = 0');
                                                }
                                                return $query->where('faculty_id', $selectedFacultyId);
                                            })
                                            ->placeholder('Select a Course')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->live()
                                            ->hidden(fn(Get $get) => empty($get('faculty_id')))
                                            ->afterStateUpdated(fn(Set $set) => $set('semester_id', null)),

                                        Select::make('semester_id')
                                            ->label('Semester')
                                            ->relationship('semester', 'name')
                                            ->placeholder('Select a Semester')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->hidden(fn(Get $get) => empty($get('course_id'))),
                                    ]),
                            ]),
                    ])->columnSpanFull(),
            ]);
    }
}
