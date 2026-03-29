<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Widgets;

use App\Models\Venue;
use Filament\Widgets\ChartWidget;

class VenueUsageChart extends ChartWidget
{
    protected ?string $heading = 'Venue Usage (Total Events)';

    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $venues = Venue::withCount(['events' => function ($q) {
            $q->where('status', 'approved');
        }])
            ->orderBy('events_count', 'desc')
            ->take(10)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Approved Events',
                    'data' => $venues->pluck('events_count')->toArray(),
                    'backgroundColor' => '#3b82f6',
                ],
            ],
            'labels' => $venues->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
