<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReactionController;
use App\Http\Controllers\VenueController;
use App\Livewire\EventSubmissionWizard;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('welcome');

Route::get('/users/{username}', [ProfileController::class, 'show'])->name('profile.show');

// Venues & Organizations
Route::get('/venues', [VenueController::class, 'index'])->name('venues.index');
Route::get('/venues/{venue:slug}', [VenueController::class, 'show'])->name('venues.show');

Route::get('/organizations', [OrganizationController::class, 'index'])->name('organizations.index');

// Calendar
Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
Route::get('/calendar/events', [CalendarController::class, 'events'])->name('calendar.events');
Route::get('/calendar/feed.ics', [CalendarController::class, 'feed'])->name('calendar.feed');

// Public Events
Route::get('/events', [EventController::class, 'index'])->name('events.index');

Route::middleware(['auth', 'verified', 'not.banned'])->group(function () {
    // Profile
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/email', [ProfileController::class, 'updateEmail'])->name('profile.email');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Organizations
    Route::get('/organizations/request', [OrganizationController::class, 'requestForm'])->name('organizations.request');
    Route::post('/organizations/request', [OrganizationController::class, 'storeRequest'])
        ->middleware('throttle:submissions')
        ->name('organizations.request.store');

    // Private Events
    Route::get('/events/create', EventSubmissionWizard::class)
        ->middleware('throttle:submissions')
        ->name('events.create');
    Route::get('/events/success', fn () => view('events.success'))->name('events.success');

    Route::get('/events/{event:slug}/manage', [EventController::class, 'manage'])->name('events.manage');
    Route::get('/events/{event:slug}/attendees/export', [EventController::class, 'exportAttendees'])->name('events.attendees.export');
    Route::patch('/events/{event:slug}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event:slug}', [EventController::class, 'destroy'])->name('events.destroy');

    // Comments
    Route::post('/events/{event:slug}/comments', [CommentController::class, 'store'])
        ->middleware('throttle:comments')
        ->name('events.comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::patch('/comments/{comment}/hide', [CommentController::class, 'hide'])->name('comments.hide');

    // Reactions
    Route::post('/events/{event:slug}/reactions', [ReactionController::class, 'toggle'])
        ->middleware('throttle:reactions')
        ->name('events.reactions.toggle');

    // Impersonation (restricted to authenticated, verified, non-banned users; User::canImpersonate() enforces super_admin)
    Route::impersonate();
});

// Public Show (moved here to avoid shadowing /events/create)
Route::get('/events/{event:slug}/calendar.ics', [EventController::class, 'ics'])->name('events.ics');
Route::get('/events/{event:slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/organizations/{organization:slug}', [OrganizationController::class, 'show'])->name('organizations.show');

require __DIR__.'/auth.php';

// Test-only routes (only enabled in testing environment)
if (app()->environment('testing')) {
    Route::get('/__test/403', function () {
        abort(403);
    });

    Route::get('/__test/419', function () {
        abort(419);
    });
}
