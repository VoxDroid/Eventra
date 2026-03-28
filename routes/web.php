<?php

use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VenueController;
use App\Livewire\EventSubmissionWizard;

Route::get('/', [HomeController::class, 'index'])->name('welcome');

Route::get('/users/{username}', [ProfileController::class, 'show'])->name('profile.show');

// Venues & Organizations
Route::get('/venues', [VenueController::class, 'index'])->name('venues.index');
Route::get('/venues/{venue:slug}', [VenueController::class, 'show'])->name('venues.show');

Route::get('/organizations', [OrganizationController::class, 'index'])->name('organizations.index');
Route::get('/organizations/{organization:slug}', [OrganizationController::class, 'show'])->name('organizations.show');

// Calendar
Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
Route::get('/calendar/events', [CalendarController::class, 'events'])->name('calendar.events');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Events
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', EventSubmissionWizard::class)
        ->middleware('throttle:submissions')
        ->name('events.create');
    Route::get('/events/success', fn () => view('events.success'))->name('events.success');

    Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');
    Route::get('/events/{slug}/manage', [EventController::class, 'manage'])->name('events.manage');
});

Route::impersonate();

require __DIR__.'/auth.php';
