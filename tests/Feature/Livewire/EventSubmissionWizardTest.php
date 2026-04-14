<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Livewire\EventSubmissionWizard;
use App\Models\Category;
use App\Models\Organization;
use App\Models\Setting;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::firstOrCreate(['name' => 'admin']);
    $this->user = User::factory()->create();
    $this->category = Category::factory()->create();
    $this->venue = Venue::factory()->create();
});

test('it can navigate through the wizard', function () {
    Livewire::actingAs($this->user)
        ->test(EventSubmissionWizard::class)
        ->assertSet('currentStep', 1)
        ->set('title', 'Test Event')
        ->set('category_id', $this->category->id)
        ->set('description', 'This is a long enough description for the event creation wizard.')
        ->call('nextStep')
        ->assertSet('currentStep', 2)
        ->set('venue_id', $this->venue->id)
        ->set('start_date', now()->addDays(1)->format('Y-m-d H:i:s'))
        ->set('end_date', now()->addDays(1)->addHours(2)->format('Y-m-d H:i:s'))
        ->call('nextStep')
        ->assertSet('currentStep', 3);
});

test('it validates step 1', function () {
    Livewire::actingAs($this->user)
        ->test(EventSubmissionWizard::class)
        ->set('title', '')
        ->call('nextStep')
        ->assertHasErrors(['title' => 'required'])
        ->assertSet('currentStep', 1);
});

test('it can submit the event', function () {
    Storage::fake('public');
    $file = UploadedFile::fake()->image('banner.jpg');

    Livewire::actingAs($this->user)
        ->test(EventSubmissionWizard::class)
        ->set('title', 'Final Event')
        ->set('category_id', $this->category->id)
        ->set('description', 'This is a long enough description for the event creation wizard.')
        ->call('nextStep')
        ->set('venue_id', $this->venue->id)
        ->set('start_date', now()->addDays(1)->format('Y-m-d H:i:s'))
        ->set('end_date', now()->addDays(1)->addHours(2)->format('Y-m-d H:i:s'))
        ->call('nextStep')
        ->set('max_attendees', 100)
        ->set('banner', $file)
        ->call('submit')
        ->assertRedirect(route('events.success'));

    $this->assertDatabaseHas('events', [
        'title' => 'Final Event',
        'user_id' => $this->user->id,
        'status' => 'pending',
    ]);
});

test('it assigns submitted event to the user organization', function () {
    $organization = Organization::factory()->create(['status' => 'active']);
    $organization->members()->attach($this->user->id, ['role' => 'owner']);

    Livewire::actingAs($this->user)
        ->test(EventSubmissionWizard::class)
        ->set('title', 'Organization Event')
        ->set('category_id', $this->category->id)
        ->set('description', 'This is a long enough description for organization event attribution checks.')
        ->call('nextStep')
        ->set('venue_id', $this->venue->id)
        ->set('start_date', now()->addDays(1)->format('Y-m-d H:i:s'))
        ->set('end_date', now()->addDays(1)->addHours(2)->format('Y-m-d H:i:s'))
        ->call('nextStep')
        ->set('max_attendees', 40)
        ->call('submit')
        ->assertRedirect(route('events.success'));

    $this->assertDatabaseHas('events', [
        'title' => 'Organization Event',
        'user_id' => $this->user->id,
        'organization_id' => $organization->id,
    ]);
});

test('it blocks submission wizard when submissions are disabled', function () {
    Setting::set('allow_submissions', false, 'boolean');

    $this->actingAs($this->user)
        ->get(route('events.create'))
        ->assertForbidden();
});
