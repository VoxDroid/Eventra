<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Widgets;

use App\Models\Comment;
use App\Models\Event;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $pendingCount = Event::pending()->count();

        return [
            Stat::make('Total Users', User::count())
                ->description('Platform population')
                ->descriptionIcon('heroicon-m-users')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('primary'),

            Stat::make('Total Events', Event::count())
                ->description('All submissions')
                ->descriptionIcon('heroicon-m-calendar-days'),

            Stat::make('Pending Events', $pendingCount)
                ->description($pendingCount > 0 ? 'Action required' : 'All caught up')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color($pendingCount > 0 ? 'warning' : 'success'),

            Stat::make('Approved Events', Event::approved()->count())
                ->description('Live on platform')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),

            Stat::make('Total Comments', Comment::count())
                ->description('Social engagement')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color('info'),
        ];
    }
}
