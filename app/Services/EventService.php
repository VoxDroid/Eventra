<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Services;

use App\Helpers\SlugGenerator;
use App\Models\Event;
use App\Models\User;
use App\Notifications\EventApprovedNotification;
use App\Notifications\EventDeniedNotification;
use App\Notifications\EventSubmittedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class EventService
{
    public function __construct(protected SlugGenerator $slugGenerator) {}

    /**
     * Submit a new event for review.
     */
    public function submit(array $data, User $organizer): Event
    {
        return DB::transaction(function () use ($data, $organizer) {
            $data['user_id'] = $organizer->id;
            $data['status'] = 'pending';
            $data['slug'] = $this->generateSlug($data['title']);

            $event = Event::create($data);

            // Notify organizer
            $organizer->notify(new EventSubmittedNotification($event));

            // Notify Admins
            $admins = User::whereHas('roles', fn ($query) => $query->whereIn('name', ['admin', 'super_admin']))->get();
            Notification::send($admins, new EventSubmittedNotification($event));

            return $event;
        });
    }

    /**
     * Approve a pending event.
     */
    public function approve(Event $event, User $admin): void
    {
        $event->update([
            'status' => 'approved',
            'approved_by' => $admin->id,
            'approved_at' => now(),
        ]);

        $event->organizer?->notify(new EventApprovedNotification($event));
    }

    /**
     * Deny a pending event.
     */
    public function deny(Event $event, string $reason): void
    {
        $event->update([
            'status' => 'denied',
            'reason' => $reason,
        ]);

        $event->organizer?->notify(new EventDeniedNotification($event, $reason));
    }

    /**
     * Cancel an event.
     */
    public function cancel(Event $event): void
    {
        $event->update(['status' => 'cancelled']);
    }

    /**
     * Generate a unique slug for an event.
     */
    public function generateSlug(string $title): string
    {
        return $this->slugGenerator->generate($title, Event::class);
    }

    /**
     * Check if an event has reached its maximum capacity.
     */
    public function isFull(Event $event): bool
    {
        if ($event->capacity === null || $event->capacity <= 0) {
            return false; // Unlimited capacity
        }

        return $event->attendees()->count() >= $event->capacity;
    }
}
