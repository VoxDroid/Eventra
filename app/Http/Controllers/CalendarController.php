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
use App\Models\Venue;
use App\Services\IcsExportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class CalendarController extends Controller
{
    /**
     * Display the calendar page.
     */
    public function index(): View
    {
        $categories = Category::orderBy('name')->get();
        $venues = Venue::orderBy('name')->get();

        return view('calendar.index', \compact('categories', 'venues'));
    }

    /**
     * Get events for FullCalendar in JSON format.
     */
    public function events(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'start' => ['required', 'date'],
            'end' => ['required', 'date', 'after_or_equal:start'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'venue_id' => ['nullable', 'integer', 'exists:venues,id'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();

        $start = $request->date('start', null, (string) config('app.timezone'))->startOfDay();
        $end = $request->date('end', null, (string) config('app.timezone'))->endOfDay();

        if ($start->diffInDays($end) > 366) {
            $end = $start->copy()->addDays(366)->endOfDay();
        }

        $query = Event::with(['category', 'venue', 'organizer'])
            ->whereNotNull('start_date')
            ->where(function ($query) use ($start, $end) {
                $query->where('start_date', '<=', $end)
                    ->where(function ($subQuery) use ($start) {
                        $subQuery->whereNull('end_date')
                            ->orWhere('end_date', '>=', $start);
                    });
            });

        if (!empty($validated['category_id'])) {
            $query->where('category_id', (int) $validated['category_id']);
        }

        if (!empty($validated['venue_id'])) {
            $query->where('venue_id', (int) $validated['venue_id']);
        }

        // Public users only see approved events
        // Organizers see their own pending events; admins see all pending events
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->hasAnyRole(['admin', 'super_admin'])) {
                $query->whereIn('status', ['approved', 'pending']);
            } else {
                $query->where(function ($q) use ($user) {
                    $q->approved()
                        ->orWhere(function ($sq) use ($user) {
                            $sq->pending()->where('user_id', $user->id);
                        });
                });
            }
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
                'color' => $isPending ? '#94a3b8' : ($event->category->color_code ?? '#C2410C'),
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

    /**
     * Download an RFC 5545 .ics calendar feed of approved upcoming events.
     */
    public function feed(IcsExportService $icsService): Response
    {
        $events = Event::approved()
            ->with('venue')
            ->whereNotNull('start_date')
            ->where('start_date', '>=', now()->subDays(7))
            ->orderBy('start_date')
            ->limit(250)
            ->get();

        $payload = $icsService->buildCalendar($events, 'Eventra Public Calendar');

        return response($payload, 200, [
            'Content-Type' => 'text/calendar; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="eventra-calendar.ics"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
