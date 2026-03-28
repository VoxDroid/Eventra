<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    /**
     * Display a listing of the organizations.
     */
    public function index(): View
    {
        $organizations = Organization::active()->paginate(12);

        return view('organizations.index', compact('organizations'));
    }

    /**
     * Display the specified organization.
     */
    public function show(Organization $organization): View
    {
        $organization->load(['events' => fn ($q) => $q->approved()->latest()]);

        return view('organizations.show', compact('organization'));
    }
}
