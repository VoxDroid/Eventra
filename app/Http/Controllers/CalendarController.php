<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    /**
     * Display the calendar view properly.
     */
    public function index()
    {
        return view('calendar', [
            'categories' => Category::all(),
        ]);
    }

    /**
     * Return events in JSON format for FullCalendar.
     */
    public function events(Request $request)
    {
        $start = $request->query('start');
        $end = $request->query('end');

        return Event::approved()
            ->with('category')
            ->when($start, fn ($query) => $query->where('start_date', '>=', $start))
            ->when($end, fn ($query) => $query->where('start_date', '<=', $end))
            ->get()
            ->map(fn ($event) => [
                'id' => $event->id,
                'title' => $event->title,
                'start' => $event->start_date->toIso8601String(),
                'end' => $event->end_date->toIso8601String(),
                'url' => route('events.show', $event->slug),
                'backgroundColor' => $event->category->color_code,
                'borderColor' => $event->category->color_code,
                'allDay' => false,
                'extendedProps' => [
                    'venue' => $event->venue->name,
                    'organizer' => $event->organizer->name,
                    'category' => $event->category->name,
                ],
            ]);
    }
}
