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
use Illuminate\Support\Facades\DB;

class UserActivityChart extends ChartWidget
{
    protected ?string $heading = 'User Registrations (Past 12 Months)';

    protected string $color = 'info';

    protected function getData(): array
    {
        $data = User::select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
            DB::raw('count(*) as total'),
        )
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'New Users',
                    'data' => array_column($data, 'total'),
                    'fill' => 'start',
                ],
            ],
            'labels' => array_map(fn ($item) => Carbon::parse((string) $item['month'])->format('M Y'), $data),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
