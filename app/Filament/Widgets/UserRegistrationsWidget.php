<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class UserRegistrationsWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'half';

    protected static ?string $heading = 'Recent User Registrations';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                User::query()->latest()->limit(10),
            )
            ->columns([
                ImageColumn::make('avatar')
                    ->label('')
                    ->circular()
                    ->defaultImageUrl(fn ($record) => $record->getAvatarUrl()),
                TextColumn::make('name')
                    ->weight('bold'),
                TextColumn::make('email')
                    ->icon('heroicon-m-envelope')
                    ->color('gray'),
                TextColumn::make('roles.name')
                    ->badge()
                    ->color('success'),
                TextColumn::make('created_at')
                    ->label('Registered')
                    ->dateTime()
                    ->since()
                    ->color('gray'),
            ])
            ->paginated(false);
    }
}
