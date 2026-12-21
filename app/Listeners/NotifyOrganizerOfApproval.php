<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Listeners;

use App\Events\EventApproved;
use App\Mail\EventApprovedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class NotifyOrganizerOfApproval implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(EventApproved $event): void
    {
        if ($organizer = $event->event->organizer) {
            Mail::to($organizer->email)->send(new EventApprovedMail($event->event));
        }
    }
}
