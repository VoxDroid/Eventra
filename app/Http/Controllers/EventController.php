<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Venue;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the approved events.
     */
    public function index(Request $request)
    {
        $query = Event::approved()
            ->with(['category', 'venue', 'organizer'])
            ->latest('start_date');

        // Filters
        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->search.'%')
                ->orWhere('content', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('venue')) {
            $query->where('venue_id', $request->venue);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }

        $events = $query->paginate(12)->withQueryString();

        return view('events.index', [
            'events' => $events,
            'categories' => Category::all(),
            'venues' => Venue::active()->get(),
        ]);
    }

    /**
     * Display the specified event.
     */
    public function show($slug)
    {
        $event = Event::where('slug', $slug)
            ->with(['category', 'venue', 'organizer', 'comments.user', 'comments.replies.user'])
            ->firstOrFail();

        return view('events.show', [
            'event' => $event,
            'reactionCount' => $event->reactions()->count(),
        ]);
    }

    /**
     * Display the management view for the event.
     */
    public function manage($slug)
    {
        $event = Event::where('slug', $slug)
            ->where('user_id', auth()->id()) // Ensure only organizer can manage
            ->firstOrFail();

        return view('events.manage', ['event' => $event]);
    }
}
