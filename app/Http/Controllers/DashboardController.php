<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $pendingEvents = $user->events()
            ->pending()
            ->with(['category', 'venue'])
            ->latest()
            ->get();

        $upcomingRegistrations = $user->attendance()
            ->with(['event.category', 'event.venue'])
            ->whereHas('event', function ($query) {
                $query->where('start_date', '>=', now());
            })
            ->latest()
            ->take(5)
            ->get();

        $recentNotifications = $user->unreadNotifications()
            ->take(5)
            ->get();

        $stats = [
            'pending_count' => $user->events()->pending()->count(),
            'approved_count' => $user->events()->approved()->count(),
            'attended_count' => $user->attendance()->count(),
            'unread_notifications' => $user->unreadNotifications()->count(),
        ];

        return view('dashboard', ['pendingEvents' => $pendingEvents, 'upcomingRegistrations' => $upcomingRegistrations, 'recentNotifications' => $recentNotifications, 'stats' => $stats]);
    }
}
