<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Widgets;

use App\Models\Event;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Support\Carbon;

class EventTrendChartWidget extends ChartWidget
{
    protected ?string $heading = 'Event Submission Trends';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'half';

    public ?string $filter = '6';

    protected function getData(): array
    {
        $months = (int) ($this->filter ?? '6');

        $totalTrend = Trend::model(Event::class)
            ->between(
                start: now()->subMonths($months),
                end: now(),
            )
            ->perMonth()
            ->count();

        $approvedTrend = Trend::query(Event::approved())
            ->between(
                start: now()->subMonths($months),
                end: now(),
            )
            ->perMonth()
            ->count();

        $deniedTrend = Trend::query(Event::denied())
            ->between(
                start: now()->subMonths($months),
                end: now(),
            )
            ->perMonth()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Total Submissions',
                    'data' => $totalTrend->map(fn (TrendValue $value) => $value->aggregate),
                    'borderColor' => '#C2410C',
                    'backgroundColor' => 'rgba(79, 70, 229, 0.1)',
                ],
                [
                    'label' => 'Approved',
                    'data' => $approvedTrend->map(fn (TrendValue $value) => $value->aggregate),
                    'borderColor' => '#16A34A',
                    'backgroundColor' => 'rgba(22, 163, 74, 0.1)',
                ],
                [
                    'label' => 'Denied',
                    'data' => $deniedTrend->map(fn (TrendValue $value) => $value->aggregate),
                    'borderColor' => '#DC2626',
                    'backgroundColor' => 'rgba(220, 38, 38, 0.1)',
                ],
            ],
            'labels' => $totalTrend->map(fn (TrendValue $value) => Carbon::parse($value->date)->format('M')),
        ];
    }

    protected function getFilters(): ?array
    {
        return [
            '3' => 'Last 3 Months',
            '6' => 'Last 6 Months',
            '12' => 'Last 12 Months',
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
