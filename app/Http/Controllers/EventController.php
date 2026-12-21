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
use App\Models\User;
use App\Models\Venue;
use App\Services\EventService;
use App\Services\IcsExportService;
use App\Services\VenueConflictService;
use Artesaos\SEOTools\Facades\SEOTools;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
        SEOTools::setDescription(Str::limit(\strip_tags((string) $event->content), 160));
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
     * Download a single event as an RFC 5545 .ics calendar file.
     */
    public function ics(string $slug, IcsExportService $icsService): Response
    {
        $event = Event::where('slug', $slug)->with('venue')->firstOrFail();

        if ($event->status !== 'approved' && (!auth()->check() || (auth()->id() !== $event->user_id && !auth()->user()->hasAnyRole(['admin', 'super_admin'])))) {
            abort(404);
        }

        $payload = $icsService->buildCalendar(\collect([$event]), $event->title);

        return response($payload, 200, [
            'Content-Type' => 'text/calendar; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$event->slug.'.ics"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Display the management view for the event.
     */
    public function manage($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        if (auth()->id() !== $event->user_id && !auth()->user()?->hasAnyRole(['admin', 'super_admin'])) {
            abort(404);
        }

        $categories = Category::orderBy('name')->get();
        $venues = Venue::orderBy('name')->get();

        return view('events.manage', [
            'event' => $event,
            'categories' => $categories,
            'venues' => $venues,
        ]);
    }

    /**
     * Export attendee roster CSV for the event owner or admin.
     */
    public function exportAttendees(Request $request, Event $event): StreamedResponse
    {
        if (Auth::id() !== $event->user_id && !Auth::user()?->hasAnyRole(['admin', 'super_admin'])) {
            abort(403);
        }

        $status = (string) $request->query('status', '');
        $allowedStatuses = ['registered', 'attended', 'no_show', 'cancelled'];
        $query = $event->attendees()->with('user')->latest();
        if (\in_array($status, $allowedStatuses, true)) {
            $query->where('status', $status);
        }

        $sanitize = static function (string $value): string {
            if ($value !== '' && \in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                return "'".$value;
            }

            return $value;
        };

        $filename = $event->slug.'-attendees.csv';

        return response()->streamDownload(function () use ($query, $sanitize): void {
            $out = \fopen('php://output', 'w');
            \fputcsv($out, ['Name', 'Username', 'Email', 'Status', 'Registered At']);
            foreach ($query->get() as $attendee) {
                /** @var User|null $user */
                $user = $attendee->user;
                \fputcsv($out, [
                    $sanitize((string) ($user->name ?? 'Deleted User')),
                    $sanitize((string) ($user->username ?? '')),
                    $sanitize((string) ($user->email ?? '')),
                    $sanitize((string) $attendee->status),
                    $attendee->created_at?->toIso8601String() ?? '',
                ]);
            }
            \fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Update the specified event.
     */
    public function update(Request $request, Event $event, VenueConflictService $conflictService): RedirectResponse
    {
        if (Auth::id() !== $event->user_id && !Auth::user()?->hasAnyRole(['admin', 'super_admin'])) {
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

        if ($conflictService->hasConflict(
            (int) $validated['venue_id'],
            $validated['start_date'],
            $validated['end_date'],
            $event->id,
        )) {
            return redirect()->back()->withInput()->withErrors([
                'start_date' => 'This venue is already booked during the selected time window.',
            ]);
        }

        $validated['capacity'] = $validated['capacity'] ?? 0;
        $event->update($validated);

        return redirect()->route('events.manage', $event->slug)->with('status', 'event-updated');
    }

    /**
     * Cancel the specified event.
     */
    public function destroy(Event $event, EventService $eventService): RedirectResponse
    {
        if (Auth::id() !== $event->user_id && !Auth::user()?->hasAnyRole(['admin', 'super_admin'])) {
            abort(403);
        }

        $eventService->cancel($event);

        return redirect()->route('events.index')->with('status', 'event-cancelled');
    }
}
