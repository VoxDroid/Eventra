<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $pendingEvents = Event::query()
            ->where('user_id', $user->id)
            ->pending()
            ->with(['category', 'venue'])
            ->latest()
            ->get();

        $upcomingRegistrations = $user->attendance()
            ->with(['event.category', 'event.venue'])
            ->whereHas('event', fn ($query) => $query->where('start_date', '>=', now()))
            ->latest()
            ->take(5)
            ->get();

        $recentNotifications = $user->unreadNotifications()
            ->take(5)
            ->get();

        $stats = [
            'pending_count' => Event::query()->where('user_id', $user->id)->pending()->count(),
            'approved_count' => Event::query()->where('user_id', $user->id)->approved()->count(),
            'attended_count' => $user->attendance()->count(),
            'unread_notifications' => $user->unreadNotifications()->count(),
        ];

        return view('dashboard', ['pendingEvents' => $pendingEvents, 'upcomingRegistrations' => $upcomingRegistrations, 'recentNotifications' => $recentNotifications, 'stats' => $stats]);
    }
}
