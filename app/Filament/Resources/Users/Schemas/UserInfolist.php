<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profile Information')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                ImageEntry::make('avatar')
                                    ->circular()
                                    ->disk('public')
                                    ->columnSpan(1),
                                Grid::make(1)
                                    ->schema([
                                        TextEntry::make('name')
                                            ->weight('bold')
                                            ->size('lg'),
                                        TextEntry::make('username')
                                            ->prefix('@')
                                            ->color('gray'),
                                    ])
                                    ->columnSpan(2),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextEntry::make('email')
                                    ->icon('heroicon-m-envelope')
                                    ->copyable(),
                                TextEntry::make('phone_number')
                                    ->icon('heroicon-m-phone')
                                    ->placeholder('Not provided'),
                                TextEntry::make('status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'active' => 'success',
                                        'restricted' => 'warning',
                                        'banned' => 'danger',
                                        default => 'gray',
                                    }),
                                TextEntry::make('roles.name')
                                    ->badge()
                                    ->color('primary'),
                            ]),

                        TextEntry::make('bio')
                            ->markdown()
                            ->placeholder('No bio provided')
                            ->columnSpanFull(),
                    ]),

                Section::make('System Details')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('email_verified_at')
                                    ->label('Verified At')
                                    ->dateTime()
                                    ->placeholder('Unverified'),
                                TextEntry::make('created_at')
                                    ->label('Joined At')
                                    ->dateTime(),
                                TextEntry::make('updated_at')
                                    ->label('Last Updated')
                                    ->dateTime(),
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }
}
