<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Services;

use App\Models\Event;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class IcsExportService
{
    public function escapeText(string $value): string
    {
        $escaped = \str_replace(['\\', ';', ','], ['\\\\', '\;', '\,'], $value);

        return \str_replace(["\r\n", "\r", "\n"], '\n', $escaped);
    }

    public function formatDateUtc(CarbonInterface $date): string
    {
        return $date->copy()->utc()->format('Ymd\THis\Z');
    }

    public function buildEventBlock(Event $event): string
    {
        $start = $event->start_date;
        $end = $event->end_date ?? $start->copy()->addHours(2);
        $updated = $event->updated_at ?? $start;
        $host = \parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'eventra.local';
        $uid = \sprintf('%s@%s', $event->slug, $host);
        $description = \trim(\strip_tags((string) $event->content));
        $location = $event->venue->name ?? 'TBA';
        $url = route('events.show', $event->slug);

        $lines = [
            'BEGIN:VEVENT',
            'UID:'.$this->escapeText($uid),
            'DTSTAMP:'.$this->formatDateUtc($updated),
            'DTSTART:'.$this->formatDateUtc($start),
            'DTEND:'.$this->formatDateUtc($end),
            'SUMMARY:'.$this->escapeText($event->title),
            'DESCRIPTION:'.$this->escapeText($description),
            'LOCATION:'.$this->escapeText($location),
            'URL:'.\str_replace(["\r", "\n"], '', $url),
            'STATUS:CONFIRMED',
            'END:VEVENT',
        ];

        return \implode("\r\n", $lines);
    }

    /**
     * @param  Collection<int, Event>  $events
     */
    public function buildCalendar(Collection $events, string $calendarName = 'Eventra Events'): string
    {
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//VoxDroid//Eventra//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'X-WR-CALNAME:'.$this->escapeText($calendarName),
        ];

        foreach ($events as $event) {
            $lines[] = $this->buildEventBlock($event);
        }

        $lines[] = 'END:VCALENDAR';

        return \implode("\r\n", $lines)."\r\n";
    }
}
