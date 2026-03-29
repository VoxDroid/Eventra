<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Carbon;

class VenueConflictService
{
    /**
     * Check if a venue is already booked for a specific time range.
     */
    public function hasConflict(int $venueId, string|Carbon $startDate, string|Carbon $endDate, ?int $excludeEventId = null): bool
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = Event::where('venue_id', $venueId)
            ->where(function ($query) use ($start, $end) {
                $query->where(function ($q) use ($start, $end) {
                    $q->where('start_date', '>=', $start)
                        ->where('start_date', '<', $end);
                })
                    ->orWhere(function ($q) use ($start, $end) {
                        $q->where('end_date', '>', $start)
                            ->where('end_date', '<=', $end);
                    })
                    ->orWhere(function ($q) use ($start, $end) {
                        $q->where('start_date', '<=', $start)
                            ->where('end_date', '>=', $end);
                    });
            })
            ->whereIn('status', ['approved', 'pending']); // Only check against non-rejected events

        if ($excludeEventId) {
            $query->where('id', '!=', $excludeEventId);
        }

        return $query->exists();
    }
}
