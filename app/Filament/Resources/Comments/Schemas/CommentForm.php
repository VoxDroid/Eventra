<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Resources\Comments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CommentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Comment Content')
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('content')
                            ->required()
                            ->columnSpanFull()
                            ->rows(5),
                        Toggle::make('is_hidden')
                            ->label('Hidden from public')
                            ->default(false),
                    ]),

                Section::make('Relationships')
                    ->columnSpanFull()
                    ->schema([
                        Grid::make([
                            'default' => 1,
                            'lg' => 3,
                        ])
                            ->schema([
                                Select::make('user_id')
                                    ->relationship('user', 'name')
                                    ->label('Author')
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                                Select::make('event_id')
                                    ->relationship('event', 'title')
                                    ->label('Event')
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                                Select::make('parent_id')
                                    ->relationship('parent', 'id')
                                    ->label('Parent Comment ID')
                                    ->placeholder('Top-level comment')
                                    ->searchable()
                                    ->hiddenOn('create'),
                            ]),
                    ]),
            ]);
    }
}
