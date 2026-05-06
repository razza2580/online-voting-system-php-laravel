<?php

namespace App\Filament\Resources\Elections\Tables;

use BladeUI\Icons\Components\Icon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

use Carbon\Carbon;

class ElectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('position')
                    ->searchable(),
                TextColumn::make('start_time')
                    ->dateTime('M d, Y h:i A')
                    ->sortable(),
                TextColumn::make('end_time')
                    ->dateTime('M d, Y h:i A')
                    ->sortable(),
                TextColumn::make('status') // Changed to TextColumn
                    ->label('Status') // Label for the column header
                    ->badge() // Display as a badge
                    ->sortable() // Allow sorting by status
                    ->getStateUsing(function ($record): string {
                        // Add null check for $record and its time properties
                        if (!$record || is_null($record->start_time) || is_null($record->end_time)) {
                            return 'Unknown'; // Default label if data is incomplete
                        }

                        // Get the current time in UTC
                        $now = Carbon::now()->utc();

                        $rawStartTime = $record->getRawOriginal('start_time');
                        $rawEndTime = $record->getRawOriginal('end_time');

                        $localTimezone = 'Asia/Kathmandu';
                        $startTime = Carbon::parse($rawStartTime, $localTimezone)->utc();
                        $endTime = Carbon::parse($rawEndTime, $localTimezone)->utc();

                        if ($now->lessThan($startTime)) {
                            return 'Upcoming';
                        } elseif ($now->greaterThanOrEqualTo($startTime) && $now->lessThanOrEqualTo($endTime)) {
                            return 'Active';
                        } else {
                            return 'Completed';
                        }
                    })
                    ->color(function ($record): string {
                        if (!$record || is_null($record->start_time) || is_null($record->end_time)) {
                            return 'secondary'; // Default color if data is incomplete
                        }

                        // Get the current time in UTC
                        $now = Carbon::now()->utc();

                        // Access the raw attribute values to ensure Carbon parses them correctly
                        $rawStartTime = $record->getRawOriginal('start_time');
                        $rawEndTime = $record->getRawOriginal('end_time');

                        // IMPORTANT FIX: Explicitly parse the raw database string by telling Carbon
                        // its original timezone (e.g., 'Asia/Kathmandu' for NPT),
                        // THEN convert it to UTC for accurate comparison.
                        $localTimezone = 'Asia/Kathmandu'; // Assuming your DB stores in NPT (UTC+05:45)
                        $startTime = Carbon::parse($rawStartTime, $localTimezone)->utc();
                        $endTime = Carbon::parse($rawEndTime, $localTimezone)->utc();

                        if ($now->lessThan($startTime)) {
                            return 'info'; // Blue/light color for upcoming
                        } elseif ($now->greaterThanOrEqualTo($startTime) && $now->lessThanOrEqualTo($endTime)) {
                            return 'success'; // Green color for active
                        } else {
                            return 'danger'; // Red color for completed
                        }
                    }),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
