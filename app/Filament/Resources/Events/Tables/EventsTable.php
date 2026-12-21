<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Resources\Events\Tables;

use App\Notifications\EventStatusChangedNotification;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('banner')
                    ->collection('banner')
                    ->conversion('thumb')
                    ->circular(),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('organizer.name')
                    ->label('Organizer')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('category.name')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                TextColumn::make('venue.name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('start_date')
                    ->dateTime()
                    ->sortable()
                    ->description(fn ($record) => ($record->end_date && $record->start_date) ? $record->end_date->diffInHours($record->start_date).' hours duration' : 'TBA'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'denied' => 'danger',
                        'cancelled' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),
                IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Featured'),
                TextColumn::make('attendees_count')
                    ->counts('attendees')
                    ->label('Attendees')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'denied' => 'Denied',
                        'cancelled' => 'Cancelled',
                    ]),
                SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->preload(),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    Action::make('approve')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function ($record) {
                            $record->update(['status' => 'approved']);
                            $record->organizer?->notify(new EventStatusChangedNotification($record, 'approved'));
                        })
                        ->visible(fn ($record) => $record->status === 'pending'),
                    Action::make('deny')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->form([
                            Textarea::make('reason')
                                ->required()
                                ->placeholder('Reason for denial...'),
                        ])
                        ->action(function ($record, array $data) {
                            $record->update(['status' => 'denied']);
                            $record->organizer?->notify(new EventStatusChangedNotification($record, 'denied', $data['reason']));
                        })
                        ->visible(fn ($record) => $record->status === 'pending'),
                    Action::make('feature')
                        ->icon('heroicon-o-star')
                        ->color('amber')
                        ->action(fn ($record) => $record->update(['is_featured' => true]))
                        ->visible(fn ($record) => !$record->is_featured && $record->status === 'approved'),
                    Action::make('unfeature')
                        ->icon('heroicon-o-x-circle')
                        ->color('gray')
                        ->action(fn ($record) => $record->update(['is_featured' => false]))
                        ->visible(fn ($record) => $record->is_featured),
                    Action::make('cancel')
                        ->icon('heroicon-o-no-symbol')
                        ->color('gray')
                        ->requiresConfirmation()
                        ->action(function ($record) {
                            $record->update(['status' => 'cancelled']);
                            $record->organizer?->notify(new EventStatusChangedNotification($record, 'cancelled'));
                        })
                        ->visible(fn ($record) => \in_array($record->status, ['pending', 'approved'])),
                ]),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
