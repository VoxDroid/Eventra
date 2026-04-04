<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarController extends Controller
{
    /**
     * Display the calendar page.
     */
    public function index(): View
    {
        $categories = Category::all();

        return view('calendar.index', compact('categories'));
    }

    /**
     * Get events for FullCalendar in JSON format.
     */
    public function events(Request $request): JsonResponse
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date',
        ]);

        $start = $request->date('start')->startOfDay();
        $end = $request->date('end')->endOfDay();

        $query = Event::with(['category', 'venue', 'organizer'])
            ->where(function ($query) use ($start, $end) {
                $query->where('start_date', '<=', $end)
                    ->where(function ($subQuery) use ($start) {
                        $subQuery->whereNull('end_date')
                            ->orWhere('end_date', '>=', $start);
                    });
            });

        // Public users only see approved events
        // Organizers/Admins see their own pending events too
        if (auth()->check()) {
            $query->where(function ($q) {
                $q->approved()
                    ->orWhere(function ($sq) {
                        $sq->pending()->where('user_id', auth()->id());
                    });
            });
        } else {
            $query->approved();
        }

        $events = $query->get()->map(function (Event $event) {
            $isPending = $event->status === 'pending';
            $endDate = $event->end_date ?? $event->start_date;

            return [
                'id' => $event->id,
                'title' => ($isPending ? '[PENDING] ' : '').$event->title,
                'start' => $event->start_date->toIso8601String(),
                'end' => $endDate->toIso8601String(),
                'url' => route('events.show', $event->slug),
                'color' => $isPending ? '#94a3b8' : ($event->category->color_code ?? '#6366f1'),
                'allDay' => false,
                'extendedProps' => [
                    'category' => $event->category->name ?? 'Uncategorized',
                    'venue' => $event->venue->name ?? 'TBA',
                    'status' => $event->status,
                    'organizer' => $event->organizer->name ?? 'Anonymous',
                ],
            ];
        });

        return response()->json($events);
    }
}
