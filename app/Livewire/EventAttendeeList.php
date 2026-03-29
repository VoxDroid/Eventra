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
use Livewire\Component;
use Livewire\WithPagination;

class EventAttendeeList extends Component
{
    use WithPagination;

    public Event $event;

    public $search = '';

    public $status = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function markAsAttended($id): void
    {
        $attendee = Attendee::where('event_id', $this->event->id)->findOrFail($id);
        $attendee->update(['status' => 'attended']);

        $this->dispatch('attendee-updated');
    }

    public function markAsCancelled($id): void
    {
        $attendee = Attendee::where('event_id', $this->event->id)->findOrFail($id);
        $attendee->update(['status' => 'cancelled']);

        $this->dispatch('attendee-updated');
    }

    public function render()
    {
        $query = Attendee::where('event_id', $this->event->id)
            ->with('user')
            ->join('users', 'attendees.user_id', '=', 'users.id')
            ->select('attendees.*');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('users.name', 'like', '%'.$this->search.'%')
                    ->orWhere('users.email', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->status) {
            $query->where('attendees.status', $this->status);
        }

        return view('livewire.event-attendee-list', [
            'attendees' => $query->latest('attendees.created_at')->paginate(20),
        ]);
    }
}
