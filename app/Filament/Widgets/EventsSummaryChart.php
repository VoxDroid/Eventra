<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Widgets;

use App\Models\Category;
use Filament\Widgets\ChartWidget;

class EventsSummaryChart extends ChartWidget
{
    protected ?string $heading = 'Events by Category';

    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $data = Category::withCount('events')->get();

        return [
            'datasets' => [
                [
                    'label' => 'Events',
                    'data' => $data->pluck('events_count')->toArray(),
                    'backgroundColor' => $data->pluck('color_code')->map(fn (?string $c): string => $c ?: '#C2410C')->toArray(),
                ],
            ],
            'labels' => $data->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
