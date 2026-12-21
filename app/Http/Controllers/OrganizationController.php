<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    /**
     * Display a listing of the organizations.
     */
    public function index(): View
    {
        $organizations = Organization::active()->paginate(12);

        return view('organizations.index', \compact('organizations'));
    }

    /**
     * Display the specified organization.
     */
    public function show(Organization $organization): View
    {
        if ($organization->status !== 'active') {
            $user = Auth::user();
            $isMember = $user && $organization->members()->whereKey($user->id)->exists();
            $isAdmin = $user && $user->hasAnyRole(['admin', 'super_admin']);
            if (!$isMember && !$isAdmin) {
                abort(404);
            }
        }

        $organization->load(['events' => fn ($q) => $q->approved()->latest()]);

        return view('organizations.show', \compact('organization'));
    }

    /**
     * Show request form for new organizations.
     */
    public function requestForm(): View
    {
        return view('organizations.request');
    }

    /**
     * Store an organization request.
     */
    public function storeRequest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255', 'unique:organizations,name'],
            'description' => ['required', 'string', 'min:30', 'max:5000'],
            'website' => ['nullable', 'url', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $organization = Organization::create([
            'name' => $validated['name'],
            'slug' => $this->createUniqueSlug($validated['name']),
            'description' => $validated['description'],
            'website' => $validated['website'] ?? null,
            'email' => $validated['email'] ?? null,
            'status' => 'pending',
        ]);

        $organization->members()->syncWithoutDetaching([
            Auth::id() => ['role' => 'owner'],
        ]);

        return redirect()
            ->route('organizations.index')
            ->with('status', 'Organization request submitted. An admin will review it shortly.');
    }

    private function createUniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $suffix = 2;

        while (Organization::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
