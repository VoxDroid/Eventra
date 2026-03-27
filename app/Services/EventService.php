<?php

namespace App\Services;

use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EventService
{
    /**
     * Handle event creation with optional automatic approval.
     */
    public function createEvent(array $data, User $organizer): Event
    {
        return DB::transaction(function () use ($data, $organizer) {
            $data['user_id'] = $organizer->id;
            
            // Default status to pending, admin can approve later
            $data['status'] = 'pending';
            
            $event = Event::create($data);
            
            // Activity log will automatically log this via the model trait
            
            return $event;
        });
    }

    /**
     * Check if an event has reached its maximum capacity.
     */
    public function isFull(Event $event): bool
    {
        if ($event->capacity === 0) {
            return false; // Unlimited capacity
        }

        return $event->attendees()->count() >= $event->capacity;
    }

    /**
     * Update the status of an event.
     */
    public function updateStatus(Event $event, string $status, ?string $reason = null): void
    {
        $event->update([
            'status' => $status,
            'reason' => $reason,
        ]);
        
        // Trigger notification later via listeners
    }
}
