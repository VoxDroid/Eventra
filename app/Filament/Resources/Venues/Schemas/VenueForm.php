<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Resources\Venues\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class VenueForm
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
                            ->description('Basic details about the venue location.')
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                                TextInput::make('slug')
                                    ->required()
                                    ->unique(ignoreRecord: true),
                                TextInput::make('address')
                                    ->required()
                                    ->columnSpanFull(),
                                Textarea::make('description')
                                    ->default(null)
                                    ->columnSpanFull()
                                    ->rows(3),
                            ])
                            ->columnSpan([
                                'default' => 1,
                                'xl' => 2,
                            ]),

                        Grid::make(1)
                            ->schema([
                                Section::make('Logistics')
                                    ->schema([
                                        TextInput::make('capacity')
                                            ->required()
                                            ->numeric()
                                            ->default(0)
                                            ->prefix('Spots')
                                            ->helperText('0 for unlimited.'),
                                        Select::make('status')
                                            ->options([
                                                'active' => 'Active',
                                                'inactive' => 'Inactive',
                                                'maintenance' => 'Maintenance',
                                            ])
                                            ->default('active')
                                            ->required()
                                            ->native(false),
                                    ]),

                                Section::make('Contact Information')
                                    ->schema([
                                        TextInput::make('contact_email')
                                            ->email()
                                            ->prefixIcon('heroicon-m-envelope'),
                                        TextInput::make('contact_phone')
                                            ->tel()
                                            ->prefixIcon('heroicon-m-phone'),
                                    ]),
                            ])
                            ->columnSpan(1),
                    ]),
            ]);
    }
}
