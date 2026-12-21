<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Pages;

use App\Filament\Widgets\EventsSummaryChart;
use App\Filament\Widgets\UserActivityChart;
use App\Filament\Widgets\VenueUsageChart;
use App\Models\Event;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Pages\Page;

class Reports extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-presentation-chart-line';

    protected static string|\UnitEnum|null $navigationGroup = 'System';

    protected string $view = 'filament.pages.reports';

    public static function canAccess(): bool
    {
        return auth()->user()?->can('ExportReports') ?? false;
    }

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('ExportReports'), 403);
    }

    protected function getHeaderWidgets(): array
    {
        return [
            EventsSummaryChart::class,
            UserActivityChart::class,
            VenueUsageChart::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_events')
                ->label('Export Events (CSV)')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('info')
                ->action(fn () => $this->exportEvents()),

            Action::make('export_users')
                ->label('Export Users (CSV)')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->action(fn () => $this->exportUsers()),
        ];
    }

    public function exportEvents()
    {
        abort_unless(auth()->user()?->can('ExportReports'), 403);

        $headers = [
            'Content-type' => 'text/csv',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'attachment; filename=events_report_'.now()->format('Ymd').'.csv',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $events = Event::with(['organizer', 'category', 'venue'])->get();

        $callback = function () use ($events) {
            $file = \fopen('php://output', 'w');
            \fputcsv($file, ['ID', 'Title', 'Organizer', 'Category', 'Venue', 'Status', 'Start', 'End', 'Created At']);

            foreach ($events as $event) {
                \fputcsv($file, [
                    $event->id,
                    $this->sanitizeCsvCell((string) $event->title),
                    $this->sanitizeCsvCell((string) ($event->organizer->name ?? 'N/A')),
                    $this->sanitizeCsvCell((string) ($event->category->name ?? 'N/A')),
                    $this->sanitizeCsvCell((string) ($event->venue->name ?? 'N/A')),
                    $this->sanitizeCsvCell((string) $event->status),
                    $event->start_date,
                    $event->end_date,
                    $event->created_at,
                ]);
            }
            \fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportUsers()
    {
        abort_unless(auth()->user()?->can('ExportReports'), 403);

        $headers = [
            'Content-type' => 'text/csv',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'attachment; filename=users_report_'.now()->format('Ymd').'.csv',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $users = User::all();

        $callback = function () use ($users) {
            $file = \fopen('php://output', 'w');
            \fputcsv($file, ['ID', 'Name', 'Email', 'Role', 'Status', 'Created At']);

            foreach ($users as $user) {
                \fputcsv($file, [
                    $user->id,
                    $this->sanitizeCsvCell((string) $user->name),
                    $this->sanitizeCsvCell((string) $user->email),
                    $this->sanitizeCsvCell((string) $user->getRoleNames()->implode(', ')),
                    $this->sanitizeCsvCell((string) $user->status),
                    $user->created_at,
                ]);
            }
            \fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    protected function sanitizeCsvCell(string $value): string
    {
        if ($value !== '' && \in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
