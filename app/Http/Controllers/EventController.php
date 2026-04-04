<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\EventService;
use Artesaos\SEOTools\Facades\SEOTools;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function __construct() {}

    /**
     * Display a listing of the approved events.
     */
    public function index()
    {
        return view('events.index');
    }

    /**
     * Display the specified event.
     */
    public function show($slug)
    {
        $event = Event::where('slug', $slug)
            ->with(['category', 'venue', 'organizer', 'comments.user', 'comments.replies.user'])
            ->firstOrFail();

        // Check if event is approved, or if the user is the owner/admin
        if ($event->status !== 'approved' && (!auth()->check() || (auth()->id() !== $event->user_id && !auth()->user()->hasAnyRole(['admin', 'super_admin'])))) {
            abort(404);
        }

        // SEO Optimization
        SEOTools::setTitle($event->title.' | Eventra');
        SEOTools::setDescription(Str::limit(strip_tags((string) $event->content), 160));
        SEOTools::opengraph()->setUrl(route('events.show', $event->slug));
        SEOTools::opengraph()->addProperty('type', 'event');
        SEOTools::twitter()->setSite('@eventra_io');

        if ($event->hasMedia('banner')) {
            SEOTools::jsonLd()->addImage($event->getFirstMediaUrl('banner'));
            SEOTools::opengraph()->addImage($event->getFirstMediaUrl('banner'));
        }

        $similarEvents = Event::approved()
            ->where('category_id', $event->category_id)
            ->where('id', '!=', $event->id)
            ->with(['category', 'venue', 'organizer'])
            ->limit(3)
            ->get();

        return view('events.show', [
            'event' => $event,
            'reactionCount' => $event->reactions()->count(),
            'similarEvents' => $similarEvents,
        ]);
    }

    /**
     * Display the management view for the event.
     */
    public function manage($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        if (auth()->id() !== $event->user_id && !auth()->user()->hasAnyRole(['admin', 'super_admin'])) {
            abort(404);
        }

        return view('events.manage', ['event' => $event]);
    }

    /**
     * Update the specified event.
     */
    public function update(Request $request, Event $event, EventService $eventService): RedirectResponse
    {
        if (Auth::id() !== $event->user_id && !Auth::user()->hasAnyRole(['admin', 'super_admin'])) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'venue_id' => ['required', 'exists:venues,id'],
            'content' => ['required', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'capacity' => ['nullable', 'integer', 'min:0'],
        ]);

        $event->update($validated);

        return redirect()->route('events.manage', $event->slug)->with('status', 'event-updated');
    }

    /**
     * Cancel the specified event.
     */
    public function destroy(Event $event, EventService $eventService): RedirectResponse
    {
        if (Auth::id() !== $event->user_id && !Auth::user()->hasAnyRole(['admin', 'super_admin'])) {
            abort(403);
        }

        $eventService->cancel($event);

        return redirect()->route('events.index')->with('status', 'event-cancelled');
    }
}
