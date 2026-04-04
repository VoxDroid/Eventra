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
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredEvents = Event::featured()
            ->approved()
            ->with(['category', 'venue'])
            ->latest()
            ->take(3)
            ->get();

        $upcomingEvents = Event::approved()
            ->where('start_date', '>=', now())
            ->where('is_featured', false) // Avoid duplicates with featured section
            ->with(['category', 'venue', 'attendees.user'])
            ->orderBy('start_date', 'asc')
            ->take(6)
            ->get();

        $stats = [
            'events_count' => Event::approved()->count(),
            'users_count' => User::count(),
            'venues_count' => Venue::count(),
        ];

        $categories = Category::withCount(['events' => fn ($query) => $query->approved()])
            ->orderBy('events_count', 'desc')
            ->get();

        return view('home', ['featuredEvents' => $featuredEvents, 'upcomingEvents' => $upcomingEvents, 'stats' => $stats, 'categories' => $categories]);
    }
}
