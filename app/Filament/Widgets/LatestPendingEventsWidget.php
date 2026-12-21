<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Widgets;

use App\Models\Event;
use App\Notifications\EventStatusChangedNotification;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestPendingEventsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Latest Pending Events';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Event::query()->pending()->latest(),
            )
            ->columns([
                TextColumn::make('title')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('organizer.name')
                    ->label('Organizer'),
                TextColumn::make('category.name')
                    ->badge()
                    ->color('primary'),
                TextColumn::make('venue.name'),
                TextColumn::make('start_date')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime()
                    ->since()
                    ->color('gray'),
            ])
            ->actions([
                Action::make('approve')
                    ->icon('heroicon-m-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Event $record) {
                        $record->update(['status' => 'approved']);
                        $record->organizer?->notify(new EventStatusChangedNotification($record, 'approved'));
                    }),
                Action::make('deny')
                    ->icon('heroicon-m-x-circle')
                    ->color('danger')
                    ->form([
                        Textarea::make('reason')
                            ->required()
                            ->placeholder('Please provide a reason for denial...'),
                    ])
                    ->action(function (Event $record, array $data) {
                        $record->update(['status' => 'denied']);
                        $record->organizer?->notify(new EventStatusChangedNotification($record, 'denied', $data['reason']));
                    }),
                Action::make('view')
                    ->url(fn (Event $record): string => route('filament.admin.resources.events.edit', ['record' => $record]))
                    ->icon('heroicon-m-eye'),
            ])
            ->paginated(false)
            ->query(Event::query()->pending()->latest()->limit(10));
    }
}
