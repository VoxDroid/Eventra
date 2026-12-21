<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Livewire;

use App\Models\Attendee;
use App\Models\Event;
use App\Notifications\EventRegisteredNotification;
use App\Services\EventService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class EventRegistration extends Component
{
    public Event $event;

    public $isRegistered = false;

    public $status = '';

    public function mount(): void
    {
        $this->updateStatus();
    }

    public function register()
    {
        if (!Auth::check()) {
            return $this->redirect('/login');
        }

        abort_unless(Auth::user()->isActive(), 403);

        if ($this->event->status !== 'approved') {
            abort(403, 'This event is not available for registration.');
        }

        if ($this->event->user_id === Auth::id()) {
            abort(403, 'Organizers cannot register for their own events.');
        }

        $eventService = app(EventService::class);
        if ($eventService->isFull($this->event)) {
            $this->addError('registration', 'This event is already full.');

            return;
        }

        $attendee = Attendee::firstOrCreate([
            'event_id' => $this->event->id,
            'user_id' => Auth::id(),
        ], [
            'status' => 'registered',
        ]);

        if ($attendee->wasRecentlyCreated) {
            // Notify User
            Auth::user()->notify(new EventRegisteredNotification($this->event));
        }

        $this->updateStatus();
        session()->flash('registration-status', 'You have successfully registered for this event!');
    }

    public function cancel(): void
    {
        if (!Auth::check()) {
            return;
        }

        Attendee::where('event_id', $this->event->id)
            ->where('user_id', Auth::id())
            ->delete();

        $this->updateStatus();
        session()->flash('registration-status', 'Your registration has been cancelled.');
    }

    public function updateStatus(): void
    {
        if (Auth::check()) {
            $registration = Attendee::where('event_id', $this->event->id)
                ->where('user_id', Auth::id())
                ->first();

            $this->isRegistered = !\is_null($registration);
            $this->status = $registration->status ?? 'pending';
        }
    }

    public function render()
    {
        return view('livewire.event-registration');
    }
}
