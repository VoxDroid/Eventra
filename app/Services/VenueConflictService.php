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
            ->where('start_date', '<', $end)
            ->where(function ($q) use ($start): void {
                $q->where('end_date', '>', $start)
                    ->orWhereNull('end_date');
            })
            ->whereIn('status', ['approved', 'pending']);

        if ($excludeEventId) {
            $query->where('id', '!=', $excludeEventId);
        }

        return $query->exists();
    }
}
