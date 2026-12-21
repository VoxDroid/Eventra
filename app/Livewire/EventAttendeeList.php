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
use Illuminate\Support\Facades\Auth;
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

    protected function authorizeManager(): void
    {
        $user = Auth::user();
        abort_unless(
            $user !== null
            && $user->isActive()
            && ($user->id === $this->event->user_id || $user->hasAnyRole(['admin', 'super_admin'])),
            403,
        );
    }

    public function mount(): void
    {
        $this->authorizeManager();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function markAsAttended($id): void
    {
        $this->authorizeManager();

        $attendee = Attendee::where('event_id', $this->event->id)->findOrFail($id);
        $attendee->update(['status' => 'attended']);

        $this->dispatch('attendee-updated');
    }

    public function markAsNoShow($id): void
    {
        $this->authorizeManager();

        $attendee = Attendee::where('event_id', $this->event->id)->findOrFail($id);
        $attendee->update(['status' => 'no_show']);

        $this->dispatch('attendee-updated');
    }

    public function render()
    {
        $this->authorizeManager();

        $query = Attendee::where('event_id', $this->event->id)
            ->with('user')
            ->join('users', 'attendees.user_id', '=', 'users.id')
            ->select('attendees.*');

        if ($this->search) {
            $escaped = \str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $this->search);
            $pattern = '%'.$escaped.'%';
            $query->where(function ($q) use ($pattern) {
                $q->whereRaw("users.name LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("users.email LIKE ? ESCAPE '!'", [$pattern]);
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
