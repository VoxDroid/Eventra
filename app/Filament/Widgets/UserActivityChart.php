<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Widgets;

use App\Models\User;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class UserActivityChart extends ChartWidget
{
    protected ?string $heading = 'User Registrations (Past 12 Months)';

    protected string $color = 'info';

    protected function getData(): array
    {
        $grouped = User::query()
            ->where('created_at', '>=', now()->subMonths(12))
            ->orderBy('created_at')
            ->pluck('created_at')
            ->groupBy(fn ($date) => Carbon::parse($date)->format('Y-m'))
            ->map(fn ($items) => $items->count());

        return [
            'datasets' => [
                [
                    'label' => 'New Users',
                    'data' => $grouped->values()->all(),
                    'fill' => 'start',
                ],
            ],
            'labels' => $grouped->keys()
                ->map(fn (string $month) => Carbon::parse($month.'-01')->format('M Y'))
                ->values()
                ->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
