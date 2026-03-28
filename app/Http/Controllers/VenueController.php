<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\View\View;

class VenueController extends Controller
{
    /**
     * Display a listing of the venues.
     */
    public function index(): View
    {
        $venues = Venue::active()->paginate(12);

        return view('venues.index', compact('venues'));
    }

    /**
     * Display the specified venue.
     */
    public function show(Venue $venue): View
    {
        $venue->load(['events' => fn ($q) => $q->approved()->latest()]);

        return view('venues.show', compact('venue'));
    }
}
