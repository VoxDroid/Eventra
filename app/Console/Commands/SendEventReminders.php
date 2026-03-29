<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Console\Commands;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\User;
use App\Notifications\EventReminderNotification;
use Illuminate\Console\Command;

class SendEventReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-event-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminders to attendees 24 hours before the event starts.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info('Finding upcoming events for reminders...');

        $upcomingEvents = Event::where('status', 'approved')
            ->whereBetween('start_date', [
                now()->addHours(24)->subMinutes(30),
                now()->addHours(24)->addMinutes(30),
            ])->get();

        $count = 0;

        /** @var Event $event */
        foreach ($upcomingEvents as $event) {
            $attendees = $event->attendees()
                ->where('status', 'registered')
                ->whereNull('reminder_sent_at')
                ->get();

            /** @var Attendee $attendee */
            foreach ($attendees as $attendee) {
                /** @var User $user */
                $user = $attendee->user;
                $user->notify(new EventReminderNotification($event));
                $attendee->update(['reminder_sent_at' => now()]);
                $count++;
            }
        }

        $this->info("Sent {$count} reminders.");
    }
}
