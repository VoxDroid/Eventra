<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityLogResource\Pages;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Spatie\Activitylog\Models\Activity;
use UnitEnum;

class ActivityLogResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-finger-print';

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $slug = 'activity-logs';

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('log_name')
                    ->badge()
                    ->color('gray')
                    ->sortable(),
                TextColumn::make('description')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('causer.name')
                    ->label('Causer')
                    ->searchable()
                    ->sortable()
                    ->default('System'),
                TextColumn::make('subject_type')
                    ->label('Subject')
                    ->formatStateUsing(fn (Activity $record) => class_basename($record->subject_type).' #'.$record->subject_id)
                    ->description(fn (Activity $record) => $record->subject_type)
                    ->color('gray')
                    ->size('xs'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->since()
                    ->description(fn (Activity $record) => $record->created_at->toDateTimeString()),
            ])
            ->filters([
                SelectFilter::make('log_name')
                    ->options(fn () => Activity::groupBy('log_name')->pluck('log_name', 'log_name')->toArray()),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        DatePicker::make('from'),
                        DatePicker::make('until'),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['from'], fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
                        ->when($data['until'], fn ($q, $date) => $q->whereDate('created_at', '<=', $date))),
            ])
            ->actions([
                ViewAction::make(),
            ])
            ->bulkActions([])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General Information')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('log_name'),
                        TextEntry::make('description'),
                        TextEntry::make('causer.name')->label('User'),
                        TextEntry::make('created_at')->dateTime(),
                        TextEntry::make('subject_type'),
                        TextEntry::make('subject_id'),
                    ]),
                Section::make('Changes / Properties')
                    ->schema([
                        TextEntry::make('properties')
                            ->label('')
                            ->formatStateUsing(fn ($state) => \json_encode($state, JSON_PRETTY_PRINT))
                            ->fontFamily('mono')
                            ->size('xs')
                            ->color('gray'),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActivityLogs::route('/'),
            'view' => Pages\ViewActivityLog::route('/{record}'),
        ];
    }
}
