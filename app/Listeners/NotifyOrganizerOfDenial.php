<?php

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
        Mail::to($event->event->organizer->email)->send(new EventDeniedMail($event->event, $event->reason));
    }
}
