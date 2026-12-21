<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Observers;

use App\Models\Event;
use App\Services\VenueConflictService;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EventObserver
{
    public function __construct(protected VenueConflictService $conflictService) {}

    /**
     * Handle the Event "creating" event.
     */
    public function creating(Event $event): void
    {
        if (empty($event->slug)) {
            $event->slug = Str::slug($event->title).'-'.Str::random(5);
        }

        $this->checkVenueConflict($event);
    }

    /**
     * Handle the Event "updating" event.
     */
    public function updating(Event $event): void
    {
        if ($event->isDirty('title') && !$event->isDirty('slug')) {
            $event->slug = Str::slug($event->title).'-'.Str::random(5);
        }

        if ($event->isDirty(['venue_id', 'start_date', 'end_date'])) {
            $this->checkVenueConflict($event);
        }
    }

    /**
     * Check for venue conflicts.
     */
    protected function checkVenueConflict(Event $event): void
    {
        if ($this->conflictService->hasConflict(
            $event->venue_id,
            $event->start_date,
            $event->end_date ?? $event->start_date->copy()->addHours(2),
            $event->id,
        )) {
            throw ValidationException::withMessages([
                'venue_id' => 'The selected venue is already booked for the specified time range.',
            ]);
        }
    }
}
