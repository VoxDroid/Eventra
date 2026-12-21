<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Listeners;

use App\Events\EventDenied;
use App\Mail\EventDeniedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class NotifyOrganizerOfDenial implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(EventDenied $event): void
    {
        if ($organizer = $event->event->organizer) {
            Mail::to($organizer->email)->send(new EventDeniedMail($event->event, $event->reason));
        }
    }
}
