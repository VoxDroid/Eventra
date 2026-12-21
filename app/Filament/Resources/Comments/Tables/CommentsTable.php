<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Resources\Comments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CommentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Author')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('content')
                    ->limit(50)
                    ->searchable()
                    ->color('gray'),
                TextColumn::make('event.title')
                    ->label('Event')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                TextColumn::make('parent_id')
                    ->label('Type')
                    ->state(fn ($record): string => $record->parent_id ? 'Reply' : 'Comment')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Reply' ? 'gray' : 'success'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_hidden')
                    ->boolean()
                    ->label('Hidden')
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_hidden')
                    ->label('Post Visibility')
                    ->placeholder('All Comments')
                    ->trueLabel('Only Hidden')
                    ->falseLabel('Only Visible')
                    ->queries(
                        true: fn (Builder $query) => $query->where('is_hidden', true),
                        false: fn (Builder $query) => $query->where('is_hidden', false),
                        blank: fn (Builder $query) => $query,
                    ),
                SelectFilter::make('user')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('event')
                    ->relationship('event', 'title')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
