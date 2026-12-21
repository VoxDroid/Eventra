<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make([
                    'default' => 1,
                    'xl' => 3,
                ])
                    ->columnSpanFull()
                    ->schema([
                        Section::make('General Information')
                            ->description('Basic details about the event.')
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                                TextInput::make('slug')
                                    ->required()
                                    ->unique(ignoreRecord: true),
                                Select::make('category_id')
                                    ->relationship('category', 'name')
                                    ->required()
                                    ->preload(),
                                Textarea::make('content')
                                    ->required()
                                    ->columnSpanFull()
                                    ->rows(8),
                            ])
                            ->columnSpan([
                                'default' => 1,
                                'xl' => 2,
                            ]),

                        Grid::make(1)
                            ->schema([
                                Section::make('Media')
                                    ->schema([
                                        SpatieMediaLibraryFileUpload::make('banner')
                                            ->collection('banner')
                                            ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])->maxSize(5120)
                                            ->imageEditor()
                                            ->responsiveImages(),
                                    ]),

                                Section::make('Logistics')
                                    ->schema([
                                        Select::make('venue_id')
                                            ->relationship('venue', 'name')
                                            ->required()
                                            ->preload(),
                                        DateTimePicker::make('start_date')
                                            ->required()
                                            ->native(false),
                                        DateTimePicker::make('end_date')
                                            ->required()
                                            ->native(false)
                                            ->after('start_date'),
                                        TextInput::make('capacity')
                                            ->numeric()
                                            ->default(0)
                                            ->prefix('Spots')
                                            ->helperText('0 for unlimited.'),
                                    ]),

                                Section::make('Administration')
                                    ->schema([
                                        Select::make('status')
                                            ->options([
                                                'pending' => 'Pending',
                                                'approved' => 'Approved',
                                                'denied' => 'Denied',
                                                'cancelled' => 'Cancelled',
                                            ])
                                            ->default('pending')
                                            ->required()
                                            ->native(false),
                                        Select::make('user_id')
                                            ->relationship('organizer', 'name')
                                            ->label('Organizer')
                                            ->required()
                                            ->searchable()
                                            ->preload()
                                            ->default(auth()->id()),
                                    ]),
                            ])
                            ->columnSpan(1),
                    ]),
            ]);
    }
}
