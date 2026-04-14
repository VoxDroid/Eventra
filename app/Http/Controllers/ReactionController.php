<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Reaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;

class ReactionController extends Controller
{
    private const ALLOWED_REACTIONS = ['like', 'love', 'heart', 'fire', 'celebrate', 'clap'];

    /**
     * Toggle a reaction on an event.
     */
    public function toggle(Request $request, Event $event): JsonResponse
    {
        if (RateLimiter::tooManyAttempts('reactions:'.Auth::id(), 30)) {
            return response()->json(['message' => 'Too many attempts.'], 429);
        }

        RateLimiter::hit('reactions:'.Auth::id());

        $validated = $request->validate([
            'type' => ['required', 'string', Rule::in(self::ALLOWED_REACTIONS)],
        ]);

        $existing = Reaction::where('target_type', Event::class)
            ->where('target_id', $event->id)
            ->where('user_id', Auth::id())
            ->where('type', $validated['type'])
            ->first();

        if ($existing instanceof Reaction) {
            $existing->delete();
            $status = 'removed';
        } else {
            // Remove other reactions by this user for this event (one reaction type at a time)
            $event->reactions()
                ->where('user_id', Auth::id())
                ->delete();

            $event->reactions()->create([
                'user_id' => Auth::id(),
                'type' => $validated['type'],
            ]);
            $status = 'added';
        }

        return response()->json([
            'status' => $status,
            'count' => $event->reactions()->where('type', $validated['type'])->count(),
        ]);
    }
}
