<?php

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
        Mail::to($event->event->organizer->email)->send(new EventApprovedMail($event->event));
    }
}
