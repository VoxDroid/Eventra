<?php

namespace App\Filament\Resources\Comments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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
                    ->schema([
                        Textarea::make('content')
                            ->required()
                            ->columnSpanFull()
                            ->rows(5),
                    ]),

                Section::make('Relationships')
                    ->schema([
                        Grid::make(3)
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
