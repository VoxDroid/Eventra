<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Livewire;

use App\Models\Event;
use App\Models\Reaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class EventReactions extends Component
{
    private const ALLOWED_REACTIONS = ['like', 'love', 'heart', 'fire', 'celebrate', 'clap'];

    public Event $event;

    public $reactions = [];

    public $userReactions = [];

    protected $listeners = ['comment-posted' => '$refresh'];

    public function mount(): void
    {
        $this->updateReactions();
    }

    public function toggleReaction($type)
    {
        if (!Auth::check()) {
            return $this->redirect('/login');
        }

        abort_unless(Auth::user()->isActive(), 403);

        if (!\is_string($type) || !\in_array($type, self::ALLOWED_REACTIONS, true)) {
            return;
        }

        if (RateLimiter::tooManyAttempts('reactions:'.Auth::id(), 30)) {
            return; // Silent fail for reactions to avoid UI spam
        }

        RateLimiter::hit('reactions:'.Auth::id());

        $existing = Reaction::where('target_type', Event::class)
            ->where('target_id', $this->event->id)
            ->where('user_id', Auth::id())
            ->where('type', $type)
            ->first();

        if ($existing instanceof Reaction) {
            $existing->delete();
        } else {
            // Remove other reactions by this user for this event?
            // Usually common to allow only one reaction type per user per target.
            $this->event->reactions()
                ->where('user_id', Auth::id())
                ->delete();

            $this->event->reactions()->create([
                'user_id' => Auth::id(),
                'type' => $type,
            ]);
        }

        $this->updateReactions();
    }

    public function updateReactions(): void
    {
        $this->reactions = $this->event->reactions()
            ->select('type', \DB::raw('count(*) as count'))
            ->groupBy('type')
            ->get()
            ->pluck('count', 'type')
            ->toArray();

        if (Auth::check()) {
            $this->userReactions = $this->event->reactions()
                ->where('user_id', Auth::id())
                ->pluck('type')
                ->toArray();
        }
    }

    public function render()
    {
        return view('livewire.event-reactions');
    }
}
