<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Artesaos\SEOTools\Facades\SEOTools;
use Illuminate\Support\Str;

class EventController extends Controller
{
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
        $event = Event::where('slug', $slug)
            ->where('user_id', auth()->id()) // Ensure only organizer can manage
            ->firstOrFail();

        return view('events.manage', ['event' => $event]);
    }
}
