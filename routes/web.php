<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;
use App\Livewire\EventSubmissionWizard;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/users/{username}', [ProfileController::class, 'show'])->name('profile.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');

    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/success', function () {
        return view('events.success');
    })->name('events.success');
    Route::get('/events/create', EventSubmissionWizard::class)->name('events.create');
    Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');
    Route::get('/events/{slug}/manage', [EventController::class, 'manage'])->name('events.manage');
});

Route::impersonate();

require __DIR__.'/auth.php';
